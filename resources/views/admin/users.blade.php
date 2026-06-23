@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Header banner -->
    <div class="relative rounded-3xl bg-gradient-to-r from-[#0F1117] via-[#1A1D26] to-[#12151E] border border-slate-800/80 p-8 overflow-hidden shadow-lg">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-10"></div>
        <div class="absolute -right-[10%] -top-[20%] w-[35%] h-[70%] bg-blue-500/5 filter blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight font-sans">User Access Control</h2>
                <p class="text-xs text-slate-400 mt-1">Review active student metrics, adjust permission scopes, and monitor academic progress.</p>
            </div>
            
            <div class="flex items-center gap-3 relative z-10">
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-slate-850 hover:bg-slate-800 border border-slate-800 rounded-xl text-xs font-bold text-slate-300 transition">
                    📊 System Overview
                </a>
                <a href="{{ route('admin.ai-logs') }}" class="px-4 py-2.5 bg-rose-500/10 border border-rose-500/20 hover:bg-rose-500/25 rounded-xl text-xs font-extrabold text-rose-400 transition">
                    ⚙ AI Token Logs
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
    <div class="p-4 bg-emerald-500/10 border border-emerald-500/25 rounded-2xl text-xs font-semibold text-emerald-400">
        ✨ {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="p-4 bg-rose-500/10 border border-rose-500/25 rounded-2xl text-xs font-semibold text-rose-450">
        ⚠️ {{ session('error') }}
    </div>
    @endif

    <!-- 2. Users Table glass panel -->
    <div class="glass-panel p-6 rounded-3xl space-y-6">
        <div>
            <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Registered Accounts</h3>
            <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Database audit registry</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left text-slate-300">
                <thead>
                    <tr class="border-b border-slate-800 text-[9px] uppercase font-bold text-slate-500 tracking-wider">
                        <th class="py-2.5 px-3">Student</th>
                        <th class="py-2.5 px-3">Role</th>
                        <th class="py-2.5 px-3 text-center">XP level</th>
                        <th class="py-2.5 px-3 text-center">Daily Target</th>
                        <th class="py-2.5 px-3 text-center">Active Window</th>
                        <th class="py-2.5 px-3 text-center">Registered</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="border-b border-slate-850 hover:bg-slate-900/10 transition @if($user->id === auth()->id()) bg-slate-900/20 @endif">
                        <td class="py-3.5 px-3 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-black text-[10px] shrink-0 shadow-inner border border-slate-700">
                                {{ strtoupper(substr($user->name, 0, 1)) }}{{ count(explode(' ', $user->name)) > 1 ? strtoupper(substr(explode(' ', $user->name)[1], 0, 1)) : '' }}
                            </div>
                            <div>
                                <span class="block font-bold text-white">{{ $user->name }}</span>
                                <span class="block text-[10px] text-slate-500">{{ $user->email }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 uppercase tracking-wider text-[10px] font-bold">
                            <span class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider 
                                  {{ $user->role === 'admin' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-blue-500/10 text-blue-400 border border-blue-500/20' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center font-extrabold text-[#22C55E]">
                            ✨ {{ number_format($user->xp) }} XP
                        </td>
                        <td class="py-3.5 px-3 text-center text-slate-400">
                            {{ $user->daily_study_hours ?? 0 }} hrs/day
                        </td>
                        <td class="py-3.5 px-3 text-center text-[10px] text-slate-400">
                            @if($user->preferred_study_start && $user->preferred_study_end)
                                {{ \Carbon\Carbon::parse($user->preferred_study_start)->format('H:i') }} - {{ \Carbon\Carbon::parse($user->preferred_study_end)->format('H:i') }}
                            @else
                                <span class="text-slate-650 font-bold">Not set</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-center text-slate-500 font-semibold">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-3.5 px-3 text-right">
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.toggle-role', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-slate-850 hover:bg-slate-800 border border-slate-700/80 rounded-lg text-[10px] font-bold text-slate-300 hover:text-white transition">
                                    🔄 Toggle Role
                                </button>
                            </form>
                            @else
                            <span class="text-[9px] font-bold text-slate-500 tracking-wider">Self Account</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-500 font-bold">No accounts registered in database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Styled pagination links -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection
