<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\HabitAnalysis;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AIHabitAnalysisService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Perform habit analysis on a user's logged study sessions.
     *
     * @param User $user
     * @return HabitAnalysis
     */
    public function analyzeHabits(User $user): HabitAnalysis
    {
        $sessions = $user->studySessions()->whereNotNull('ended_at')->get();
        
        // Prepare local metrics
        $totalMinutes = $sessions->sum('duration_minutes');
        $sessionCount = $sessions->count();
        $streak = $user->streak_days;

        // Group by hour block to detect peak focus window
        $hourBlocks = [];
        $dayScores = [];
        
        foreach ($sessions as $sess) {
            // Group by hour
            $hour = $sess->started_at->format('H');
            $hourBlock = "{$hour}:00 - " . (intval($hour) + 1) . ":00";
            if (!isset($hourBlocks[$hourBlock])) {
                $hourBlocks[$hourBlock] = ['score' => 0, 'count' => 0];
            }
            $hourBlocks[$hourBlock]['score'] += $sess->productivity_score ?? 3;
            $hourBlocks[$hourBlock]['count']++;

            // Group by day of week
            $day = $sess->started_at->format('l');
            if (!isset($dayScores[$day])) {
                $dayScores[$day] = ['score' => 0, 'count' => 0];
            }
            $dayScores[$day]['score'] += $sess->productivity_score ?? 3;
            $dayScores[$day]['count']++;
        }

        // Calculate peak hour
        $peakHour = '15:00 - 17:00 (Afternoon Focus Window)';
        $bestHourAvg = 0;
        foreach ($hourBlocks as $block => $m) {
            $avg = $m['score'] / $m['count'];
            if ($avg > $bestHourAvg) {
                $bestHourAvg = $avg;
                $peakHour = $block;
            }
        }

        // Calculate peak day
        $peakDay = 'Tuesday';
        $bestDayAvg = 0;
        foreach ($dayScores as $day => $m) {
            $avg = $m['score'] / $m['count'];
            if ($avg > $bestDayAvg) {
                $bestDayAvg = $avg;
                $peakDay = $day;
            }
        }

        $analysisData = [
            'total_study_minutes' => $totalMinutes,
            'session_count' => $sessionCount,
            'streak' => $streak,
        ];

        $productivityPatterns = [
            'peak_hours' => $peakHour,
            'most_productive_day' => $peakDay,
            'average_productivity_score' => $sessionCount > 0 ? round($sessions->avg('productivity_score'), 1) : 0.0,
        ];

        try {
            $this->ai->setUserId($user->id);

            $systemPrompt = "You are a professional student habits analyzer. Given statistics of a student's study habits, write 3 personalized suggestions (each as a single brief sentence) to increase learning efficiency. Respond strictly with a JSON array of strings.";
            
            $userPrompt = sprintf(
                "Total study minutes: %d\nTotal sessions: %d\nStreak days: %d\nPeak Focus Hours: %s\nPeak Focus Day: %s\nAverage Focus Score: %.1f/5",
                $totalMinutes,
                $sessionCount,
                $streak,
                $peakHour,
                $peakDay,
                $productivityPatterns['average_productivity_score']
            );

            $response = $this->ai->query($systemPrompt, $userPrompt, true);
            $cleaned = preg_replace('/^```json|```$/', '', trim($response));
            $suggestions = json_decode($cleaned, true);

            if (is_array($suggestions)) {
                return HabitAnalysis::create([
                    'user_id' => $user->id,
                    'analysis_data_json' => $analysisData,
                    'productivity_patterns_json' => $productivityPatterns,
                    'suggestions_json' => $suggestions,
                    'analysed_at' => Carbon::now(),
                ]);
            }

            throw new \Exception("Response not parseable: " . $response);

        } catch (\Exception $e) {
            Log::warning("AI Habit Analysis failed: {$e->getMessage()}. Invoking data heuristics model.");
            
            // Local fallback suggestions
            $suggestions = [
                "Your focus peaks during {$peakHour}. Schedule your highest-difficulty courses in this window.",
                "Outstanding consistency! You are on a {$streak}-day streak. Keep doing what you are doing.",
                "To optimize coding or logic-based sessions, insert a 5-minute break every 25 minutes using the Pomodoro module."
            ];

            if ($sessionCount < 5) {
                $suggestions = [
                    "Complete at least 5 study sessions to unlock more detailed peak concentration analytics.",
                    "Define your routine start and end times clearly in your wizard onboarding checklist.",
                    "Use the circular Pomodoro timer to automatically record accurate study block durations."
                ];
            }

            return HabitAnalysis::create([
                'user_id' => $user->id,
                'analysis_data_json' => $analysisData,
                'productivity_patterns_json' => $productivityPatterns,
                'suggestions_json' => $suggestions,
                'analysed_at' => Carbon::now(),
            ]);
        }
    }
}
