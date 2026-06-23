<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\Subject;
use App\Models\TimetableSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AITimetableService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Generate an optimized 7-day study timetable for a user.
     * Uses OpenAI/Gemini, and falls back to a rule-based algorithm on failure.
     *
     * @param User $user
     * @return array List of generated TimetableSlot records
     */
    public function generateTimetable(User $user): array
    {
        $subjects = $user->subjects()->get();
        if ($subjects->isEmpty()) {
            Log::info("No subjects found for user {$user->id}. Skipping timetable generation.");
            return [];
        }

        $exams = $user->exams()->get();
        $this->ai->setUserId($user->id);

        $systemPrompt = "You are an expert academic study schedule optimizer. "
            . "Your job is to generate a highly optimized 7-day study schedule starting from tomorrow. "
            . "Respond ONLY with a valid JSON array of objects. Do not include markdown code block formatting (like ```json), commentary, or extra text. "
            . "Each object in the JSON array MUST have the exact following fields:\n"
            . "- date: YYYY-MM-DD string\n"
            . "- subject_id: integer (must match one of the provided subject IDs, or null for breaks)\n"
            . "- title: string (e.g. 'Calculus Revision: Double Integrals')\n"
            . "- start_time: HH:MM:SS string\n"
            . "- end_time: HH:MM:SS string\n"
            . "- slot_type: string ('study', 'break', or 'revision')\n"
            . "- reasoning: short string explaining why this block is here.\n\n"
            . "Constraints:\n"
            . "1. Do not exceed the user's daily study hours budget.\n"
            . "2. Ensure sessions are scheduled strictly between the preferred study start and end times.\n"
            . "3. Never allow time overlaps between scheduled slots.\n"
            . "4. Prioritize subjects with higher difficulty rating and closer exam dates.";

        // Prepare context
        $subjectsData = $subjects->map(function ($sub) {
            return [
                'id' => $sub->id,
                'name' => $sub->name,
                'difficulty' => $sub->difficulty,
                'target_hours' => $sub->target_hours,
                'exam_date' => $sub->exam_date ? $sub->exam_date->toDateString() : 'None',
            ];
        })->toArray();

        $examsData = $exams->map(function ($ex) {
            return [
                'subject_id' => $ex->subject_id,
                'name' => $ex->name,
                'date' => $ex->exam_date->toDateString(),
                'time' => $ex->exam_time,
            ];
        })->toArray();

        $userPrompt = sprintf(
            "Generate schedule for: User ID=%d\n"
            . "Subjects: %s\n"
            . "Exams: %s\n"
            . "Available Hours Per Day: %d\n"
            . "Preferred Hours: %s to %s\n"
            . "Start Date: %s",
            $user->id,
            json_encode($subjectsData),
            json_encode($examsData),
            $user->daily_study_hours,
            $user->preferred_study_start ?? '09:00:00',
            $user->preferred_study_end ?? '21:00:00',
            Carbon::tomorrow()->toDateString()
        );

        $slotsCreated = [];

        try {
            Log::info("Attempting AI timetable generation for user {$user->id} using dynamic provider.");
            $response = $this->ai->query($systemPrompt, $userPrompt, true);
            
            // Clean markdown syntax if LLM returns it
            $cleanedJson = preg_replace('/^```json|```$/', '', trim($response));
            $slotsData = json_decode($cleanedJson, true);

            if (!is_array($slotsData)) {
                throw new \Exception("AI response could not be parsed into a valid JSON array. Response: " . $response);
            }

            $slotsCreated = DB::transaction(function () use ($user, $slotsData, $subjects) {
                // Delete existing AI-generated future slots to avoid clutter
                $user->timetableSlots()
                     ->where('is_ai_generated', true)
                     ->where('start_time', '>=', Carbon::tomorrow())
                     ->delete();

                $inserted = [];
                $subjectMap = $subjects->pluck('id')->toArray();

                foreach ($slotsData as $slot) {
                    $date = Carbon::parse($slot['date']);
                    
                    // Validate dates match upcoming 7 days
                    if ($date->lt(Carbon::tomorrow()) || $date->gt(Carbon::tomorrow()->addDays(7))) {
                        continue;
                    }

                    $subjectId = isset($slot['subject_id']) ? intval($slot['subject_id']) : null;
                    if ($subjectId !== null && !in_array($subjectId, $subjectMap)) {
                        continue; // Invalid subject ID injected
                    }

                    $startTime = Carbon::parse($slot['date'] . ' ' . $slot['start_time']);
                    $endTime = Carbon::parse($slot['date'] . ' ' . $slot['end_time']);

                    // Overlap check
                    if ($this->hasOverlap($user, $startTime, $endTime)) {
                        Log::warning("Skipping overlapping slot: {$startTime->toDateTimeString()} - {$endTime->toDateTimeString()}");
                        continue;
                    }

                    $inserted[] = TimetableSlot::create([
                        'user_id' => $user->id,
                        'subject_id' => $subjectId,
                        'title' => $slot['title'] ?? 'Study Session',
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'date' => $date->toDateString(),
                        'slot_type' => in_array($slot['slot_type'] ?? '', ['study', 'break', 'revision']) ? $slot['slot_type'] : 'study',
                        'is_ai_generated' => true,
                        'is_completed' => false,
                    ]);
                }
                return $inserted;
            });

            Log::info("AI Timetable generation successfully completed. Created " . count($slotsCreated) . " slots.");

        } catch (\Exception $e) {
            Log::warning("AI Timetable generation failed: {$e->getMessage()}. Triggering rule-based local fallback scheduler.");
            $slotsCreated = $this->generateRuleBasedTimetable($user);
        }

        return $slotsCreated;
    }

    /**
     * Intelligent local rule-based scheduler fallback.
     */
    protected function generateRuleBasedTimetable(User $user): array
    {
        $subjects = $user->subjects()->orderBy('difficulty', 'desc')->get();
        if ($subjects->isEmpty()) {
            return [];
        }

        $dailyTargetMinutes = intval($user->daily_study_hours) * 60;
        // Absolute safety check: do not exceed 6 hours limit
        if ($dailyTargetMinutes > 360) {
            $dailyTargetMinutes = 360;
        }

        $startTimeStr = $user->preferred_study_start ?? '09:00:00';
        $endTimeStr = $user->preferred_study_end ?? '21:00:00';

        $slotsCreated = DB::transaction(function () use ($user, $subjects, $dailyTargetMinutes, $startTimeStr, $endTimeStr) {
            // Delete future AI slots
            $user->timetableSlots()
                 ->where('is_ai_generated', true)
                 ->where('start_time', '>=', Carbon::tomorrow())
                 ->delete();

            $inserted = [];
            $subjectIndex = 0;
            $numSubjects = $subjects->count();

            // Schedule for next 7 days
            for ($day = 1; $day <= 7; $day++) {
                $date = Carbon::tomorrow()->addDays($day - 1);
                $currentStart = Carbon::parse($date->toDateString() . ' ' . $startTimeStr);
                $sessionEndBound = Carbon::parse($date->toDateString() . ' ' . $endTimeStr);

                $minutesScheduledToday = 0;

                // Alternating study and break blocks
                while ($minutesScheduledToday < $dailyTargetMinutes) {
                    // Decide block duration: 90 mins for hard subjects, 60 for easier ones
                    $currentSubject = $subjects[$subjectIndex % $numSubjects];
                    $duration = $currentSubject->difficulty >= 4 ? 90 : 60;

                    // Ensure we don't exceed remaining target today
                    if ($minutesScheduledToday + $duration > $dailyTargetMinutes) {
                        $duration = $dailyTargetMinutes - $minutesScheduledToday;
                    }

                    // Safety guard for duration
                    if ($duration < 15) {
                        break;
                    }

                    $blockEnd = $currentStart->copy()->addMinutes($duration);

                    // Ensure we don't exceed preferred end hour bound
                    if ($blockEnd->gt($sessionEndBound)) {
                        break;
                    }

                    // Create study slot
                    $inserted[] = TimetableSlot::create([
                        'user_id' => $user->id,
                        'subject_id' => $currentSubject->id,
                        'title' => "{$currentSubject->name} Focus Revision",
                        'start_time' => $currentStart->copy(),
                        'end_time' => $blockEnd->copy(),
                        'date' => $date->toDateString(),
                        'slot_type' => 'study',
                        'is_ai_generated' => true,
                        'is_completed' => false,
                    ]);

                    $minutesScheduledToday += $duration;
                    $currentStart = $blockEnd->copy();

                    // Insert rest break (15 minutes) if there is still room left
                    if ($minutesScheduledToday < $dailyTargetMinutes) {
                        $breakEnd = $currentStart->copy()->addMinutes(15);
                        if ($breakEnd->gt($sessionEndBound)) {
                            break;
                        }

                        $inserted[] = TimetableSlot::create([
                            'user_id' => $user->id,
                            'subject_id' => null,
                            'title' => 'Hydrate & Stretch',
                            'start_time' => $currentStart->copy(),
                            'end_time' => $breakEnd->copy(),
                            'date' => $date->toDateString(),
                            'slot_type' => 'break',
                            'is_ai_generated' => true,
                            'is_completed' => false,
                        ]);

                        $currentStart = $breakEnd->copy();
                    }

                    // Alternate to next subject
                    $subjectIndex++;
                }
            }
            return $inserted;
        });

        Log::info("Rule-based local fallback timetable completed. Generated " . count($slotsCreated) . " slots.");
        return $slotsCreated;
    }

    /**
     * Check if a proposed time window overlaps with existing manual or locked study slots.
     */
    protected function hasOverlap(User $user, Carbon $start, Carbon $end): bool
    {
        return $user->timetableSlots()
            ->where(function ($query) use ($start, $end) {
                $query->where(function ($q) use ($start, $end) {
                    $q->where('start_time', '<', $end)
                      ->where('end_time', '>', $start);
                });
            })
            ->exists();
    }
}
