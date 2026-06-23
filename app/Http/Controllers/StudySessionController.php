<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudySession;
use App\Models\Subject;
use Carbon\Carbon;

class StudySessionController extends Controller
{
    /**
     * Start a real-time study session.
     */
    public function start(Request $request)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'session_type' => ['required', 'in:pomodoro,free'],
        ]);

        $user = $request->user();

        // Ensure there is no active running session to prevent overlap logs
        $activeSession = $user->studySessions()->whereNull('ended_at')->first();
        if ($activeSession) {
            return response()->json([
                'error' => 'A study session is already active!',
                'session' => $activeSession
            ], 422);
        }

        $session = StudySession::create([
            'user_id' => $user->id,
            'subject_id' => $request->input('subject_id'),
            'started_at' => Carbon::now(),
            'ended_at' => null,
            'duration_minutes' => 0,
            'session_type' => $request->input('session_type'),
            'productivity_score' => null,
        ]);

        return response()->json([
            'success' => 'Study session started successfully.',
            'session_id' => $session->id,
            'started_at' => $session->started_at->toIso8601String()
        ]);
    }

    /**
     * Stop the running study session and allocate XP awards.
     */
    public function stop(Request $request)
    {
        $request->validate([
            'productivity_score' => ['required', 'integer', 'between:1,5'],
        ]);

        $user = $request->user();
        $session = $user->studySessions()->whereNull('ended_at')->first();

        if (!$session) {
            return response()->json(['error' => 'No active study session found!'], 404);
        }

        $now = Carbon::now();
        $duration = max($session->started_at->diffInMinutes($now), 1);

        $session->update([
            'ended_at' => $now,
            'duration_minutes' => $duration,
            'productivity_score' => $request->input('productivity_score'),
        ]);

        // Gamification: +10 XP for completed session!
        $user->increment('xp', 10);

        // Update streak multiplier if this is the first session today
        $alreadyStudiedToday = $user->studySessions()
            ->whereDate('ended_at', Carbon::today())
            ->where('id', '!=', $session->id)
            ->exists();

        if (!$alreadyStudiedToday) {
            $user->increment('streak_days', 1);
            $user->increment('xp', 5); // +5 XP streak day reward
        }

        // Trigger asynchronous Performance Predictor recalculation
        try {
            if (class_exists(\App\Jobs\PredictPerformanceJob::class)) {
                \App\Jobs\PredictPerformanceJob::dispatch($user, $session->subject);
            } else {
                $service = new \App\Services\AI\AIPerformancePredictionService();
                $service->predictPerformance($user, $session->subject);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Asynchronous grade forecasting skipped post-session: " . $e->getMessage());
        }

        return response()->json([
            'success' => 'Study session logged. Great job!',
            'duration_minutes' => $duration,
            'xp_earned' => $alreadyStudiedToday ? 10 : 15,
            'new_xp' => $user->xp,
            'new_streak' => $user->streak_days
        ]);
    }

    /**
     * Display a manual list of historic sessions.
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $sessions = $user->studySessions()
            ->with('subject')
            ->whereNotNull('ended_at')
            ->orderBy('started_at', 'desc')
            ->paginate(15);

        $subjects = $user->subjects()->get();

        return view('study.sessions', compact('sessions', 'subjects'));
    }

    /**
     * Log a session manually.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'duration_minutes' => ['required', 'integer', 'between:1,480'],
            'productivity_score' => ['required', 'integer', 'between:1,5'],
        ]);

        $user = $request->user();
        $date = Carbon::parse($request->input('date'));
        
        $start = $date->copy()->setTime(10, 0);
        $end = $start->copy()->addMinutes($request->input('duration_minutes'));

        StudySession::create([
            'user_id' => $user->id,
            'subject_id' => $request->input('subject_id'),
            'started_at' => $start,
            'ended_at' => $end,
            'duration_minutes' => $request->input('duration_minutes'),
            'session_type' => 'free',
            'productivity_score' => $request->input('productivity_score'),
        ]);

        $user->increment('xp', 10);

        return redirect()->back()->with('success', 'Study session logged successfully!');
    }
}
