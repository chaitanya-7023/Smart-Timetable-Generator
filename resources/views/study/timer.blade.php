@extends('layouts.app')

@section('title', 'Focus & Pomodoro Timer')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="pomodoroTimer()" x-init="initTimer()">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
        
        <!-- Left: Configuration panel (1/3 col) -->
        <div class="glass-panel p-6 rounded-3xl space-y-6" x-show="!running">
            <div>
                <h3 class="text-sm font-extrabold text-white tracking-tight">Timer Setup</h3>
                <span class="block text-[10px] text-slate-500 font-semibold tracking-wider uppercase">Configure session limits</span>
            </div>

            <!-- Subject Link -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Select Course</label>
                <select x-model="form.subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300">
                    <option value="">General Study</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Work Interval -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-355 flex justify-between">
                    <span>Focus Period</span>
                    <span class="text-[#4F6EF7]" x-text="form.work_minutes + ' min'"></span>
                </label>
                <input type="range" min="5" max="60" step="5" x-model.number="form.work_minutes" class="w-full h-1.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-[#4F6EF7] focus:outline-none">
            </div>

            <!-- Break Interval -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-355 flex justify-between">
                    <span>Break Period</span>
                    <span class="text-[#10B981]" x-text="form.break_minutes + ' min'"></span>
                </label>
                <input type="range" min="1" max="20" step="1" x-model.number="form.break_minutes" class="w-full h-1.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-[#10B981] focus:outline-none">
            </div>

            <button type="button" @click="startSession()" class="w-full py-3.5 bg-gradient-to-r from-[#4F6EF7] to-[#10B981] hover:brightness-110 text-xs font-extrabold text-white rounded-xl shadow-lg transition uppercase tracking-wider">
                🚀 Launch Session
            </button>
        </div>

        <!-- Left: Status panel during session (Active Course Details) -->
        <div class="glass-panel p-6 rounded-3xl space-y-4 text-center" x-show="running">
            <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest">Active session</span>
            <div class="p-4 bg-slate-900/60 border border-slate-800/80 rounded-2xl">
                <span class="text-xl">📚</span>
                <h4 class="text-sm font-extrabold text-white mt-2" x-text="activeSubjectName()"></h4>
                <p class="text-[10px] text-slate-500 font-semibold tracking-wider uppercase mt-1">XP multiplier active</p>
            </div>
            
            <div class="flex items-center justify-between text-xs font-bold px-2 py-1.5 border border-slate-800/80 rounded-xl bg-slate-900/20">
                <span class="text-slate-400">Cycles Completed:</span>
                <span class="text-[#10B981]" x-text="completedCycles"></span>
            </div>

            <button type="button" @click="stopSession()" class="w-full py-3 bg-rose-500/10 border border-rose-500/20 hover:bg-rose-500/25 text-xs font-bold text-rose-400 rounded-xl transition">
                ⏹ Terminate Session
            </button>
        </div>

        <!-- Center & Right: Circular SVG ring countdown (takes 2/3 cols) -->
        <div class="md:col-span-2 glass-panel p-8 rounded-3xl flex flex-col items-center justify-center min-h-[400px]">
            
            <!-- Circular svg ring container -->
            <div class="relative w-64 h-64 flex items-center justify-center mb-6">
                <!-- SVG base rings -->
                <svg class="absolute inset-0 w-64 h-64">
                    <!-- background ring -->
                    <circle class="text-slate-800/60" stroke-width="8" stroke="currentColor" fill="transparent" r="110" cx="128" cy="128" />
                    <!-- progress ring -->
                    <circle class="circle-progress-ring transition-all duration-300"
                            :class="timerMode === 'work' ? 'text-[#4F6EF7] drop-shadow-[0_0_8px_rgba(79,110,247,0.4)]' : 'text-[#10B981] drop-shadow-[0_0_8px_rgba(16,185,129,0.4)]'"
                            stroke-width="8"
                            :stroke-dasharray="strokeDasharray"
                            :stroke-dashoffset="strokeDashoffset"
                            stroke-linecap="round"
                            stroke="currentColor"
                            fill="transparent"
                            r="110"
                            cx="128"
                            cy="128" />
                </svg>

                <!-- Clock numerical text inside circle -->
                <div class="text-center relative z-10 space-y-1">
                    <span class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-500" 
                          :class="timerMode === 'work' ? 'text-[#4F6EF7]' : 'text-[#10B981]'"
                          x-text="timerMode === 'work' ? '🧠 FOCUS MODE' : '🌴 REST MODE'"></span>
                    <span class="block text-4xl font-black text-white tracking-tight" x-text="formatTime()"></span>
                    <span class="block text-[9px] font-bold text-slate-400 uppercase tracking-widest" x-text="timerState"></span>
                </div>
            </div>

            <!-- Ticker control buttons -->
            <div class="flex items-center gap-4" x-show="running">
                <button type="button" @click="togglePlay()" class="px-6 py-2.5 rounded-xl text-xs font-extrabold text-white transition cursor-pointer"
                        :class="timerState === 'Ticking' ? 'bg-amber-500/10 border border-amber-500/20 text-amber-400 hover:bg-amber-500/25' : 'bg-[#10B981]/10 border border-[#10B981]/20 text-[#10B981] hover:bg-[#10B981]/25'">
                    <span x-text="timerState === 'Ticking' ? '⏸ Pause' : '▶ Play'"></span>
                </button>
                <button type="button" @click="skipCycle()" x-show="timerMode === 'break'" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-400 border border-slate-800 hover:bg-slate-800 hover:text-white transition">
                    ⏩ Skip Break
                </button>
            </div>
            
            <div x-show="!running" class="text-xs font-bold text-slate-500 text-center uppercase tracking-widest">
                Configure settings and launch above to ignite your brain cells!
            </div>
        </div>
    </div>

    <!-- 5. RATING FOCUS MODAL (Shows when stopping session) -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openRatingModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl text-center relative">
            <span class="text-4xl">🏆</span>
            <h3 class="text-sm font-extrabold text-white mt-3">Study Block Complete!</h3>
            <p class="text-xs text-slate-400 mt-1" x-text="`You revised for ${loggedMinutes} minutes. Rate your mental concentration:`"></p>

            <!-- 5 star focus rating -->
            <div class="flex items-center justify-center gap-2 my-6">
                <template x-for="star in 5">
                    <button type="button" @click="rating = star" class="text-3xl focus:outline-none transition transform active:scale-95"
                            :class="star <= rating ? 'text-amber-400 scale-105' : 'text-slate-700 hover:text-slate-500'">★</button>
                </template>
            </div>

            <!-- Submit Rating -->
            <button type="button" @click="submitRating()" class="w-full py-3 bg-[#10B981] hover:brightness-110 text-xs font-extrabold text-white rounded-xl shadow-lg transition">
                ✓ Log Session & Claim +10 XP
            </button>
        </div>
    </div>

</div>

<script>
    function pomodoroTimer() {
        return {
            // States
            running: false,
            openRatingModal: false,
            timerState: 'Ready', // Ready, Ticking, Paused
            timerMode: 'work', // work, break
            
            // Stats
            completedCycles: 0,
            loggedMinutes: 0,
            studySessionId: null,
            
            // Timer details
            totalSeconds: 1500, // 25 mins
            secondsLeft: 1500,
            interval: null,
            rating: 4,

            // SVG Configurations
            radius: 110,
            strokeDasharray: 2 * Math.PI * 110, // 691.15
            strokeDashoffset: 0,

            // Form parameters
            form: {
                subject_id: '',
                work_minutes: 25,
                break_minutes: 5
            },

            initTimer() {
                // Request push notifications permissions
                if ('Notification' in window) {
                    Notification.requestPermission();
                }
                this.updateRingOffset();
            },

            activeSubjectName() {
                if (!this.form.subject_id) return 'General Revision';
                const select = document.querySelector('select');
                const opt = select.querySelector(`option[value="${this.form.subject_id}"]`);
                return opt ? opt.text : 'General Revision';
            },

            formatTime() {
                const mins = Math.floor(this.secondsLeft / 60);
                const secs = this.secondsLeft % 60;
                return `${mins < 10 ? '0' : ''}${mins}:${secs < 10 ? '0' : ''}${secs}`;
            },

            updateRingOffset() {
                const elapsedRatio = (this.totalSeconds - this.secondsLeft) / this.totalSeconds;
                this.strokeDashoffset = this.strokeDasharray * elapsedRatio;
            },

            startSession() {
                // 1. Post to API to start Study Session
                fetch('{{ route("study.sessions.start") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        subject_id: this.form.subject_id || '{{ $subjects->first() ? $subjects->first()->id : "" }}',
                        session_type: 'pomodoro'
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    this.studySessionId = data.session_id;
                    this.running = true;
                    this.completedCycles = 0;
                    this.timerMode = 'work';
                    this.secondsLeft = this.form.work_minutes * 60;
                    this.totalSeconds = this.form.work_minutes * 60;
                    this.playTimer();
                });
            },

            playTimer() {
                this.timerState = 'Ticking';
                if (this.interval) clearInterval(this.interval);
                
                this.interval = setInterval(() => {
                    if (this.secondsLeft > 0) {
                        this.secondsLeft--;
                        this.updateRingOffset();
                    } else {
                        this.triggerIntervalTransition();
                    }
                }, 1000);
            },

            togglePlay() {
                if (this.timerState === 'Ticking') {
                    this.timerState = 'Paused';
                    clearInterval(this.interval);
                } else {
                    this.playTimer();
                }
            },

            triggerIntervalTransition() {
                clearInterval(this.interval);
                
                if (this.timerMode === 'work') {
                    // Work ended -> transition to Break
                    this.timerMode = 'break';
                    this.secondsLeft = this.form.break_minutes * 60;
                    this.totalSeconds = this.form.break_minutes * 60;
                    
                    // Call API to complete work cycle
                    fetch('{{ route("study.timer.cycle") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ study_session_id: this.studySessionId })
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.completedCycles = data.completed_cycles;
                    });

                    this.fireNotification("Focus Mode Completed!", "Excellent job. Take a 5-minute hydration break.");
                    this.playTimer();
                } else {
                    // Break ended -> transition to Work
                    this.timerMode = 'work';
                    this.secondsLeft = this.form.work_minutes * 60;
                    this.totalSeconds = this.form.work_minutes * 60;
                    this.fireNotification("Break Period Finished!", "Focus mode ignites now. Dive in!");
                    this.playTimer();
                }
            },

            skipCycle() {
                if (this.timerMode === 'break') {
                    this.timerMode = 'work';
                    this.secondsLeft = this.form.work_minutes * 60;
                    this.totalSeconds = this.form.work_minutes * 60;
                    this.playTimer();
                }
            },

            stopSession() {
                clearInterval(this.interval);
                this.running = false;
                this.timerState = 'Ready';
                this.secondsLeft = 1500;
                this.updateRingOffset();
                
                // Formulate rating popup details
                // Calculate elapsed minutes
                const elapsedMinutes = Math.floor((this.completedCycles * this.form.work_minutes) + ((this.totalSeconds - this.secondsLeft) / 60));
                this.loggedMinutes = Math.max(elapsedMinutes, 1);
                
                this.openRatingModal = true;
            },

            submitRating() {
                fetch('{{ route("study.sessions.stop") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ productivity_score: this.rating })
                })
                .then(r => r.json())
                .then(data => {
                    this.openRatingModal = false;
                    window.location.href = '{{ route("dashboard") }}';
                });
            },

            fireNotification(title, message) {
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(title, { body: message });
                }
            }
        }
    }
</script>
@endsection
