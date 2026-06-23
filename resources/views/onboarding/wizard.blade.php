<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Academic Onboarding - {{ config('app.name', 'Smart Timetable Generator AI') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glow-indigo {
            box-shadow: 0 0 30px rgba(79, 110, 247, 0.15);
        }
        .glow-indigo:hover {
            box-shadow: 0 0 40px rgba(79, 110, 247, 0.3);
        }
    </style>
</head>
<body class="h-full bg-[#12151E] text-slate-100 flex flex-col justify-between overflow-x-hidden antialiased">

    <!-- Premium Background Gradient Effects -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-[#4F6EF7]/10 filter blur-[120px]"></div>
        <div class="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] rounded-full bg-[#10B981]/5 filter blur-[120px]"></div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between border-b border-slate-800/60 bg-transparent">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center shadow-lg shadow-[#4F6EF7]/20">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <span class="font-extrabold text-lg bg-gradient-to-r from-white via-slate-100 to-slate-300 bg-clip-text text-transparent">Smart Timetable Generator AI</span>
                <span class="block text-xs font-semibold text-[#4F6EF7] tracking-wider uppercase">Productivity Engine</span>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm font-medium text-slate-400">Onboarding Student Profile</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition px-3 py-1.5 rounded-lg border border-rose-500/20 hover:bg-rose-500/10">
                    Sign Out
                </button>
            </form>
        </div>
    </header>

    <!-- Main Wizard Card -->
    <main class="relative z-10 flex-grow flex items-center justify-center px-4 py-8" x-data="onboardingWizard()">
        <div class="w-full max-w-4xl bg-[#1A1D26]/90 border border-slate-800/80 rounded-3xl glow-indigo p-8 sm:p-12 backdrop-blur-xl relative overflow-hidden transition-all duration-500">
            
            <!-- Floating Top Grid Lines -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-20"></div>

            <!-- Steps Indicator -->
            <div class="relative z-10 mb-10">
                <div class="flex items-center justify-between">
                    <template x-for="stepNum in 5">
                        <div class="flex items-center flex-grow last:flex-grow-0">
                            <!-- Indicator Circle -->
                            <div class="flex flex-col items-center relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-md"
                                     :class="currentStep === stepNum 
                                                ? 'bg-[#4F6EF7] text-white ring-4 ring-[#4F6EF7]/20 scale-110' 
                                                : (currentStep > stepNum 
                                                    ? 'bg-[#10B981] text-white shadow-[#10B981]/15' 
                                                    : 'bg-slate-800 text-slate-400 border border-slate-700/60')">
                                    <template x-if="currentStep > stepNum">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <template x-if="currentStep <= stepNum">
                                        <span x-text="stepNum"></span>
                                    </template>
                                </div>
                                <span class="absolute top-12 text-[10px] font-bold tracking-wider uppercase text-slate-400 text-center whitespace-nowrap hidden sm:block"
                                      :class="currentStep === stepNum ? 'text-[#4F6EF7]' : (currentStep > stepNum ? 'text-[#10B981]' : 'text-slate-500')"
                                      x-text="getStepLabel(stepNum)"></span>
                            </div>
                            <!-- Connector Line -->
                            <div class="h-[2px] flex-grow mx-4 transition-all duration-500 rounded"
                                 x-show="stepNum < 5"
                                 :class="currentStep > stepNum ? 'bg-[#10B981]' : 'bg-slate-800'"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Wizard Forms -->
            <form id="wizardForm" method="POST" action="{{ route('onboarding.submit') }}" class="relative z-10" @submit.prevent="submitForm">
                @csrf

                <!-- STEP 1: SUBJECTS SETUP -->
                <div x-show="currentStep === 1" x-transition.opacity.duration.300ms>
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                            <span>📚 Step 1: Tell us your Subjects</span>
                        </h2>
                        <p class="text-slate-400 text-sm mt-1">Add the courses, subjects, or modules you are enrolled in. Higher difficulty helps the AI allot more active revision hours.</p>
                    </div>

                    <!-- Subjects List -->
                    <div class="space-y-4 max-h-[320px] overflow-y-auto pr-2 custom-scrollbar">
                        <template x-for="(subject, index) in subjects" :key="index">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-slate-900/60 border border-slate-800 rounded-2xl p-4 transition hover:border-slate-700/60 relative">
                                <!-- Subject Index / Delete -->
                                <button type="button" @click="removeSubject(index)" class="absolute top-3 right-3 sm:relative sm:top-auto sm:right-auto text-slate-500 hover:text-rose-400 p-1.5 hover:bg-rose-500/10 rounded-lg transition" title="Delete subject">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>

                                <!-- Subject Name -->
                                <div class="flex-grow w-full">
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Subject Name</label>
                                    <input type="text" x-model="subject.name" placeholder="e.g. Advanced Calculus" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-100 placeholder-slate-600 transition" required>
                                </div>

                                <!-- Difficulty Selector -->
                                <div class="w-full sm:w-[160px]">
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Difficulty (1-5)</label>
                                    <div class="flex items-center gap-1.5">
                                        <template x-for="star in 5">
                                            <button type="button" @click="subject.difficulty = star" class="text-xl transition focus:outline-none" :class="star <= subject.difficulty ? 'text-amber-400 scale-105' : 'text-slate-700 hover:text-slate-500'">★</button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Target Weekly Hours -->
                                <div class="w-full sm:w-[120px]">
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Target Hours</label>
                                    <input type="number" x-model.number="subject.target_hours" min="1" max="40" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-100 transition text-center" required>
                                </div>

                                <!-- Color hex -->
                                <div class="w-[50px]">
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Color</label>
                                    <div class="relative w-8 h-8 rounded-lg overflow-hidden border border-slate-800 flex items-center justify-center">
                                        <input type="color" x-model="subject.color_hex" class="absolute w-12 h-12 -cursor-pointer opacity-100 scale-150">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Add Subject Button -->
                    <button type="button" @click="addSubject()" class="mt-4 flex items-center gap-2 text-sm font-semibold text-[#10B981] hover:text-[#10B981]/90 hover:bg-[#10B981]/10 px-4 py-2.5 rounded-xl border border-dashed border-[#10B981]/30 hover:border-[#10B981]/60 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Add Another Subject</span>
                    </button>
                </div>

                <!-- STEP 2: STUDY PREFERENCES -->
                <div x-show="currentStep === 2" x-transition.opacity.duration.300ms>
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                            <span>⚡ Step 2: Study Mode & Energy</span>
                        </h2>
                        <p class="text-slate-400 text-sm mt-1">Configure your daily learning targets. Let us know when you feel your mental concentration peaking.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Daily Targets -->
                        <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6">
                            <label class="block text-sm font-bold text-slate-300 mb-3 flex justify-between">
                                <span>Target Daily Study Hours</span>
                                <span class="text-[#4F6EF7] font-extrabold" x-text="dailyStudyHours + ' hours'"></span>
                            </label>
                            <input type="range" min="1" max="12" x-model.number="dailyStudyHours" class="w-full h-2 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-[#4F6EF7] focus:outline-none mb-4">
                            <p class="text-xs text-slate-500 leading-relaxed">The AI uses this as a flexible target. It will attempt to distribute revision blocks symmetrically across your week.</p>
                        </div>

                        <!-- Peak Hours Config -->
                        <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 flex flex-col justify-between">
                            <div>
                                <label class="block text-sm font-bold text-slate-300 mb-2">Prime Focus Energy</label>
                                <p class="text-xs text-slate-500 leading-relaxed mb-4">Choose your preferred learning environment time window. The AI automatically schedules high difficulty courses inside this window.</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" @click="preferredStart='08:00:00'; preferredEnd='14:00:00'; energyTag='morning'" class="py-3 px-4 rounded-xl border flex flex-col items-center justify-center gap-1.5 transition text-center"
                                        :class="energyTag === 'morning' ? 'border-[#4F6EF7] bg-[#4F6EF7]/10 text-white font-semibold' : 'border-slate-800 bg-[#161922]/50 text-slate-400 hover:border-slate-700'">
                                    <span class="text-xl">🌅</span>
                                    <span class="text-xs uppercase tracking-wider font-bold">Early Bird</span>
                                    <span class="text-[10px] text-slate-500">8:00 AM - 2:00 PM</span>
                                </button>
                                <button type="button" @click="preferredStart='14:00:00'; preferredEnd='22:00:00'; energyTag='evening'" class="py-3 px-4 rounded-xl border flex flex-col items-center justify-center gap-1.5 transition text-center"
                                        :class="energyTag === 'evening' ? 'border-[#4F6EF7] bg-[#4F6EF7]/10 text-white font-semibold' : 'border-slate-800 bg-[#161922]/50 text-slate-400 hover:border-slate-700'">
                                    <span class="text-xl">🌙</span>
                                    <span class="text-xs uppercase tracking-wider font-bold">Night Owl</span>
                                    <span class="text-[10px] text-slate-500">2:00 PM - 10:00 PM</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: DAILY ROUTINE -->
                <div x-show="currentStep === 3" x-transition.opacity.duration.300ms>
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                            <span>⏱ Step 3: Daily Routine Boundaries</span>
                        </h2>
                        <p class="text-slate-400 text-sm mt-1">Specify your daily available start and end times so the scheduler leaves room for your commute, meals, and standard sleep buffers.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Daily Start Time -->
                        <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Study Routine Start</label>
                            <div class="relative">
                                <input type="time" x-model="preferredStart" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-3 text-sm text-slate-100 transition uppercase tracking-widest font-semibold" required>
                            </div>
                            <span class="block text-[10px] text-slate-500 mt-2">When do you wish to sit down for your first study session of the day?</span>
                        </div>

                        <!-- Daily End Time -->
                        <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Study Routine End</label>
                            <div class="relative">
                                <input type="time" x-model="preferredEnd" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-3 text-sm text-slate-100 transition uppercase tracking-widest font-semibold" required>
                            </div>
                            <span class="block text-[10px] text-slate-500 mt-2">When should all academic sessions end so you can safely wind down for sleep?</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: EXAM DATES -->
                <div x-show="currentStep === 4" x-transition.opacity.duration.300ms>
                    <div class="mb-6">
                        <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                            <span>📅 Step 4: Map Key Exam Schedules</span>
                        </h2>
                        <p class="text-slate-400 text-sm mt-1">If any of your subjects have specific midterm or final exam dates, specify them below. The AI will prioritize revision blocks as dates draw near.</p>
                    </div>

                    <!-- Exam Mapping Fields -->
                    <div class="space-y-4 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                        <template x-for="(subject, idx) in subjects" :key="idx">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-slate-900/40 border border-slate-800/60 rounded-2xl p-4 transition hover:bg-slate-900/60">
                                <div class="flex items-center gap-3">
                                    <div class="w-4 h-4 rounded-full border border-slate-700 shadow-inner" :style="'background-color: ' + subject.color_hex"></div>
                                    <div>
                                        <span class="block font-bold text-sm text-white" x-text="subject.name"></span>
                                        <span class="block text-xs text-slate-500" x-text="'Difficulty: ' + subject.difficulty + '/5 • Target: ' + subject.target_hours + 'h/week'"></span>
                                    </div>
                                </div>
                                <div class="w-full sm:w-[220px]">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Exam Date (Optional)</label>
                                    <input type="date" x-model="subject.exam_date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-200 transition" min="{{ Carbon\Carbon::now()->toDateString() }}">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- STEP 5: AI COMPILATION & SUBMIT -->
                <div x-show="currentStep === 5" class="text-center py-8" x-transition.opacity.duration.300ms>
                    <!-- Synthesis Ring -->
                    <div class="relative w-28 h-28 mx-auto mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-4 border-slate-800"></div>
                        <div class="absolute inset-0 rounded-full border-4 border-[#4F6EF7] border-t-transparent animate-spin"></div>
                        <span class="text-2xl">🤖</span>
                    </div>

                    <h2 class="text-2xl font-black text-white tracking-tight">AI Engine Ready</h2>
                    <p class="text-slate-400 text-sm max-w-md mx-auto mt-2">We have gathered your daily targets, available hours, and course difficulties. Click the button below to dispatch the scheduler and synthesize your personalized timetable.</p>

                    <!-- Simulating Progress Steps -->
                    <div class="max-w-xs mx-auto mt-6 bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 text-left space-y-2 text-xs">
                        <div class="flex items-center gap-2 text-slate-400" :class="submitting && 'text-[#10B981] font-semibold'">
                            <span class="text-lg" x-text="submitting ? '✓' : '•'"></span>
                            <span x-text="submitting ? 'Synthesizing difficulty weighting matrix...' : 'Ready to compile subjects...'"></span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-500" :class="submitting && 'text-[#4F6EF7] font-semibold animate-pulse'">
                            <span class="text-lg" x-text="submitting ? '⚡' : '•'"></span>
                            <span x-text="submitting ? 'Optimizing study and rest durations...' : 'Ready to detect schedules...'"></span>
                        </div>
                    </div>
                </div>

                <!-- Footer Navigation Buttons -->
                <div class="flex items-center justify-between border-t border-slate-800/60 mt-8 pt-6 relative z-20">
                    <button type="button" @click="prevStep" x-show="currentStep > 1 && currentStep < 5" class="flex items-center gap-1.5 text-sm font-bold text-slate-400 hover:text-white transition px-5 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 bg-slate-900/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Back</span>
                    </button>
                    <!-- Empty div for alignment if back button is hidden -->
                    <div x-show="currentStep === 1"></div>

                    <!-- Next / Submit Button -->
                    <button type="button" @click="nextStep" x-show="currentStep < 5" class="flex items-center gap-1.5 text-sm font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 px-6 py-3 rounded-xl shadow-lg shadow-[#4F6EF7]/20 transition transform active:scale-95">
                        <span>Continue</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- AI Submission Trigger -->
                    <button type="submit" x-show="currentStep === 5" :disabled="submitting" class="w-full flex items-center justify-center gap-2 text-sm font-extrabold text-white bg-gradient-to-r from-[#4F6EF7] to-[#10B981] hover:brightness-110 px-8 py-4 rounded-xl shadow-lg shadow-[#4F6EF7]/20 transition disabled:opacity-50">
                        <span x-text="submitting ? 'Generating Schedule...' : 'Compile Smart Timetable'"></span>
                        <svg x-show="!submitting" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <svg x-show="submitting" class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer Copyright -->
    <footer class="relative z-10 w-full max-w-7xl mx-auto px-6 py-6 text-center text-xs text-slate-500 border-t border-slate-800/40">
        &copy; 2026 Smart Timetable Generator AI Systems. Engineered for maximum academic productivity.
    </footer>

    <!-- Alpine.js Application Scripts -->
    <script>
        function onboardingWizard() {
            return {
                currentStep: 1,
                submitting: false,
                energyTag: 'morning',
                
                // Form Fields (synced from Blade and user inputs)
                dailyStudyHours: 4,
                preferredStart: '08:00:00',
                preferredEnd: '20:00:00',
                
                // Initial Default Subject Structure
                subjects: [
                    { name: 'Calculus I', difficulty: 4, target_hours: 10, color_hex: '#4f6ef7', exam_date: '' },
                    { name: 'Software Development', difficulty: 3, target_hours: 8, color_hex: '#10b981', exam_date: '' }
                ],
                
                getStepLabel(step) {
                    const labels = {
                        1: 'Subjects',
                        2: 'Study Mode',
                        3: 'Routine',
                        4: 'Exams',
                        5: 'Compile'
                    };
                    return labels[step];
                },
                
                addSubject() {
                    const randomColors = ['#4f6ef7', '#10b981', '#ef4444', '#f59e0b', '#8b5cf6', '#ec4899'];
                    const chosenColor = randomColors[Math.floor(Math.random() * randomColors.length)];
                    this.subjects.push({
                        name: '',
                        difficulty: 3,
                        target_hours: 6,
                        color_hex: chosenColor,
                        exam_date: ''
                    });
                },
                
                removeSubject(index) {
                    if (this.subjects.length > 1) {
                        this.subjects.splice(index, 1);
                    } else {
                        alert('You must configure at least one active subject!');
                    }
                },
                
                nextStep() {
                    // Validations before moving to next step
                    if (this.currentStep === 1) {
                        for (let sub of this.subjects) {
                            if (!sub.name.trim()) {
                                alert('Please provide names for all added subjects.');
                                return;
                            }
                        }
                    }
                    if (this.currentStep < 5) {
                        this.currentStep++;
                    }
                },
                
                prevStep() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                    }
                },
                
                submitForm() {
                    this.submitting = true;
                    
                    // Construct final payload
                    const payload = {
                        preferred_study_start: this.preferredStart,
                        preferred_study_end: this.preferredEnd,
                        daily_study_hours: this.dailyStudyHours,
                        subjects: this.subjects
                    };
                    
                    // Post payload via standard fetch AJAX or standard submit
                    // We can submit by creating dynamic hidden fields in the form and calling native submit()
                    const form = document.getElementById('wizardForm');
                    
                    // Create hidden field for subjects JSON
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'onboarding_data';
                    input.value = JSON.stringify(payload);
                    form.appendChild(input);
                    
                    // Native submit after short artificial delay for compiling animation
                    setTimeout(() => {
                        form.submit();
                    }, 2000);
                }
            }
        }
    </script>
</body>
</html>
