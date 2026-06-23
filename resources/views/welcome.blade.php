<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Accentra - Speak Clearly. Learn Confidently.</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS / JS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #050505;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Ambient glowing background spots */
        .ambient-glow-1 {
            position: absolute;
            top: -10%;
            left: 20%;
            width: 60%;
            height: 60%;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(255, 122, 0, 0.05) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .ambient-glow-2 {
            position: absolute;
            bottom: -20%;
            right: -10%;
            width: 50%;
            height: 60%;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.03) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Seamless Grid Layout background */
        .grid-bg {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(circle at center, black 40%, transparent 90%);
            pointer-events: none;
            z-index: 0;
            opacity: 0.7;
        }
    </style>
</head>
<body class="min-h-full flex flex-col justify-between antialiased selection:bg-[#FF7A00]/30 selection:text-white relative">

    <!-- Glowing overlays -->
    <div class="grid-bg"></div>
    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <!-- 1. Header Navigation Bar -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-6 py-5 flex items-center justify-between border-b border-white/[0.04]">
        <!-- Brand Logo -->
        <a href="/" class="flex items-center gap-3 group transition">
            <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-lg font-black text-black text-md transition duration-300 group-hover:scale-105">
                A
            </div>
            <span class="font-extrabold text-lg text-white tracking-tight uppercase">Accentra</span>
        </a>

        <!-- Center Links -->
        <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a>
            <a href="{{ route('study.timer') }}" class="hover:text-white transition">Speaking</a>
            <a href="{{ route('timetable.index') }}" class="hover:text-white transition">Voice</a>
            <a href="{{ route('chatbot.index') }}" class="hover:text-white transition">Tutor</a>
        </nav>

        <!-- Right Side Controls -->
        <div class="flex items-center gap-4">
            <!-- Theme toggler -->
            <button type="button" class="w-7 h-7 rounded-lg flex items-center justify-center text-xs text-slate-400 hover:text-white border border-white/[0.04] bg-white/[0.02] hover:bg-white/[0.05] cursor-pointer transition">
                🌙
            </button>

            @auth
                <!-- Settings shortcut -->
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/[0.04] bg-white/[0.02] hover:bg-white/[0.05] text-xs font-extrabold text-slate-300 transition">
                    <span>⚙ Settings</span>
                </a>
                <!-- Sign Out -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-extrabold text-white bg-slate-900 border border-white/[0.06] hover:bg-slate-800 transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @else
                <!-- Log In Link -->
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-xs font-extrabold text-white bg-slate-900 border border-white/[0.06] hover:bg-slate-800 transition">
                    Sign In
                </a>
                <!-- Register Link -->
                <a href="{{ route('register') }}" class="hidden sm:inline-block px-4 py-2 rounded-xl text-xs font-extrabold text-black bg-white hover:bg-slate-100 transition">
                    Register
                </a>
            @endauth
        </div>
    </header>

    <!-- 2. Main Hero Sections -->
    <main class="relative z-10 flex-grow w-full max-w-5xl mx-auto px-6 py-16 flex flex-col items-center justify-center text-center space-y-12">
        
        <!-- Speech coach badge -->
        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FF7A00]/8 border border-[#FF7A00]/20 rounded-full text-[10px] font-black text-[#FF7A00] uppercase tracking-wider">
            ✨ AI-Powered Speech Coach
        </div>

        <!-- Headline -->
        <div class="space-y-4">
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-white leading-[1.1] max-w-3xl mx-auto">
                Speak Clearly.
                <span class="block bg-gradient-to-r from-white via-slate-100 to-slate-400 bg-clip-text text-transparent">Learn Confidently.</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-450 leading-relaxed max-w-xl mx-auto font-medium">
                Real-time pronunciation analysis, AI tutor guidance, interactive lessons, and progress tracking — in 140+ languages.
            </p>
        </div>

        <!-- Call to Action buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full max-w-xs sm:max-w-md">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-3.5 bg-white hover:bg-slate-100 text-black font-extrabold text-xs tracking-wide rounded-xl shadow-lg shadow-white/5 transition active:scale-95 text-center flex items-center justify-center gap-1">
                    Enter Dashboard &rarr;
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3.5 bg-white hover:bg-slate-100 text-black font-extrabold text-xs tracking-wide rounded-xl shadow-lg shadow-white/5 transition active:scale-95 text-center flex items-center justify-center gap-1">
                    Start Learning &rarr;
                </a>
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 bg-[#0C0C0E] hover:bg-white/[0.04] border border-white/[0.1] text-white font-extrabold text-xs tracking-wide rounded-xl transition text-center flex items-center justify-center gap-1">
                    Try Voice Tutor &rarr;
                </a>
            @endauth
        </div>

        <!-- Languages List Tag pills -->
        <div class="flex flex-wrap items-center justify-center gap-2 max-w-lg mx-auto pt-4">
            <span class="px-3.5 py-1.5 rounded-full bg-[#0C0C0E] border border-white/[0.04] text-[10px] font-bold text-slate-400">English</span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#0C0C0E] border border-white/[0.04] text-[10px] font-bold text-slate-400">Spanish</span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#0C0C0E] border border-white/[0.04] text-[10px] font-bold text-slate-400">French</span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#0C0C0E] border border-white/[0.04] text-[10px] font-bold text-slate-400">German</span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#0C0C0E] border border-white/[0.04] text-[10px] font-bold text-slate-400">Japanese</span>
        </div>

        <!-- 3. Bottom Mockup Window (Accentra Visual Accents) -->
        <div class="w-full max-w-xl mx-auto rounded-2xl bg-[#0C0C0E] border border-white/[0.06] shadow-2xl relative overflow-hidden text-left p-6 sm:p-8 mt-12 animate-sparkle">
            <!-- macOS Traffic light buttons -->
            <div class="flex items-center gap-1.5 absolute top-4 left-4">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>

            <!-- Card Inner Elements -->
            <div class="flex flex-col gap-6 pt-6">
                <div class="flex items-center justify-between">
                    <!-- Tutor pill badge -->
                    <div class="px-3 py-1 bg-white/[0.03] border border-white/[0.06] rounded-xl text-[9px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1">
                        <span>🤖</span>
                        <span>AI Tutor</span>
                    </div>

                    <!-- Streak Badge -->
                    <div class="px-3 py-1 bg-[#FF7A00]/8 border border-[#FF7A00]/25 rounded-xl text-[9px] font-black text-[#FF7A00] uppercase tracking-widest flex items-center gap-1">
                        <span>🔥</span>
                        <span>18 day streak</span>
                    </div>
                </div>

                <!-- Big Centered Score stats -->
                <div class="text-center py-4 space-y-2">
                    <span class="block text-6xl sm:text-7xl font-black text-white tracking-tight">94%</span>
                    <span class="block text-[10px] font-black text-[#FF7A00] uppercase tracking-widest">Pronunciation Accuracy</span>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm mx-auto pt-2">
                        Accentra hears your sentence, scores clarity, and shows exactly which words need practice.
                    </p>
                </div>

                <!-- Footer elements inside mockup -->
                <div class="flex justify-center">
                    <!-- XP gains -->
                    <div class="px-3.5 py-1.5 bg-[#FF7A00]/8 border border-[#FF7A00]/25 rounded-xl text-[10px] font-black text-[#FF7A00] tracking-wider flex items-center gap-1">
                        <span>⚡</span>
                        <span>+240 XP</span>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- 4. Footer -->
    <footer class="relative z-10 w-full max-w-7xl mx-auto px-6 py-6 text-center text-[10px] font-bold text-slate-600 border-t border-white/[0.04]">
        &copy; 2026 Accentra Systems. Engineered for premium real-time speech and study optimization.
    </footer>

</body>
</html>
