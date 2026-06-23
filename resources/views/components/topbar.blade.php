<!-- topbar.blade.php -->
<header class="h-16 border-b border-slate-800/60 bg-[#0F1117]/80 backdrop-blur-md px-6 flex items-center justify-between sticky top-0 z-20">
    <!-- Header Title -->
    <div>
        <h1 class="text-md font-extrabold text-white tracking-tight">
            @yield('title', 'Productivity Panel')
        </h1>
        <span class="block text-[10px] text-slate-500 font-semibold tracking-wider uppercase">AI Timetable Systems</span>
    </div>

    <!-- Right Section Tools -->
    <div class="flex items-center gap-6">
        
        <!-- Gamification: Active streak fire -->
        @if(auth()->user()->streak_days > 0)
        <div class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-xl shadow-sm cursor-help" title="Maintain your daily study streak to multiply XP points!">
            <span class="text-base">🔥</span>
            <span class="text-xs font-extrabold text-amber-400 tracking-wide">{{ auth()->user()->streak_days }} Day Streak</span>
        </div>
        @endif

        <!-- Notification Bell Component -->
        @include('components.notification-bell')

        <!-- Dark/Light Theme toggler -->
        <button type="button" @click="toggleDarkMode" class="w-8 h-8 rounded-lg border border-slate-800 flex items-center justify-center text-sm cursor-pointer hover:bg-slate-800 hover:text-white transition" title="Toggle Visual Theme Mode">
            <span x-text="darkMode ? '☀️' : '🌙'"></span>
        </button>

        <!-- Dropdown profile -->
        <div class="relative" x-data="{ open: false }">
            <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center gap-2 hover:opacity-90 transition focus:outline-none">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-black text-[10px] shrink-0 border border-slate-800">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ count(explode(' ', auth()->user()->name)) > 1 ? strtoupper(substr(explode(' ', auth()->user()->name)[1], 0, 1)) : '' }}
                </div>
                <span class="text-xs font-bold text-slate-300 hidden sm:block">{{ auth()->user()->name }}</span>
                <span class="text-[10px] text-slate-500">▼</span>
            </button>

            <!-- Dropdown contents -->
            <div x-show="open" x-transition.opacity class="absolute right-0 mt-3 w-48 bg-[#1A1D26] border border-slate-800 rounded-2xl shadow-xl p-2 py-3 z-30">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-bold text-slate-400 hover:text-white hover:bg-slate-800/40 rounded-xl transition">Settings & wizard</a>
                <a href="{{ route('onboarding.wizard') }}" class="block px-4 py-2 text-xs font-bold text-[#10B981] hover:bg-slate-800/40 rounded-xl transition">Run Wizard Onboard</a>
                <div class="h-[1px] bg-slate-800 my-2"></div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-bold text-rose-400 hover:bg-rose-500/10 rounded-xl transition">
                        Sign Out Account
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
