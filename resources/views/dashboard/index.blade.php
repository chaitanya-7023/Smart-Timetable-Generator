@extends('layouts.app')

@section('title', 'Student Productivity Hub')

@section('content')
<div class="space-y-8">
    
    <!-- 1. Top Header Welcome Banner -->
    <div class="relative rounded-3xl bg-gradient-to-r from-[#0F1117] via-[#1A1D26] to-[#12151E] border border-slate-800/80 p-8 overflow-hidden shadow-lg">
        <!-- Floating grid overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-20"></div>
        <div class="absolute -right-[10%] -top-[20%] w-[35%] h-[70%] bg-[#4F6EF7]/10 filter blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 relative z-10">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl border-2 border-[#4F6EF7] bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-extrabold text-lg shrink-0 shadow-lg shadow-[#4F6EF7]/20">
                    {{ strtoupper(substr($user->name, 0, 1)) }}{{ count(explode(' ', $user->name)) > 1 ? strtoupper(substr(explode(' ', $user->name)[1], 0, 1)) : '' }}
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight">Welcome back, {{ $user->name }}!</h2>
                    <p class="text-xs text-slate-400 mt-1">Ready to crush your academic targets today? Let's check your schedule.</p>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="flex items-center gap-3">
                <a href="{{ route('study.timer') }}" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
                    <span>⏱ Start Timer</span>
                </a>
                
                <form method="POST" action="{{ route('timetable.generate') }}" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-slate-800 border border-slate-700 hover:bg-slate-700 transition">
                        <span>🤖 AI Timetable</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. Attendance Warning alerts (Flashes if < 75%) -->
    @if(!empty($attendanceAlerts))
    <div class="space-y-3">
        @foreach($attendanceAlerts as $alert)
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="text-xl animate-bounce">⚠️</span>
                <div>
                    <span class="block text-xs font-extrabold text-rose-400 uppercase tracking-wider">Attendance Risk Alert</span>
                    <p class="text-xs font-medium text-slate-300 mt-0.5 leading-relaxed">
                        Your attendance in <strong>{{ $alert['subject_name'] }}</strong> has fallen to <strong class="text-rose-400">{{ $alert['percentage'] }}%</strong>. You are at risk of falling below the 75% required baseline!
                    </p>
                </div>
            </div>
            <a href="{{ route('attendance.index') }}" class="text-[10px] font-bold text-rose-400 hover:underline border border-rose-500/25 px-3 py-1.5 rounded-lg bg-rose-500/5 hover:bg-rose-500/10 transition">Log class</a>
        </div>
        @endforeach
    </div>
    @endif

    <!-- 3. Reusable Stats KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Weekly study hours" value="{{ $weeklyStudyHours }} hrs" icon="study" trend="15%" trendType="up" />
        <x-stat-card title="Completed tasks" value="{{ $taskCompletionPercentage }}%" icon="tasks" trend="8%" trendType="up" />
        <x-stat-card title="Daily Study Streak" value="{{ $user->streak_days }} days" icon="streak" trend="1 day" trendType="up" />
        <x-stat-card title="Total Profile XP" value="{{ $user->xp }} XP" icon="xp" trend="45 XP" trendType="up" />
    </div>

    <!-- 4. Top AI Recommendation tip panel -->
    @if(!empty($aiTips))
    <div class="space-y-4">
        @foreach($aiTips as $tip)
            <x-ai-tip :tip="$tip" />
        @endforeach
    </div>
    @endif

    <!-- 5. Main Dashboard Split Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Today's Timeline list (takes 2/3 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-md font-extrabold text-white tracking-tight">Today's Schedule</h3>
                    <span class="block text-[10px] text-slate-500 font-semibold tracking-wider uppercase">Your daily study boundaries</span>
                </div>
                <a href="{{ route('timetable.index') }}" class="text-xs font-bold text-[#4F6EF7] hover:underline">Full calendar</a>
            </div>

            <!-- Timeline Slot Items -->
            <div class="space-y-4">
                @forelse($todaySlots as $slot)
                <div class="p-5 rounded-2xl border transition-all duration-300 relative flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                     :class="darkMode ? 'bg-[#1A1D26] border-slate-800' : 'bg-white border-slate-200'"
                     class="{{ $activeSlot && $activeSlot->id === $slot->id ? 'ring-2 ring-[#4F6EF7]/40 border-[#4F6EF7]/40' : '' }}">
                    
                    <!-- Left Subject Badge & Title -->
                    <div class="flex items-start gap-4">
                        <div class="w-1.5 h-12 rounded-full shrink-0" 
                             style="background-color: {{ $slot->subject ? $slot->subject->color_hex : '#94A3B8' }}"></div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-extrabold text-white">{{ $slot->title }}</span>
                                <x-subject-badge :subject="$slot->subject" />
                            </div>
                            <span class="block text-[10px] text-slate-500 font-semibold mt-1">
                                🕒 {{ $slot->start_time->format('H:i') }} - {{ $slot->end_time->format('H:i') }}
                                ({{ $slot->start_time->diffInMinutes($slot->end_time) }} mins)
                            </span>
                        </div>
                    </div>

                    <!-- Right Checkbox Marker -->
                    <div class="flex items-center gap-3">
                        @if($slot->slot_type === 'study' || $slot->slot_type === 'revision')
                        <div x-data="{ completed: {{ $slot->is_completed ? 'true' : 'false' }}, loading: false }">
                            <button type="button" @click="
                                loading = true;
                                fetch('{{ route('timetable.update', $slot->id) }}', {
                                    method: 'PATCH',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ is_completed: !completed })
                                })
                                .then(r => r.json())
                                .then(data => {
                                    completed = !completed;
                                    loading = false;
                                    // Refresh page or update XP points visually
                                    window.location.reload();
                                })
                            " :disabled="loading"
                              class="text-xs font-bold px-4 py-2 rounded-xl transition border shadow-inner cursor-pointer"
                              :class="completed 
                                  ? 'bg-[#22C55E]/15 text-[#22C55E] border-[#22C55E]/30 hover:bg-[#22C55E]/25' 
                                  : 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-[#4F6EF7]/20 hover:bg-[#4F6EF7]/20'">
                                <span x-show="!loading" x-text="completed ? '✓ Completed' : 'Mark Complete'"></span>
                                <span x-show="loading" class="animate-spin inline-block w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full"></span>
                            </button>
                        </div>
                        @else
                        <span class="text-xs font-extrabold text-slate-500 tracking-wider uppercase bg-slate-900/30 px-3 py-1.5 rounded-lg border border-slate-800/40">Rest Break</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
                    <span class="text-4xl">🗓</span>
                    <h4 class="text-sm font-bold text-white mt-3">Free Calendar Slot today</h4>
                    <p class="text-xs text-slate-500 mt-1">Generate a fresh AI optimized study calendar or add manual study slots!</p>
                    <form method="POST" action="{{ route('timetable.generate') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 px-5 py-2.5 rounded-xl transition">
                            🤖 Generate Fresh AI Calendar
                        </button>
                    </form>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Right Side: Exams & Goals (takes 1/3 col) -->
        <div class="space-y-8">
            
            <!-- Exams Countdown section -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-md font-extrabold text-white tracking-tight">Exam Countdowns</h3>
                    <span class="block text-[10px] text-slate-500 font-semibold tracking-wider uppercase">Days remaining to exams</span>
                </div>

                <div class="space-y-4">
                    @forelse($upcomingExams as $exam)
                    <div class="p-4 rounded-2xl bg-[#1A1D26] border border-slate-800/80 flex items-center justify-between gap-4">
                        <div>
                            <span class="block font-bold text-sm text-white">{{ $exam->name }}</span>
                            <span class="block text-[10px] text-slate-500 font-semibold mt-1">📍 Venue: {{ $exam->venue ?: 'Exam Hall' }}</span>
                            <div class="mt-2 flex items-center gap-1.5">
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Prep Level</span>
                                <div class="w-20 bg-slate-800 rounded-full h-1.5">
                                    <div class="bg-[#10B981] h-1.5 rounded-full" style="width: {{ $exam->preparation_percentage }}%"></div>
                                </div>
                                <span class="text-[9px] font-bold text-slate-400">{{ $exam->preparation_percentage }}%</span>
                            </div>
                        </div>

                        <!-- Days Countdown Pill -->
                        <div class="text-center p-2.5 rounded-xl border border-slate-800"
                             :class="{
                                 'bg-rose-500/10 text-rose-400 border-rose-500/20': '{{ $exam->urgency_color }}' === 'danger',
                                 'bg-amber-500/10 text-amber-400 border-amber-500/20': '{{ $exam->urgency_color }}' === 'warning',
                                 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20': '{{ $exam->urgency_color }}' === 'success',
                             }">
                            <span class="block text-lg font-black leading-tight">{{ $exam->days_remaining }}</span>
                            <span class="block text-[8px] font-black uppercase tracking-wider">Days</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 bg-[#1A1D26]/40 border border-slate-800 rounded-2xl">
                        <span class="text-xs font-bold text-slate-500">No upcoming exams scheduled.</span>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Weekly Goals section -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-md font-extrabold text-white tracking-tight">Active Goals</h3>
                        <span class="block text-[10px] text-slate-500 font-semibold tracking-wider uppercase">Your milestones progress</span>
                    </div>
                    <a href="{{ route('goals.index') }}" class="text-xs font-bold text-[#4F6EF7] hover:underline">Edit goals</a>
                </div>

                <div class="space-y-4">
                    @forelse($activeGoals as $goal)
                    <div class="p-4 rounded-2xl bg-[#1A1D26] border border-slate-800/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="block font-bold text-xs text-white leading-snug">{{ $goal->title }}</span>
                                <span class="block text-[9px] font-bold text-slate-500 mt-1 uppercase tracking-wider">{{ $goal->type }} Target</span>
                            </div>
                            
                            <!-- Success likelihood badge -->
                            @if($goal->ai_predicted_success_rate !== null)
                            <div class="px-2 py-1 bg-[#4F6EF7]/10 border border-[#4F6EF7]/20 rounded-lg text-[9px] font-extrabold text-[#4F6EF7] uppercase cursor-help"
                                 title="AI prediction of success based on your current study speed.">
                                📈 AI: {{ round($goal->ai_predicted_success_rate * 100) }}% Success
                            </div>
                            @endif
                        </div>

                        <!-- Progress Bar -->
                        <div class="space-y-1">
                            <div class="flex justify-between text-[10px] text-slate-400 font-bold">
                                <span>Achieved: {{ $goal->achieved_hours }}h / {{ $goal->target_hours }}h</span>
                                <span>{{ $goal->percentage }}%</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-2">
                                <div class="bg-gradient-to-r from-[#4F6EF7] to-[#10B981] h-2 rounded-full" style="width: {{ $goal->percentage }}%"></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 bg-[#1A1D26]/40 border border-slate-800 rounded-2xl">
                        <span class="text-xs font-bold text-slate-500">No active goals set.</span>
                    </div>
                    @endforelse
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
