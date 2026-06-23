@extends('layouts.app')

@section('title', 'Study Circles & Cooperative Leaderboards')

@section('content')
<div class="space-y-6" x-data="groupCirclesManager()">
    
    <!-- 1. Header controls with join & create triggers -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        
        <!-- Left details -->
        <div class="relative z-10">
            <h2 class="text-md font-extrabold text-white tracking-tight">Study Circles</h2>
            <p class="text-xs text-slate-400 mt-1">Form study circles with peers, share calendars, and compete on the weekly XP leaderboard!</p>
            
            <button type="button" @click="openCreateModal = true" class="mt-4 flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
                <span>➕ Create New Circle</span>
            </button>
        </div>

        <!-- Right join form -->
        <div class="bg-slate-900/60 border border-slate-800/80 p-4 rounded-2xl flex flex-col justify-between relative z-10">
            <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest mb-2">Join Circle Circle</span>
            
            <form method="POST" action="{{ route('groups.join') }}" class="flex items-center gap-3">
                @csrf
                <input type="text" name="invite_code" placeholder="Enter Invite Code (e.g. MATH-ELITE-77)" class="flex-grow bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:outline-none" required>
                <button type="submit" class="px-4 py-2.5 bg-[#10B981] hover:brightness-110 text-xs font-extrabold text-white rounded-xl shadow-md transition shrink-0 cursor-pointer">
                    Join Group
                </button>
            </form>
        </div>
    </div>

    <!-- 2. Groups lists & leaderboards -->
    <div class="space-y-8">
        @forelse($groups as $group)
        <div class="glass-panel p-6 rounded-3xl space-y-6 glow-card">
            
            <!-- Group title header -->
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-4">
                <div>
                    <h3 class="text-md font-extrabold text-white tracking-tight">{{ $group->name }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Invite Code:</span>
                        <span class="text-[9px] font-extrabold text-[#4F6EF7] bg-[#4F6EF7]/10 px-2 py-0.5 rounded border border-[#4F6EF7]/20 select-all" title="Share this code with your classmates!">{{ $group->invite_code }}</span>
                    </div>
                </div>

                <!-- Leave Group -->
                <form method="POST" action="{{ route('groups.leave', $group->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to leave this study circle?');">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-rose-500 hover:underline border border-rose-500/20 hover:bg-rose-500/10 px-3 py-1.5 rounded-lg transition">
                        Leave Circle
                    </button>
                </form>
            </div>

            <!-- Leaderboard members list -->
            <div class="space-y-3">
                <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest px-1">Study Leaderboard (XP)</span>
                
                <div class="space-y-2">
                    @foreach($group->leaderboard as $member)
                    <div class="p-3.5 rounded-2xl border border-slate-800/60 flex items-center justify-between gap-4"
                         :class="darkMode ? 'bg-slate-900/30' : 'bg-white'">
                        
                        <div class="flex items-center gap-4">
                            <!-- Rank indicators -->
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-xs shadow-inner"
                                 :class="{
                                     'bg-amber-400/10 text-amber-400 border border-amber-400/25': {{ $member->rank }} === 1,
                                     'bg-slate-400/10 text-slate-400 border border-slate-400/25': {{ $member->rank }} === 2,
                                     'bg-amber-700/10 text-amber-600 border border-amber-700/25': {{ $member->rank }} === 3,
                                     'bg-slate-800 text-slate-500': {{ $member->rank }} > 3
                                 }">
                                <span x-text="
                                    {{ $member->rank }} === 1 ? '🥇' : (
                                    {{ $member->rank }} === 2 ? '🥈' : (
                                    {{ $member->rank }} === 3 ? '🥉' : '{{ $member->rank }}'
                                    ))
                                "></span>
                            </div>

                            <!-- Member avatar & details -->
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-black text-xs shrink-0 shadow-inner border border-slate-700">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}{{ count(explode(' ', $member->name)) > 1 ? strtoupper(substr(explode(' ', $member->name)[1], 0, 1)) : '' }}
                                </div>
                                <div>
                                    <span class="block font-bold text-xs text-white">{{ $member->name }}</span>
                                    <span class="block text-[9px] font-bold text-slate-500 mt-0.5 uppercase tracking-wider">{{ $member->pivot->role }} member</span>
                                </div>
                            </div>
                        </div>

                        <!-- Score -->
                        <span class="text-xs font-black text-[#22C55E] tracking-wider" x-text="'✨ ' + {{ $member->xp }} + ' XP'"></span>

                    </div>
                    @endforeach
                </div>
            </div>

        </div>
        @empty
        <div class="text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
            <span class="text-4xl">🌍</span>
            <h4 class="text-sm font-bold text-white mt-3">No study circles joined</h4>
            <p class="text-xs text-slate-500 mt-1">Form study circles with classmates by creating a group or entering invite codes!</p>
        </div>
        @endforelse
    </div>

    <!-- 3. CREATE CIRCLE MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openCreateModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openCreateModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Create Study Circle</h3>
                <button type="button" @click="openCreateModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form method="POST" action="{{ route('groups.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Group Circle Name</label>
                    <input type="text" name="name" placeholder="e.g. Elite CS Engineers" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <p class="text-[9px] text-slate-500 leading-relaxed">Creating a study circle awards you **+20 XP points** and generates a unique invite link. Invite codes can be shared freely with other students.</p>

                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3 rounded-xl shadow-lg transition">
                    Create & Claim XP
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function groupCirclesManager() {
        return {
            openCreateModal: false
        }
    }
</script>
@endsection
