<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\Goal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AIGoalPredictionService
{
    protected AIProvider $ai;

    public function __construct()
    {
        $this->ai = new AIProvider();
    }

    /**
     * Predict the success probability of a user's academic goal (value 0.0 to 1.0).
     *
     * @param User $user
     * @param Goal $goal
     * @return float
     */
    public function predictGoalSuccess(User $user, Goal $goal): float
    {
        $daysRemaining = max(Carbon::now()->diffInDays($goal->deadline, false), 1);
        $hoursRemaining = max($goal->target_hours - $goal->achieved_hours, 0);

        if ($hoursRemaining === 0) {
            return 1.0; // Already achieved!
        }

        // Get past 7 days study hours for velocity check
        $pastWeekSessions = $user->studySessions()
            ->where('started_at', '>=', Carbon::now()->subDays(7))
            ->get();
        
        $pastWeekHours = $pastWeekSessions->sum('duration_minutes') / 60;
        $dailyVelocity = $pastWeekHours / 7.0;

        try {
            $this->ai->setUserId($user->id);

            $systemPrompt = "You are a mathematical productivity predictor. Given a goal with target hours, achieved hours, days remaining, and historical study hours speed, return ONLY a single float representing the success probability between 0.0 and 1.0. Do not include markdown code block formatting or explanations.";

            $userPrompt = sprintf(
                "Goal: '%s'\nTarget Hours: %d\nAchieved Hours: %d\nDays Remaining: %d\nTotal Study Hours Last 7 Days: %.1f\nDaily Velocity: %.2f hours/day",
                $goal->title,
                $goal->target_hours,
                $goal->achieved_hours,
                $daysRemaining,
                $pastWeekHours,
                $dailyVelocity
            );

            $response = $this->ai->query($systemPrompt, $userPrompt, false);
            $probability = floatval(trim($response));

            if ($probability >= 0.0 && $probability <= 1.0) {
                // Update goal prediction rate
                $goal->update(['ai_predicted_success_rate' => $probability]);
                return $probability;
            }

            throw new \Exception("Response not inside valid probability float bounds: " . $response);

        } catch (\Exception $e) {
            Log::warning("AI Goal Success Prediction failed: {$e->getMessage()}. Invoking local velocity-model fallback.");
            return $this->localGoalPredictor($user, $goal, $daysRemaining, $hoursRemaining, $dailyVelocity);
        }
    }

    /**
     * Local mathematical goal predictor based on hourly velocity.
     */
    protected function localGoalPredictor(User $user, Goal $goal, int $daysRemaining, int $hoursRemaining, float $dailyVelocity): float
    {
        // Daily velocity needed to achieve goal
        $requiredDailyVelocity = $hoursRemaining / $daysRemaining;

        if ($requiredDailyVelocity <= 0.0) {
            return 1.0;
        }

        // Compute velocity ratio
        // If current daily velocity matches or exceeds required daily velocity, probability is high
        $ratio = $dailyVelocity / $requiredDailyVelocity;

        // Base probability starts at 0.5
        // Scale probability according to ratio
        if ($ratio >= 1.0) {
            // Student is on track or ahead
            $probability = 0.7 + (min($ratio - 1.0, 1.0) * 0.25); // cap at 0.95
        } else {
            // Student is behind
            $probability = 0.7 * $ratio; // scale down
        }

        // Add a penalty if deadline is less than 3 days and hours remaining is more than 5h
        if ($daysRemaining <= 3 && $hoursRemaining > 5) {
            $probability *= 0.5; // heavy penalty due to high cram risk
        }

        // Clamp final probability
        $finalProb = min(max($probability, 0.05), 0.99);

        // Update goal record
        $goal->update(['ai_predicted_success_rate' => $finalProb]);

        return floatval(round($finalProb, 2));
    }
}
