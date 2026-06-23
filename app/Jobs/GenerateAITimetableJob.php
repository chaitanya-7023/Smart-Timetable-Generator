<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\AI\AITimetableService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateAITimetableJob implements ShouldQueue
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
    public function handle(AITimetableService $timetableService): void
    {
        Log::info("Running GenerateAITimetableJob in background queue for user ID: {$this->user->id}");
        $timetableService->generateTimetable($this->user);
    }
}
