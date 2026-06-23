<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\TimetableSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AIReschedulingService
{
    /**
     * Reschedule a missed study slot by moving its duration to future open windows.
     *
     * @param User $user
     * @param TimetableSlot $missedSlot
     * @return void
     */
    public function rescheduleAfterMiss(User $user, TimetableSlot $missedSlot): void
    {
        if ($missedSlot->is_completed) {
            return;
        }

        $durationMinutes = $missedSlot->start_time->diffInMinutes($missedSlot->end_time);
        $subjectId = $missedSlot->subject_id;
        
        if (empty($subjectId)) {
            return; // Don't reschedule break blocks
        }

        Log::info("Rescheduling missed study session of subject ID {$subjectId} for user {$user->id} ({$durationMinutes} mins).");

        DB::transaction(function () use ($user, $missedSlot, $subjectId, $durationMinutes) {
            // Find upcoming study slots or open spaces on future days (up to 5 days ahead)
            $tomorrow = Carbon::tomorrow();
            $preferredStartStr = $user->preferred_study_start ?? '09:00:00';
            $preferredEndStr = $user->preferred_study_end ?? '21:00:00';

            for ($i = 1; $i <= 5; $i++) {
                $futureDate = Carbon::today()->addDays($i);
                
                // Calculate current scheduled load for that day
                $scheduledMinutes = $user->timetableSlots()
                    ->where('date', $futureDate->toDateString())
                    ->get()
                    ->sum(function ($slot) {
                        return $slot->start_time->diffInMinutes($slot->end_time);
                    });

                // Do not exceed 6 hours (360 minutes) daily study threshold
                if ($scheduledMinutes + 60 > 360) {
                    continue; // Day is already fully loaded
                }

                // Attempt to find a 1-hour window at the end of the current day's routine
                $lastSlot = $user->timetableSlots()
                    ->where('date', $futureDate->toDateString())
                    ->orderBy('end_time', 'desc')
                    ->first();

                $newStart = $lastSlot 
                    ? $lastSlot->end_time->copy() 
                    : Carbon::parse($futureDate->toDateString() . ' ' . $preferredStartStr);

                $newEnd = $newStart->copy()->addMinutes(60);
                $dayLimit = Carbon::parse($futureDate->toDateString() . ' ' . $preferredEndStr);

                if ($newEnd->lte($dayLimit)) {
                    // Create the rescheduled slot
                    TimetableSlot::create([
                        'user_id' => $user->id,
                        'subject_id' => $subjectId,
                        'title' => "Rescheduled: " . ($missedSlot->subject ? $missedSlot->subject->name : 'Study Session'),
                        'start_time' => $newStart,
                        'end_time' => $newEnd,
                        'date' => $futureDate->toDateString(),
                        'slot_type' => 'revision',
                        'is_ai_generated' => true,
                        'is_completed' => false,
                        'rescheduled_from' => $missedSlot->id,
                    ]);

                    Log::info("Successfully rescheduled missed slot onto {$futureDate->toDateString()} at {$newStart->toTimeString()}");
                    
                    // Mark the original missed slot so we know it has been handled
                    $missedSlot->update([
                        'title' => '[Missed/Rescheduled] ' . $missedSlot->title,
                    ]);
                    break;
                }
            }
        });
    }

    /**
     * Clear all study slots on a specific date and redistribute those hours across remaining days.
     *
     * @param User $user
     * @param Carbon $date
     * @return void
     */
    public function rescheduleForHoliday(User $user, Carbon $date): void
    {
        Log::info("Rescheduling for holiday on {$date->toDateString()} for user {$user->id}.");

        DB::transaction(function () use ($user, $date) {
            // 1. Fetch all slots on the holiday date
            $holidaySlots = $user->timetableSlots()
                ->where('date', $date->toDateString())
                ->whereNotNull('subject_id')
                ->get();

            if ($holidaySlots->isEmpty()) {
                return;
            }

            // 2. Remove slots from holiday date
            $user->timetableSlots()->where('date', $date->toDateString())->delete();

            // 3. Redistribute durations to remaining days of the week
            foreach ($holidaySlots as $slot) {
                $duration = $slot->start_time->diffInMinutes($slot->end_time);
                $subjectId = $slot->subject_id;

                // Attempt to insert this missed study block onto another upcoming day
                $preferredStartStr = $user->preferred_study_start ?? '09:00:00';
                $preferredEndStr = $user->preferred_study_end ?? '21:00:00';

                $distributed = false;

                for ($dayOffset = 1; $dayOffset <= 7; $dayOffset++) {
                    $futureDate = $date->copy()->addDays($dayOffset);
                    
                    // Skip if date is the holiday itself
                    if ($futureDate->toDateString() === $date->toDateString()) {
                        continue;
                    }

                    $dailyLoad = $user->timetableSlots()
                        ->where('date', $futureDate->toDateString())
                        ->get()
                        ->sum(function ($s) {
                            return $s->start_time->diffInMinutes($s->end_time);
                        });

                    if ($dailyLoad + $duration > 360) {
                        continue; // Exceeds limit
                    }

                    $lastSlot = $user->timetableSlots()
                        ->where('date', $futureDate->toDateString())
                        ->orderBy('end_time', 'desc')
                        ->first();

                    $newStart = $lastSlot 
                        ? $lastSlot->end_time->copy() 
                        : Carbon::parse($futureDate->toDateString() . ' ' . $preferredStartStr);

                    $newEnd = $newStart->copy()->addMinutes($duration);
                    $dayLimit = Carbon::parse($futureDate->toDateString() . ' ' . $preferredEndStr);

                    if ($newEnd->lte($dayLimit)) {
                        TimetableSlot::create([
                            'user_id' => $user->id,
                            'subject_id' => $subjectId,
                            'title' => "Holiday Shift: " . ($slot->subject ? $slot->subject->name : 'Study Block'),
                            'start_time' => $newStart,
                            'end_time' => $newEnd,
                            'date' => $futureDate->toDateString(),
                            'slot_type' => 'study',
                            'is_ai_generated' => true,
                            'is_completed' => false,
                        ]);
                        $distributed = true;
                        break;
                    }
                }

                if (!$distributed) {
                    Log::warning("Could not redistribute holiday study slot of subject {$subjectId} (duration {$duration} mins) due to day limits.");
                }
            }
        });
    }
}
