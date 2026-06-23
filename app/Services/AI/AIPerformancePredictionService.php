<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\Subject;
use App\Models\PerformancePrediction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AIPerformancePredictionService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Predict student performance for a specific subject.
     *
     * @param User $user
     * @param Subject $subject
     * @return PerformancePrediction
     */
    public function predictPerformance(User $user, Subject $subject): PerformancePrediction
    {
        try {
            $this->ai->setUserId($user->id);

            // Compute database statistics
            $targetHours = max($subject->target_hours, 1);
            $hoursLogged = $user->studySessions()->where('subject_id', $subject->id)->sum('duration_minutes') / 60;
            
            $tasks = $user->tasks()->where('subject_id', $subject->id)->get();
            $totalTasks = $tasks->count();
            $completedTasks = $tasks->where('status', 'completed')->count();
            
            $avgProductivity = $user->studySessions()
                ->where('subject_id', $subject->id)
                ->avg('productivity_score') ?: 3.0;

            $systemPrompt = "You are an academic grade forecaster. Given study metrics for a course, predict the final score (percentage) and confidence level, and list primary factors and recommendations. Respond strictly with a JSON object containing keys: predicted_score (float), confidence_level (float), factors (array of strings), suggestions (array of strings). Do not include markdown code block formatting.";

            $userPrompt = sprintf(
                "Course: %s\nTarget Hours: %d\nHours Studied: %.1f\nTotal Tasks: %d\nCompleted Tasks: %d\nAverage Session Productivity Score: %.1f/5",
                $subject->name,
                $targetHours,
                $hoursLogged,
                $totalTasks,
                $completedTasks,
                $avgProductivity
            );

            $response = $this->ai->query($systemPrompt, $userPrompt, true);
            $cleaned = preg_replace('/^```json|```$/', '', trim($response));
            $predData = json_decode($cleaned, true);

            if (is_array($predData) && isset($predData['predicted_score'])) {
                return PerformancePrediction::create([
                    'user_id' => $user->id,
                    'subject_id' => $subject->id,
                    'predicted_score' => floatval($predData['predicted_score']),
                    'confidence_level' => floatval($predData['confidence_level'] ?? 75.0),
                    'factors_json' => [
                        'factors' => $predData['factors'] ?? [],
                        'suggestions' => $predData['suggestions'] ?? [],
                    ],
                    'predicted_at' => Carbon::now(),
                ]);
            }

            throw new \Exception("Response not parseable: " . $response);

        } catch (\Exception $e) {
            Log::warning("AI Performance Prediction failed: {$e->getMessage()}. Using mathematical grade forecaster model.");
            return $this->localPerformancePredictor($user, $subject);
        }
    }

    /**
     * Local mathematical forecasting model.
     */
    protected function localPerformancePredictor(User $user, Subject $subject): PerformancePrediction
    {
        // 1. Base Score starts at 60%
        $score = 60.0;

        // 2. Compute study hours ratio
        $targetHours = max($subject->target_hours, 1);
        $hoursLogged = $user->studySessions()->where('subject_id', $subject->id)->sum('duration_minutes') / 60;
        $hoursRatio = min($hoursLogged / $targetHours, 1.5); // cap at 150%

        // Add up to +15% based on hours studied
        $score += ($hoursRatio * 10);

        // 3. Compute task completion ratio
        $tasks = $user->tasks()->where('subject_id', $subject->id)->get();
        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        
        if ($totalTasks > 0) {
            $taskRatio = $completedTasks / $totalTasks;
            $score += ($taskRatio * 15); // Add up to +15%
        } else {
            $score += 8.0; // Moderate bonus if no tasks are defined
        }

        // 4. Compute productivity score ratio
        $avgProductivity = $user->studySessions()
            ->where('subject_id', $subject->id)
            ->avg('productivity_score') ?: 3.0; // out of 5

        $prodRatio = $avgProductivity / 5.0;
        $score += ($prodRatio * 10); // Add up to +10%

        // Clip final score between 40% and 98%
        $finalScore = min(max($score, 40.0), 98.0);

        // Confidence level increases with more logged study sessions (max 95%)
        $sessionCount = $user->studySessions()->where('subject_id', $subject->id)->count();
        $confidence = min(40.0 + ($sessionCount * 5.0), 95.0);

        // Compile factors and suggestions
        $factors = [
            "Completed " . round($hoursLogged, 1) . " hours out of a targeted " . $targetHours . " hours.",
            "Task board completion rate sits at " . ($totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 100) . "%.",
            "Average study block focus score: " . round($avgProductivity, 1) . "/5.",
        ];

        $suggestions = [];
        if ($hoursRatio < 0.6) {
            $suggestions[] = "Significantly increase your revision hours. You are currently below 60% of your target.";
        }
        if ($totalTasks > 0 && $completedTasks < $totalTasks) {
            $suggestions[] = "Clear the remaining " . ($totalTasks - $completedTasks) . " pending tasks on your Kanban board to gain confidence.";
        }
        if ($avgProductivity < 4.0) {
            $suggestions[] = "Try studying in shorter 25-minute Pomodoro cycles. Your average productivity score has room for growth.";
        }
        if (empty($suggestions)) {
            $suggestions[] = "Excellent work! Keep up the consistent streak to lock in your projected Grade A.";
        }

        return PerformancePrediction::create([
            'user_id' => $user->id,
            'subject_id' => $subject->id,
            'predicted_score' => round($finalScore, 2),
            'confidence_level' => round($confidence, 2),
            'factors_json' => [
                'factors' => $factors,
                'suggestions' => $suggestions,
            ],
            'predicted_at' => Carbon::now(),
        ]);
    }
}
