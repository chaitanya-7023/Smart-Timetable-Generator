<?php

namespace App\Console\Commands;

use App\Jobs\SendStudyReminderJob;
use Illuminate\Console\Command;

class SendStudyRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timetable:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan upcoming study slots and dispatch study reminder notifications to students';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Dispatching SendStudyReminderJob to scan academic slots...');
        SendStudyReminderJob::dispatchSync();
        $this->info('Scan and dispatches completed successfully.');
    }
}
