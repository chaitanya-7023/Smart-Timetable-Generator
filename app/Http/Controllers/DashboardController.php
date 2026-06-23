<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableSlot;
use App\Models\Exam;
use App\Models\Goal;
use App\Models\Subject;
use App\Services\AI\AIRecommendationService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected AIRecommendationService $recommendations;

    public function __construct()
    {
        $this->recommendations = new AIRecommendationService();
    }

    /**
     * Display the student productivity dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. Core Analytics Metrics
        $weeklyStudyMinutes = $user->studySessions()
            ->where('started_at', '>=', Carbon::now()->startOfWeek())
            ->sum('duration_minutes');
        $weeklyStudyHours = round($weeklyStudyMinutes / 60, 1);

        $totalTasksCount = $user->tasks()->count();
        $completedTasksCount = $user->tasks()->where('status', 'completed')->count();
        $taskCompletionPercentage = $totalTasksCount > 0 
            ? round(($completedTasksCount / $totalTasksCount) * 100) 
            : 100;

        // 2. Today's Timetable Slots
        $todaySlots = $user->timetableSlots()
            ->where('date', Carbon::today()->toDateString())
            ->with('subject')
            ->orderBy('start_time')
            ->get();

        $activeSlot = $todaySlots->first(function ($slot) {
            $now = Carbon::now();
            return $now->between($slot->start_time, $slot->end_time);
        });

        // 3. Upcoming Exams Countdown
        $upcomingExams = $user->exams()
            ->where('exam_date', '>=', Carbon::today()->toDateString())
            ->with('subject')
            ->orderBy('exam_date')
            ->take(3)
            ->get()
            ->map(function ($ex) {
                $days = Carbon::now()->diffInDays($ex->exam_date, false);
                $ex->days_remaining = max($days, 0);
                
                // Urgency color assignment (red < 7 days, amber < 14, green > 14)
                if ($ex->days_remaining < 7) {
                    $ex->urgency_color = 'danger';
                } elseif ($ex->days_remaining < 14) {
                    $ex->urgency_color = 'warning';
                } else {
                    $ex->urgency_color = 'success';
                }
                return $ex;
            });

        // 4. Active Goals Tracker
        $activeGoals = $user->goals()
            ->where('status', 'active')
            ->orderBy('deadline')
            ->take(2)
            ->get()
            ->map(function ($goal) {
                $goal->percentage = $goal->target_hours > 0 
                    ? round(($goal->achieved_hours / $goal->target_hours) * 100) 
                    : 0;
                return $goal;
            });

        // 5. Subject Attendance Risk Trigger (alerts user if < 75%)
        $attendanceAlerts = [];
        $subjects = $user->subjects()->get();
        foreach ($subjects as $sub) {
            $totalClasses = $user->attendance()->where('subject_id', $sub->id)->count();
            if ($totalClasses > 0) {
                $presentClasses = $user->attendance()
                    ->where('subject_id', $sub->id)
                    ->whereIn('status', ['present', 'late'])
                    ->count();
                $percentage = ($presentClasses / $totalClasses) * 100;
                
                if ($percentage < 75) {
                    $attendanceAlerts[] = [
                        'subject_name' => $sub->name,
                        'percentage' => round($percentage, 1),
                        'risk_level' => 'Critical Risk (< 75%)',
                    ];
                }
            }
        }

        // 6. AI Recommendations Tip Banners
        $aiTips = $this->recommendations->getStudyRecommendations($user);

        return view('dashboard.index', compact(
            'user',
            'weeklyStudyHours',
            'taskCompletionPercentage',
            'todaySlots',
            'activeSlot',
            'upcomingExams',
            'activeGoals',
            'attendanceAlerts',
            'aiTips'
        ));
    }
}
