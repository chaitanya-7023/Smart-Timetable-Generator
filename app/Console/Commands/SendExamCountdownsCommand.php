<?php

namespace App\Console\Commands;

use App\Models\Exam;
use App\Notifications\ExamAlertNotification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendExamCountdownsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exams:send-countdowns';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan upcoming exam schedules and notify students at 7, 3, and 1 day countdown thresholds';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Scanning all database exam entries...');
        
        $exams = Exam::with('user', 'subject')
            ->where('exam_date', '>=', Carbon::today())
            ->get();

        $count = 0;
        foreach ($exams as $exam) {
            $user = $exam->user;
            if (!$user) continue;

            $examDate = Carbon::parse($exam->exam_date);
            $diffInDays = Carbon::today()->diffInDays($examDate, false);

            // Alert at 7, 3, or 1 days before
            if (in_array($diffInDays, [7, 3, 1])) {
                $this->line("Notifying {$user->name} that '{$exam->name}' is in {$diffInDays} days.");
                
                // Prevent duplicate notifications in the same day
                $alreadySent = $user->customNotifications()
                    ->where('type', 'exam_countdown')
                    ->where('title', 'like', '%' . $exam->name . '%')
                    ->whereDate('created_at', Carbon::today())
                    ->exists();

                if (!$alreadySent) {
                    $user->notify(new ExamAlertNotification($exam, $diffInDays));
                    $count++;
                }
            }
        }

        $this->info("Scan completed. Sent {$count} exam alert notifications.");
    }
}
