@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Header banner -->
    <div class="relative rounded-3xl bg-gradient-to-r from-[#0F1117] via-[#1A1D26] to-[#12151E] border border-slate-800/80 p-8 overflow-hidden shadow-lg">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-10"></div>
        <div class="absolute -right-[10%] -top-[20%] w-[35%] h-[70%] bg-rose-500/5 filter blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight font-sans">Administrative Operations</h2>
                <p class="text-xs text-slate-400 mt-1">Audit token costs, monitor AI scheduler efficiency, and manage student security roles.</p>
            </div>
            
            <div class="flex items-center gap-3 relative z-10">
                <a href="{{ route('admin.users') }}" class="px-4 py-2.5 bg-slate-850 hover:bg-slate-800 border border-slate-800 rounded-xl text-xs font-bold text-slate-300 transition">
                    👤 Manage Users
                </a>
                <a href="{{ route('admin.ai-logs') }}" class="px-4 py-2.5 bg-rose-500/10 border border-rose-500/20 hover:bg-rose-500/25 rounded-xl text-xs font-extrabold text-rose-400 transition">
                    ⚙ AI Token logs
                </a>
            </div>
        </div>
    </div>

    <!-- 2. System KPI stats cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Users -->
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-slate-600 relative overflow-hidden transition duration-300">
            <span class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Student Registrations</span>
            <span class="block text-2xl font-black text-white mt-1.5 tracking-tight">{{ $totalUsers }} users</span>
        </div>

        <!-- Sessions -->
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-slate-600 relative overflow-hidden transition duration-300">
            <span class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Global study Sessions</span>
            <span class="block text-2xl font-black text-white mt-1.5 tracking-tight">{{ $totalSessions }} sessions</span>
        </div>

        <!-- API cost -->
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-rose-500 relative overflow-hidden transition duration-300 shadow-lg shadow-rose-950/5">
            <span class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Aggregated LLM cost</span>
            <span class="block text-2xl font-black text-rose-400 mt-1.5 tracking-tight">${{ number_format($totalAiCost, 4) }}</span>
            <span class="block text-[8px] font-bold text-slate-500 uppercase mt-2">Tokens spent: {{ number_format($totalTokens) }}</span>
        </div>

        <!-- Success Rate -->
        <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-emerald-500 relative overflow-hidden transition duration-300">
            <span class="block text-xs font-bold text-slate-500 uppercase tracking-widest">API success Rate</span>
            <span class="block text-2xl font-black text-emerald-400 mt-1.5 tracking-tight">{{ $successRate }}%</span>
            <span class="block text-[8px] font-bold text-slate-500 uppercase mt-2">No connection bottlenecks</span>
        </div>
    </div>

    <!-- 3. Ratios and recent queries split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Provider breakdowns (1/3 col) -->
        <div class="glass-panel p-6 rounded-3xl space-y-4">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Provider Allocations</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Token consumption ratios</span>
            </div>

            <div class="space-y-4">
                @forelse($providerCosts as $pc)
                <div class="p-4 bg-slate-900/40 border border-slate-800/80 rounded-2xl space-y-2">
                    <div class="flex justify-between items-center text-xs font-bold">
                        <span class="text-white uppercase tracking-wider">{{ $pc->provider }}</span>
                        <span class="text-rose-400">${{ number_format($pc->cost, 4) }}</span>
                    </div>
                    <div class="flex justify-between text-[10px] text-slate-500 font-semibold">
                        <span>Tokens consumed:</span>
                        <span>{{ number_format($pc->tokens) }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-slate-500 font-bold text-xs">No active API queries mapped yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Right: Recent Queries feed (2/3 cols) -->
        <div class="lg:col-span-2 glass-panel p-6 rounded-3xl space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Auditor Live Feed</h3>
                    <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Diagnosing latest LLM transactions</span>
                </div>
                <a href="{{ route('admin.ai-logs') }}" class="text-xs font-bold text-rose-500 hover:underline">Full auditor feed</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead>
                        <tr class="border-b border-slate-800 text-[9px] uppercase font-bold text-slate-500 tracking-wider">
                            <th class="py-2.5 px-3">Date</th>
                            <th class="py-2.5 px-3">Student</th>
                            <th class="py-2.5 px-3">Model</th>
                            <th class="py-2.5 px-3 text-center">Tokens</th>
                            <th class="py-2.5 px-3 text-center">Cost</th>
                            <th class="py-2.5 px-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAiCalls as $log)
                        <tr class="border-b border-slate-850 hover:bg-slate-900/10 transition">
                            <td class="py-3.5 px-3 font-semibold text-slate-400">
                                {{ $log->created_at->format('M d H:i:s') }}
                            </td>
                            <td class="py-3.5 px-3 font-bold text-white">
                                {{ $log->user ? $log->user->name : 'System Scheduler' }}
                            </td>
                            <td class="py-3.5 px-3 uppercase tracking-wider text-[10px] text-slate-400">
                                {{ $log->provider }} ({{ $log->model }})
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                {{ number_format($log->tokens_used) }}
                            </td>
                            <td class="py-3.5 px-3 text-center font-semibold text-rose-450">
                                ${{ number_format($log->cost_estimate, 4) }}
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <span class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"
                                      :class="'{{ $log->is_success }}' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/25' : 'bg-rose-500/10 text-rose-400 border border-rose-500/25'">
                                    {{ $log->is_success ? 'Success' : 'Failed' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-500 font-bold">No API records logged.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
