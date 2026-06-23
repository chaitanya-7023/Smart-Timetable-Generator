@extends('layouts.app')

@section('title', 'Study History & Logs')

@section('content')
<div class="space-y-8" x-data="{ openLogModal: false }">

    <!-- 1. Header controls -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Academic study History</h2>
            <p class="text-xs text-slate-400 mt-1">Review all your logged hours, Pomodoro work clocks, and retroactive session sheets.</p>
        </div>

        <button type="button" @click="openLogModal = true" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
            <span>➕ Log Retroactive Session</span>
        </button>
    </div>

    <!-- 2. Sessions table -->
    <div class="glass-panel p-6 rounded-3xl space-y-4">
        <table class="w-full text-xs text-left text-slate-300">
            <thead>
                <tr class="border-b border-slate-800 text-[10px] uppercase font-bold text-slate-500 tracking-wider">
                    <th class="py-3 px-4">Date Completed</th>
                    <th class="py-3 px-4">Linked Subject</th>
                    <th class="py-3 px-4 text-center">Duration</th>
                    <th class="py-3 px-4 text-center">Session Type</th>
                    <th class="py-3 px-4 text-center">Focus Rating</th>
                    <th class="py-3 px-4 text-right">Activity logs</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $sess)
                <tr class="border-b border-slate-850 hover:bg-slate-900/20 transition">
                    <td class="py-4 px-4 font-semibold text-slate-400">
                        {{ $sess->started_at->toDayDateTimeString() }}
                    </td>
                    <td class="py-4 px-4">
                        <x-subject-badge :subject="$sess->subject" />
                    </td>
                    <td class="py-4 px-4 text-center font-bold text-white">
                        {{ $sess->duration_minutes }} minutes
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider"
                              :class="{'bg-[#4F6EF7]/10 text-[#4F6EF7] border border-[#4F6EF7]/20': '{{ $sess->session_type }}' === 'pomodoro', 'bg-slate-800 text-slate-400': '{{ $sess->session_type }}' === 'free'}">
                            {{ $sess->session_type }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <div class="flex items-center justify-center gap-0.5 text-[#F59E0B]">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-xs {{ $i <= $sess->productivity_score ? 'text-amber-400' : 'text-slate-700' }}">★</span>
                            @endfor
                        </div>
                    </td>
                    <td class="py-4 px-4 text-right">
                        @if($sess->session_type === 'pomodoro' && $sess->pomodoroSession)
                            <span class="text-[9px] text-slate-500 font-bold uppercase tracking-wider" x-text="`Cycles: {{ $sess->pomodoroSession->completed_cycles }}`"></span>
                        @else
                            <span class="text-[9px] text-slate-600 font-bold uppercase tracking-wider">Free Study</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-slate-500 font-bold">No historical study sessions logged yet. Launch the Pomodoro Clock!</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- pagination links -->
        <div class="pt-4">
            {{ $sessions->links() }}
        </div>
    </div>

    <!-- 3. RETROACTIVE LOG MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openLogModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openLogModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Log Retroactive Study Block</h3>
                <button type="button" @click="openLogModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form method="POST" action="{{ route('study.sessions.store') }}" class="space-y-4">
                @csrf

                <!-- Subject -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Select Course</label>
                    <select name="subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300" required>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Date Studied</label>
                    <input type="date" name="date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required max="{{ Carbon\Carbon::today()->toDateString() }}">
                </div>

                <!-- Duration minutes -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Duration minutes</label>
                    <input type="number" name="duration_minutes" min="5" max="480" placeholder="e.g. 90" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200 text-center" required>
                </div>

                <!-- Focus rating -->
                <div x-data="{ rating: 4 }">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Focus Concentration rating</label>
                    <div class="flex items-center gap-1.5">
                        <template x-for="star in 5">
                            <button type="button" @click="rating = star" class="text-3xl focus:outline-none transition transform active:scale-95"
                                    :class="star <= rating ? 'text-amber-400 scale-105' : 'text-slate-700 hover:text-slate-500'">★</button>
                        </template>
                    </div>
                    <input type="hidden" name="productivity_score" :value="rating">
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    ✓ Log Session & Claim +10 XP
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
