<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\TimetableSlot;
use App\Notifications\StudyReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendStudyReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Executing SendStudyReminderJob scanning upcoming study blocks...");

        // Fetch slots starting in the next 15 minutes
        $now = Carbon::now();
        $in15Mins = Carbon::now()->addMinutes(15);

        $slots = TimetableSlot::with('user')
            ->where('slot_type', 'study')
            ->where('is_completed', false)
            ->whereBetween('start_time', [$now, $in15Mins])
            ->get();

        foreach ($slots as $slot) {
            $user = $slot->user;
            if ($user) {
                // Check if we already sent a reminder to prevent duplicates
                $alreadySent = $user->customNotifications()
                    ->where('type', 'study_reminder')
                    ->where('title', 'like', '%' . $slot->title . '%')
                    ->where('created_at', '>=', Carbon::today())
                    ->exists();

                if (!$alreadySent) {
                    Log::info("Sending study reminder to user ID: {$user->id} for slot: {$slot->title}");
                    $user->notify(new StudyReminderNotification($slot));
                }
            }
        }
    }
}
