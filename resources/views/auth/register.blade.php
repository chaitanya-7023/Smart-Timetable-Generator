<x-guest-layout>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        }
        .dark .glass-card {
            background: rgba(12, 12, 14, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 40px -15px rgba(0,0,0,0.4);
        }
    </style>

    <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Left Column: Visual AI Dashboard Presentation (Col-span 7) -->
        <div class="hidden lg:block lg:col-span-7 space-y-8 pr-6">
            <!-- Speech Coach Badge -->
            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FF7A00]/8 border border-[#FF7A00]/20 rounded-full text-[10px] font-black text-[#FF7A00] uppercase tracking-wider">
                ✨ AI Smart Timetable
            </div>
            
            <div class="space-y-4">
                <h1 class="text-4xl sm:text-5xl font-black tracking-tight leading-[1.15]">
                    Automate your focus.<br>
                    <span class="bg-gradient-to-r from-[#FF7A00] to-[#FF9E43] bg-clip-text text-transparent">Master your time.</span>
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed max-w-lg font-medium">
                    Create a free Smart Timetable Generator account to instantly generate optimized timetables, manage difficulty-based sessions, and log your study habits.
                </p>
            </div>

            <!-- Features list inside mockup window -->
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#0C0C0E] border border-black/[0.06] dark:border-white/[0.06] shadow-2xl relative overflow-hidden text-left p-6 sm:p-8">
                <!-- macOS traffic lights -->
                <div class="flex items-center gap-1.5 absolute top-4 left-4">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>

                <div class="flex flex-col gap-6 pt-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Included on registration</span>
                        <span class="px-3 py-1 bg-black/[0.03] dark:bg-white/[0.03] border border-black/[0.06] dark:border-white/[0.06] rounded-xl text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Free tier</span>
                    </div>

                    <ul class="space-y-3 text-xs font-bold text-slate-605 dark:text-slate-350">
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#FF7A00]">⚡</span>
                            <span>Dynamic AI Timetable Distribution</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#FF7A00]">⚡</span>
                            <span>Interactive Pomodoro Trackers</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#FF7A00]">⚡</span>
                            <span>Live Study Session Logging</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="text-[#FF7A00]">⚡</span>
                            <span>Weekly Habit Optimization Reports</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column: Registration Form Card (Col-span 5) -->
        <div class="w-full lg:col-span-5 max-w-md mx-auto">
            <div class="glass-card rounded-3xl p-8 sm:p-10 shadow-2xl relative overflow-hidden">
                <!-- Glowing accent line -->
                <div class="absolute top-0 left-0 w-full h-[3px] bg-gradient-to-r from-[#FF7A00] to-orange-400"></div>

                <div class="mb-8">
                    <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">Create Account</h2>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-1">Get started with Smart Timetable Generator today</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Full Name
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                                
                            </div>
                            <input id="name" 
                                   type="text" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="name" 
                                   class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                                   >
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-500 font-bold" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Email Address
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                                
                            </div>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="username" 
                                   class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                                   >
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500 font-bold" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Password
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                                
                            </div>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password" 
                                   class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                                   >
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500 font-bold" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Confirm Password
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                                
                            </div>
                            <input id="password_confirmation" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password" 
                                   class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                                   >
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-500 font-bold" />
                    </div>

                    <!-- Submit action -->
                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full py-3.5 px-4 bg-black dark:bg-white text-white dark:text-black font-extrabold text-xs uppercase tracking-widest rounded-xl hover:bg-slate-850 dark:hover:bg-slate-100 transition active:scale-[0.98] shadow-lg hover:shadow-black/5 dark:hover:shadow-white/5 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Register & Start</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </form>

                <!-- Footer prompt -->
                <div class="mt-6 pt-6 border-t border-black/[0.05] dark:border-white/[0.05] text-center">
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="font-extrabold text-[#FF7A00] hover:underline">
                            Sign In &rarr;
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
