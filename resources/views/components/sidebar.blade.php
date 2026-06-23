<aside class="w-60 bg-[#0F1117] text-slate-300 flex flex-col justify-between border-r border-slate-800/80 min-h-screen shrink-0 relative z-25"
       x-data="{ collapsed: false }" :class="collapsed ? 'w-20' : 'w-60'" class="transition-all duration-300">
    
    <!-- Top Branding Logo -->
    <div class="p-6 flex items-center justify-between border-b border-slate-800/60">
        <div class="flex items-center gap-3" x-show="!collapsed">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#4F6EF7] to-[#22C55E] flex items-center justify-center shadow-lg shadow-[#4F6EF7]/20">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <span class="font-extrabold text-sm text-white tracking-wide uppercase">Smart Timetable Generator</span>
                <span class="block text-[9px] font-bold text-[#4F6EF7] uppercase tracking-widest">SmartTimetable</span>
            </div>
        </div>
        
        <!-- Logo when collapsed -->
        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#4F6EF7] to-[#22C55E] flex items-center justify-center mx-auto" x-show="collapsed">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
    </div>

    <!-- Navigation Scrollable list -->
    <nav class="flex-grow p-4 space-y-6 overflow-y-auto custom-scrollbar">
        
        <!-- Main Group: ACADEMICS -->
        <div>
            <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest px-3 mb-2" x-show="!collapsed">Academics</span>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span x-show="!collapsed">Dashboard</span>
                </a>
                <a href="{{ route('timetable.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('timetable.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span x-show="!collapsed">Study Timetable</span>
                </a>
                <a href="{{ route('subjects.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('subjects.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222m4 2.222v7.5"/></svg>
                    <span x-show="!collapsed">Subjects</span>
                </a>
                <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('tasks.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span x-show="!collapsed">Task Kanban</span>
                </a>
                <a href="{{ route('exams.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('exams.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span x-show="!collapsed">Exams</span>
                </a>
            </div>
        </div>

        <!-- Main Group: PERFORMANCE -->
        <div>
            <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest px-3 mb-2" x-show="!collapsed">Habit Builder</span>
            <div class="space-y-1">
                <a href="{{ route('study.timer') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('study.timer') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-show="!collapsed">Pomodoro Clock</span>
                </a>
                <a href="{{ route('study.sessions.history') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('study.sessions.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span x-show="!collapsed">Study Session Logs</span>
                </a>
                <a href="{{ route('goals.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('goals.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    <span x-show="!collapsed">Milestones</span>
                </a>

            </div>
        </div>

        <!-- Main Group: NETWORK -->
        <div>
            <span class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-widest px-3 mb-2" x-show="!collapsed">AI & Social</span>
            <div class="space-y-1">
                <a href="{{ route('chatbot.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('chatbot.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span x-show="!collapsed">AI Study Partner</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('attendance.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span x-show="!collapsed">Class Attendance</span>
                </a>
                <a href="{{ route('groups.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('groups.*') ? 'bg-[#4F6EF7]/10 text-[#4F6EF7] border-l-4 border-[#4F6EF7]' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span x-show="!collapsed">Study Circles</span>
                </a>
            </div>
        </div>

        <!-- Conditional Group: ADMIN (Only for Admin accounts) -->
        @if(auth()->user()->isAdmin())
        <div>
            <span class="block text-[10px] font-extrabold text-[#EF4444] uppercase tracking-widest px-3 mb-2" x-show="!collapsed">Security Admin</span>
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-rose-500/10 text-rose-500 border-l-4 border-rose-500' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span x-show="!collapsed">System Overview</span>
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('admin.users') ? 'bg-rose-500/10 text-rose-500 border-l-4 border-rose-500' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="!collapsed">Manage Users</span>
                </a>
                <a href="{{ route('admin.ai-logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-slate-800/40 hover:text-white {{ request()->routeIs('admin.ai-logs') ? 'bg-rose-500/10 text-rose-500 border-l-4 border-rose-500' : '' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    <span x-show="!collapsed">AI token Audit</span>
                </a>
            </div>
        </div>
        @endif
    </nav>

    <!-- Collapsible Switch Button & Profile summary at bottom -->
    <div class="border-t border-slate-800/80 p-4 space-y-4">
        <!-- Collapse Toggle -->
        <button type="button" @click="collapsed = !collapsed" class="w-full flex items-center justify-center py-2 border border-slate-800/80 hover:bg-slate-850 hover:text-white rounded-xl text-xs font-semibold cursor-pointer transition">
            <span x-text="collapsed ? '▶' : '◀ Collapse Sidebar'"></span>
        </button>

        <!-- Dynamic User Profile Avatar & XP -->
        <div class="flex items-center gap-3" x-show="!collapsed">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-black text-xs shrink-0 shadow-inner border border-slate-700">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ count(explode(' ', auth()->user()->name)) > 1 ? strtoupper(substr(explode(' ', auth()->user()->name)[1], 0, 1)) : '' }}
            </div>
            <div class="truncate">
                <span class="block text-xs font-extrabold text-white truncate">{{ auth()->user()->name }}</span>
                <span class="block text-[10px] font-bold text-[#22C55E] tracking-wider truncate">✨ {{ auth()->user()->xp }} XP Points</span>
            </div>
        </div>
    </div>
</aside>
