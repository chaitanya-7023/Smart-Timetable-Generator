<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudySession;
use App\Models\AILog;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard metrics and LLM API cost summaries.
     */
    public function index(Request $request)
    {
        $totalUsers = User::count();
        $totalSessions = StudySession::count();
        
        // Compute AI API expenses from ai_logs table
        $totalAiCost = AILog::sum('cost_estimate');
        $totalTokens = AILog::sum('tokens_used');
        $successRate = AILog::count() > 0 
            ? round((AILog::where('is_success', true)->count() / AILog::count()) * 100, 1) 
            : 100.0;

        // Group token usage by provider
        $providerCosts = AILog::select('provider', DB::raw('SUM(cost_estimate) as cost'), DB::raw('SUM(tokens_used) as tokens'))
            ->groupBy('provider')
            ->get();

        // Get recent AI calls for quick diagnostics
        $recentAiCalls = AILog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSessions',
            'totalAiCost',
            'totalTokens',
            'successRate',
            'providerCosts',
            'recentAiCalls'
        ));
    }

    /**
     * Display the users list and support role changes.
     */
    public function users(Request $request)
    {
        $users = User::orderBy('name')->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Change a user's administrative role.
     */
    public function toggleRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === $request->user()->id) {
            return redirect()->back()->with('error', 'You cannot change your own administrative role!');
        }

        $user->role = $user->role === 'admin' ? 'student' : 'admin';
        $user->save();

        return redirect()->back()->with('success', "Role for '{$user->name}' updated to {$user->role} successfully.");
    }

    /**
     * Display all AI Logs audit feed.
     */
    public function aiLogs(Request $request)
    {
        $logs = AILog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.ai_logs', compact('logs'));
    }
}
