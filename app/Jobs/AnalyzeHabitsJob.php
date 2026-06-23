<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\AI\AIHabitAnalysisService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AnalyzeHabitsJob implements ShouldQueue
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
    public function handle(AIHabitAnalysisService $habitAnalysisService): void
    {
        Log::info("Executing AnalyzeHabitsJob in background queue for user ID: {$this->user->id}");
        $habitAnalysisService->analyzeHabits($this->user);
    }
}
