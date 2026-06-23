<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Jobs\AnalyzeHabitsJob;
use App\Jobs\PredictPerformanceJob;
use Illuminate\Console\Command;

class AnalyzeHabitsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'study:analyze-habits';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze study patterns, calculate XP levels, and forecast exam performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        $this->info('Scanned ' . $users->count() . ' student profiles. Launching statistics analyzer jobs...');

        foreach ($users as $user) {
            $this->line("Dispatching stats analytics and predictions for student: {$user->name}...");
            AnalyzeHabitsJob::dispatchSync($user);
            PredictPerformanceJob::dispatchSync($user);
        }

        $this->info('All statistics analysis and performance prediction cycles dispatched.');
    }
}
