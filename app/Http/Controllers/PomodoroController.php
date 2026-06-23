<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PomodoroSession;
use App\Models\StudySession;
use App\Models\Subject;
use Carbon\Carbon;

class PomodoroController extends Controller
{
    /**
     * Renders the spectacular circular Pomodoro timer page.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $subjects = $user->subjects()->get();
        return view('study.timer', compact('subjects'));
    }

    /**
     * Initialize a new Pomodoro session.
     */
    public function start(Request $request)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'work_minutes' => ['required', 'integer', 'between:5,60'],
            'break_minutes' => ['required', 'integer', 'between:1,30'],
        ]);

        $user = $request->user();

        // 1. Create base study session
        $studySession = StudySession::create([
            'user_id' => $user->id,
            'subject_id' => $request->input('subject_id'),
            'started_at' => Carbon::now(),
            'ended_at' => null,
            'duration_minutes' => 0,
            'session_type' => 'pomodoro',
            'productivity_score' => null,
        ]);

        // 2. Attach Pomodoro log
        $pomo = PomodoroSession::create([
            'user_id' => $user->id,
            'study_session_id' => $studySession->id,
            'work_minutes' => $request->input('work_minutes'),
            'break_minutes' => $request->input('break_minutes'),
            'completed_cycles' => 0,
        ]);

        return response()->json([
            'success' => 'Pomodoro session successfully initialized.',
            'study_session_id' => $studySession->id,
            'pomodoro_id' => $pomo->id,
        ]);
    }

    /**
     * Record a completed work/focus cycle.
     */
    public function completeCycle(Request $request)
    {
        $request->validate([
            'study_session_id' => ['required', 'exists:study_sessions,id'],
        ]);

        $user = $request->user();
        $studySession = $user->studySessions()->findOrFail($request->input('study_session_id'));
        $pomo = $studySession->pomodoroSession;

        if (!$pomo) {
            return response()->json(['error' => 'No active Pomodoro attachment found!'], 404);
        }

        // Increment cycles
        $pomo->increment('completed_cycles', 1);

        // Award +5 XP per cycle completed!
        $user->increment('xp', 5);

        return response()->json([
            'success' => 'Pomodoro work cycle completed. Take a rest break!',
            'completed_cycles' => $pomo->completed_cycles,
            'xp_awarded' => 5,
            'new_xp' => $user->xp
        ]);
    }
}
