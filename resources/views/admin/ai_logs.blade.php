@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Header banner -->
    <div class="relative rounded-3xl bg-gradient-to-r from-[#0F1117] via-[#1A1D26] to-[#12151E] border border-slate-800/80 p-8 overflow-hidden shadow-lg">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-10"></div>
        <div class="absolute -right-[10%] -top-[20%] w-[35%] h-[70%] bg-rose-500/5 filter blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight font-sans font-sans-gradient">AI Token Transactions Audit</h2>
                <p class="text-xs text-slate-400 mt-1">Audit exact prompt inputs, completions, token usage breakdown, and cost parameters.</p>
            </div>
            
            <div class="flex items-center gap-3 relative z-10">
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-slate-850 hover:bg-slate-800 border border-slate-800 rounded-xl text-xs font-bold text-slate-300 transition">
                    📊 System Overview
                </a>
                <a href="{{ route('admin.users') }}" class="px-4 py-2.5 bg-slate-850 hover:bg-slate-800 border border-slate-800 rounded-xl text-xs font-bold text-slate-300 transition">
                    👤 Manage Users
                </a>
            </div>
        </div>
    </div>

    <!-- 2. AI logs table -->
    <div class="glass-panel p-6 rounded-3xl space-y-6">
        <div>
            <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Auditor Transaction Feed</h3>
            <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Real-time system diagnostics</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left text-slate-300">
                <thead>
                    <tr class="border-b border-slate-800 text-[9px] uppercase font-bold text-slate-500 tracking-wider">
                        <th class="py-2.5 px-3">Timestamp</th>
                        <th class="py-2.5 px-3">Initiated By</th>
                        <th class="py-2.5 px-3">Gateway Model</th>
                        <th class="py-2.5 px-3 text-center">Tokens Used</th>
                        <th class="py-2.5 px-3 text-center">Cost Estimate</th>
                        <th class="py-2.5 px-3 text-center">Outcome</th>
                        <th class="py-2.5 px-3 text-right">Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr class="border-b border-slate-850 hover:bg-slate-900/5 transition cursor-pointer" 
                        x-data="{ expanded: false }" 
                        @click="expanded = !expanded">
                        <td class="py-4 px-3 font-semibold text-slate-400">
                            {{ $log->created_at->format('M d, Y H:i:s') }}
                        </td>
                        <td class="py-4 px-3 font-bold text-white">
                            {{ $log->user ? $log->user->name : 'System Scheduler' }}
                        </td>
                        <td class="py-4 px-3 uppercase tracking-wider text-[10px] text-slate-350">
                            <span class="font-bold text-rose-450">{{ $log->provider }}</span>
                            <span class="text-slate-500">({{ $log->model }})</span>
                        </td>
                        <td class="py-4 px-3 text-center font-bold">
                            {{ number_format($log->tokens_used) }}
                        </td>
                        <td class="py-4 px-3 text-center font-bold text-rose-400">
                            ${{ number_format($log->cost_estimate, 4) }}
                        </td>
                        <td class="py-4 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider
                                  {{ $log->is_success ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/25' : 'bg-rose-500/10 text-rose-400 border border-rose-500/25' }}">
                                {{ $log->is_success ? 'Success' : 'Failure' }}
                            </span>
                        </td>
                        <td class="py-4 px-3 text-right text-rose-400 font-bold hover:underline select-none">
                            <span x-text="expanded ? 'Hide Details ▲' : 'Show Details ▼'">Show Details ▼</span>
                        </td>
                    </tr>
                    
                    <!-- Expanded payload details (Alpine controlled) -->
                    <tr x-show="expanded" class="bg-slate-950/60 border-b border-slate-850 transition" style="display: none;">
                        <td colspan="7" class="p-6 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                                
                                <!-- Prompt input -->
                                <div class="space-y-1.5">
                                    <span class="block text-[9px] font-black uppercase text-slate-500 tracking-wider">📤 Raw API prompt / prompt parameters</span>
                                    <div class="bg-slate-900 border border-slate-800/80 rounded-2xl p-4 font-mono text-[11px] text-slate-300 whitespace-pre-wrap max-h-60 overflow-y-auto custom-scrollbar select-all">
                                        {{ $log->prompt }}
                                    </div>
                                </div>

                                <!-- Completed output -->
                                <div class="space-y-1.5">
                                    <span class="block text-[9px] font-black uppercase text-slate-500 tracking-wider">📥 Raw LLM response / output payload</span>
                                    <div class="bg-slate-900 border border-slate-800/80 rounded-2xl p-4 font-mono text-[11px] text-emerald-400 whitespace-pre-wrap max-h-60 overflow-y-auto custom-scrollbar select-all">
                                        {{ $log->response ?? 'No payload returned. API experienced connection failure.' }}
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-500 font-bold">No transactions logged inside Database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Styled pagination links -->
        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection
