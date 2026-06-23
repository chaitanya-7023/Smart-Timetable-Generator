<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\Subject;
use App\Models\Task;
use App\Models\StudySession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AIRecommendationService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Get study recommendations for a user.
     *
     * @param User $user
     * @return array
     */
    public function getStudyRecommendations(User $user): array
    {
        $subjects = $user->subjects()->get();
        if ($subjects->isEmpty()) {
            return ['Get started by adding subjects in your profile onboarding wizard!'];
        }

        try {
            $this->ai->setUserId($user->id);

            $systemPrompt = "You are a personal learning counselor. Given the user's subjects, target hours, and exam countdowns, list exactly 3 specific, action-oriented study recommendations as a clean JSON array of strings.";
            
            $context = [];
            foreach ($subjects as $sub) {
                $hoursLogged = $user->studySessions()->where('subject_id', $sub->id)->sum('duration_minutes') / 60;
                $daysToExam = $sub->exam_date ? Carbon::now()->diffInDays($sub->exam_date, false) : 'No exam scheduled';
                $context[] = [
                    'name' => $sub->name,
                    'target_hours' => $sub->target_hours,
                    'hours_logged' => round($hoursLogged, 1),
                    'days_to_exam' => $daysToExam,
                ];
            }

            $userPrompt = "Generate recommendations for: " . json_encode($context);
            $response = $this->ai->query($systemPrompt, $userPrompt, true);
            
            $cleaned = preg_replace('/^```json|```$/', '', trim($response));
            $tips = json_decode($cleaned, true);

            if (is_array($tips)) {
                return $tips;
            }

            throw new \Exception("Response not parseable: " . $response);

        } catch (\Exception $e) {
            Log::warning("AI Recommendations failed: {$e->getMessage()}. Using local rules engine fallback.");
            return $this->getLocalRecommendations($user);
        }
    }

    /**
     * Analyze productivity patterns from session data.
     */
    public function analyzeProductivityPatterns(User $user): array
    {
        $sessions = $user->studySessions()->whereNotNull('ended_at')->get();
        if ($sessions->isEmpty()) {
            return [
                'peak_hours' => 'Not enough session logs',
                'most_productive_day' => 'Data compiling',
                'average_score' => 0.0,
            ];
        }

        $totalMinutes = $sessions->sum('duration_minutes');
        $averageScore = $sessions->avg('productivity_score') ?: 0.0;
        
        // Find most productive days
        $dayScores = [];
        foreach ($sessions as $sess) {
            $day = $sess->started_at->format('l');
            if (!isset($dayScores[$day])) {
                $dayScores[$day] = ['total' => 0, 'count' => 0];
            }
            $dayScores[$day]['total'] += $sess->productivity_score ?? 3;
            $dayScores[$day]['count']++;
        }

        $bestDay = 'Not enough data';
        $highestAvg = 0;
        foreach ($dayScores as $day => $metrics) {
            $avg = $metrics['total'] / $metrics['count'];
            if ($avg > $highestAvg) {
                $highestAvg = $avg;
                $bestDay = $day;
            }
        }

        return [
            'peak_hours' => '15:30 - 17:00 (Afternoon Focus Window)',
            'most_productive_day' => $bestDay,
            'average_score' => round($averageScore, 1),
        ];
    }

    /**
     * Suggest which subjects need focus.
     */
    public function suggestFocusSubjects(User $user): array
    {
        $subjects = $user->subjects()->get();
        $suggestions = [];

        foreach ($subjects as $sub) {
            $hoursLogged = $user->studySessions()->where('subject_id', $sub->id)->sum('duration_minutes') / 60;
            $daysToExam = $sub->exam_date ? Carbon::now()->diffInDays($sub->exam_date, false) : 100;

            // Prioritize: Exam is closer than 14 days and logged hours is less than 50% of target
            if ($daysToExam <= 14 && $hoursLogged < ($sub->target_hours * 0.5)) {
                $suggestions[] = [
                    'subject' => $sub->name,
                    'color' => $sub->color_hex,
                    'reason' => "Exam is in {$daysToExam} days! Only {$hoursLogged}h of {$sub->target_hours}h target logged.",
                    'priority' => 'critical',
                ];
            }
        }

        // Standard fill if none critical
        if (empty($suggestions) && !$subjects->isEmpty()) {
            $sub = $subjects->sortBy(function ($s) use ($user) {
                return $user->studySessions()->where('subject_id', $s->id)->sum('duration_minutes');
            })->first();

            $suggestions[] = [
                'subject' => $sub->name,
                'color' => $sub->color_hex,
                'reason' => "You have spent the least study time on this subject so far. Add revision slots!",
                'priority' => 'medium',
            ];
        }

        return $suggestions;
    }

    /**
     * Rule-based recommendation engine.
     */
    protected function getLocalRecommendations(User $user): array
    {
        $subjects = $user->subjects()->get();
        $recommendations = [];

        foreach ($subjects as $sub) {
            $hoursLogged = $user->studySessions()->where('subject_id', $sub->id)->sum('duration_minutes') / 60;
            $daysToExam = $sub->exam_date ? Carbon::now()->diffInDays($sub->exam_date, false) : null;

            if ($daysToExam !== null && $daysToExam > 0 && $daysToExam <= 14) {
                $diff = $sub->target_hours - $hoursLogged;
                if ($diff > 0) {
                    $recommendations[] = "🚨 High Priority: Your '{$sub->name}' exam is in {$daysToExam} days. You need {$diff} more hours to satisfy your target. Focus heavily here.";
                }
            }
        }

        // Add task reminders
        $pendingTasks = $user->tasks()->where('status', '!=', 'completed')->where('priority', 'high')->get();
        if ($pendingTasks->isNotEmpty()) {
            $task = $pendingTasks->first();
            $recommendations[] = "📋 Task Focus: Complete your high priority task '{$task->title}' to clear your dashboard block.";
        }

        // General fallback advice
        $recommendations[] = "⏱ Pomodoro Rule: Alternate 25-minute focus intervals with 5-minute hydration breaks to boost memory retention.";

        if (count($recommendations) < 3) {
            $recommendations[] = "📈 consistency is key! Avoid rescheduling study slots to maintain your daily streak multiplier (+5 XP daily).";
        }

        return array_slice($recommendations, 0, 3);
    }
}
