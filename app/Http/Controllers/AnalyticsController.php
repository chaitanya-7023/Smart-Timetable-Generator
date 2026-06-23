<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudySession;
use App\Models\Subject;
use App\Services\AI\AIHabitAnalysisService;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected AIHabitAnalysisService $habitAnalysisService;

    public function __construct()
    {
        $this->habitAnalysisService = new AIHabitAnalysisService();
    }

    /**
     * Display the visual charts analytics dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Ensure there is at least one habit analysis compiled
        $latestAnalysis = $user->habitAnalyses()->orderBy('analysed_at', 'desc')->first();
        if (!$latestAnalysis) {
            $latestAnalysis = $this->habitAnalysisService->analyzeHabits($user);
        }

        return view('analytics.index', compact('latestAnalysis'));
    }

    /**
     * Fetch JSON datasets for Chart.js rendering.
     */
    public function dashboardData(Request $request)
    {
        $user = $request->user();

        // 1. Bar Chart: Weekly study hours (past 7 days)
        $weeklyHours = [];
        $weeklyLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyLabels[] = $date->format('D (m/d)');
            
            $minutes = $user->studySessions()
                ->whereDate('started_at', $date)
                ->whereNotNull('ended_at')
                ->sum('duration_minutes');
            
            $weeklyHours[] = round($minutes / 60, 1);
        }

        // 2. Doughnut Chart: Subject time distribution
        $subjects = $user->subjects()->get();
        $subjectLabels = [];
        $subjectHours = [];
        $subjectColors = [];

        foreach ($subjects as $sub) {
            $minutes = $user->studySessions()
                ->where('subject_id', $sub->id)
                ->whereNotNull('ended_at')
                ->sum('duration_minutes');

            if ($minutes > 0) {
                $subjectLabels[] = $sub->name;
                $subjectHours[] = round($minutes / 60, 1);
                $subjectColors[] = $sub->color_hex;
            }
        }

        // Add fallback if no study data is logged yet
        if (empty($subjectLabels)) {
            $subjectLabels = ['No Data Yet'];
            $subjectHours = [1];
            $subjectColors = ['#475569'];
        }

        // 3. Line Chart: Focus Productivity scores (last 10 sessions)
        $recentSessions = $user->studySessions()
            ->with('subject')
            ->whereNotNull('ended_at')
            ->whereNotNull('productivity_score')
            ->orderBy('started_at', 'desc')
            ->take(10)
            ->get()
            ->reverse(); // plot chronologically

        $productivityTrends = [];
        $productivityLabels = [];

        foreach ($recentSessions as $sess) {
            $productivityTrends[] = $sess->productivity_score;
            $productivityLabels[] = $sess->started_at->format('M d H:i') . " (" . substr($sess->subject->name, 0, 8) . "...)" ;
        }

        return response()->json([
            'weekly' => [
                'labels' => $weeklyLabels,
                'data' => $weeklyHours
            ],
            'distribution' => [
                'labels' => $subjectLabels,
                'data' => $subjectHours,
                'colors' => $subjectColors
            ],
            'trend' => [
                'labels' => $productivityLabels,
                'data' => $productivityTrends
            ]
        ]);
    }
}
