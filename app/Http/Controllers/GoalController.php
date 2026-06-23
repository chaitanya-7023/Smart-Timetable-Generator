<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Goal;
use App\Services\AI\AIGoalPredictionService;
use Carbon\Carbon;

class GoalController extends Controller
{
    protected AIGoalPredictionService $goalPrediction;

    public function __construct()
    {
        $this->goalPrediction = new AIGoalPredictionService();
    }

    /**
     * Display a listing of goals and call AI predictions.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Fetch goals
        $goals = $user->goals()->orderBy('deadline')->get();

        // Refresh AI success rate prediction dynamically on fetch for active goals
        foreach ($goals as $goal) {
            if ($goal->status === 'active') {
                $this->goalPrediction->predictGoalSuccess($user, $goal);
            }
        }

        $active = $goals->where('status', 'active');
        $completed = $goals->where('status', 'completed');
        $failed = $goals->where('status', 'failed');

        return view('goals.index', compact('goals', 'active', 'completed', 'failed'));
    }

    /**
     * Store a newly created goal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:weekly,monthly'],
            'target_hours' => ['required', 'integer', 'between:1,300'],
            'deadline' => ['required', 'date', 'after:today'],
        ]);

        $user = $request->user();

        $goal = Goal::create([
            'user_id' => $user->id,
            'title' => $request->input('title'),
            'type' => $request->input('type'),
            'target_hours' => $request->input('target_hours'),
            'achieved_hours' => 0,
            'deadline' => $request->input('deadline'),
            'status' => 'active',
            'ai_predicted_success_rate' => 0.5,
        ]);

        // Pre-predict success rate
        $this->goalPrediction->predictGoalSuccess($user, $goal);

        return redirect()->route('goals.index')->with('success', "Goal '{$goal->title}' set successfully!");
    }

    /**
     * Increment achieved study hours for a specific goal.
     */
    public function updateProgress(Request $request, $id)
    {
        $request->validate([
            'increment_hours' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();
        $goal = $user->goals()->findOrFail($id);

        if ($goal->status !== 'active') {
            return response()->json(['error' => 'Cannot update progress on an inactive goal.'], 422);
        }

        $newHours = $goal->achieved_hours + $request->input('increment_hours');
        $goal->achieved_hours = min($newHours, $goal->target_hours);

        if ($goal->achieved_hours >= $goal->target_hours) {
            $goal->status = 'completed';
            
            // Gamification: +50 XP on Goal completion!
            $user->increment('xp', 50);

            // Award standard completed badge if first completed monthly goal
            if ($goal->type === 'monthly') {
                $badges = $user->badges ?? [];
                if (!in_array('Perfect Week', $badges)) {
                    $badges[] = 'Perfect Week';
                    $user->update(['badges' => $badges]);
                }
            }
        }

        $goal->save();

        // Re-predict success rate
        $newPrediction = $this->goalPrediction->predictGoalSuccess($user, $goal);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => 'Goal progress updated successfully.',
                'achieved_hours' => $goal->achieved_hours,
                'status' => $goal->status,
                'ai_predicted_success_rate' => $newPrediction,
                'new_xp' => $user->xp
            ]);
        }

        return redirect()->route('goals.index')->with('success', 'Goal progress updated!');
    }

    /**
     * Delete a goal.
     */
    public function destroy(Request $request, $id)
    {
        $goal = Goal::where('user_id', $request->user()->id)->findOrFail($id);
        $title = $goal->title;
        $goal->delete();

        return redirect()->route('goals.index')->with('success', "Goal '{$title}' successfully deleted.");
    }
}
