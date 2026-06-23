<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyGroup;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Support\Str;

class GroupStudyController extends Controller
{
    /**
     * Display study groups list, schedules, and active XP leaderboards.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Fetch groups user is a member of
        $groups = $user->studyGroups()->with('members')->get();

        // Calculate leaderboards for each group
        foreach ($groups as $group) {
            // Sort group members by XP
            $group->leaderboard = $group->members()
                ->orderBy('xp', 'desc')
                ->get()
                ->map(function ($member, $index) {
                    $member->rank = $index + 1;
                    return $member;
                });
        }

        return view('groups.index', compact('groups'));
    }

    /**
     * Create a new study group.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $user = $request->user();
        
        // Generate unique invite code
        $inviteCode = strtoupper(Str::slug($request->input('name')) . '-' . Str::random(4));

        $group = StudyGroup::create([
            'name' => $request->input('name'),
            'created_by' => $user->id,
            'invite_code' => $inviteCode,
        ]);

        // Add creator as admin
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);

        // Reward creator with +20 XP!
        $user->increment('xp', 20);

        return redirect()->route('groups.index')->with('success', "Study group '{$group->name}' created successfully! Invite Code: {$inviteCode}");
    }

    /**
     * Join a study group using a shared invite code.
     */
    public function join(Request $request)
    {
        $request->validate([
            'invite_code' => ['required', 'string', 'exists:study_groups,invite_code'],
        ]);

        $user = $request->user();
        $group = StudyGroup::where('invite_code', $request->input('invite_code'))->firstOrFail();

        // Check if already a member
        $alreadyMember = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyMember) {
            return redirect()->back()->with('error', 'You are already a member of this study group!');
        }

        // Add user
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'member',
        ]);

        // Reward user with +10 XP!
        $user->increment('xp', 10);

        return redirect()->route('groups.index')->with('success', "Successfully joined '{$group->name}' study circle!");
    }

    /**
     * Leave a study group.
     */
    public function leave(Request $request, $id)
    {
        $user = $request->user();
        $group = StudyGroup::findOrFail($id);

        $member = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // If admin and last member, delete group
        $memberCount = GroupMember::where('group_id', $group->id)->count();

        if ($member->role === 'admin' && $memberCount === 1) {
            $group->delete();
            return redirect()->route('groups.index')->with('success', 'Left and disbanded the study group.');
        }

        $member->delete();
        return redirect()->route('groups.index')->with('success', 'Left the study group.');
    }
}
