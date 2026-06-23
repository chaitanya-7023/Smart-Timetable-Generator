<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\AI\AIPerformancePredictionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PredictPerformanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(AIPerformancePredictionService $predictionService): void
    {
        Log::info("Executing PredictPerformanceJob in background queue for user ID: {$this->user->id}");
        
        $subjects = $this->user->subjects()->get();
        foreach ($subjects as $subject) {
            Log::info("Predicting performance for User {$this->user->id} in Subject {$subject->name}");
            $predictionService->predictPerformance($this->user, $subject);
        }
    }
}
