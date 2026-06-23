<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Authentication - {{ config('app.name', 'Smart Timetable Generator') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#12151E] text-slate-100 flex items-center justify-center p-4 antialiased overflow-hidden relative">

    <!-- Glowing Background Blurs -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[30%] -left-[20%] w-[60%] h-[60%] rounded-full bg-[#4F6EF7]/8 filter blur-[140px]"></div>
        <div class="absolute -bottom-[30%] -right-[20%] w-[60%] h-[60%] rounded-full bg-[#10B981]/6 filter blur-[140px]"></div>
    </div>

    <!-- Centered Glass Card -->
    <div class="w-full max-w-md bg-[#1A1D26]/90 border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative z-10 backdrop-blur-xl">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808005_1px,transparent_1px),linear-gradient(to_bottom,#80808005_1px,transparent_1px)] bg-[size:14px_24px] pointer-events-none opacity-30"></div>

        <!-- System Branding Logo -->
        <div class="text-center mb-8 relative z-10">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#22C55E] flex items-center justify-center shadow-lg shadow-[#4F6EF7]/20 mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h2 class="text-xl font-black text-white tracking-tight uppercase">Smart Timetable Generator AI</h2>
            <span class="block text-[10px] font-extrabold text-[#4F6EF7] tracking-widest uppercase mt-0.5">Productivity Scheduler</span>
        </div>

        <div class="relative z-10">
            @yield('content')
        </div>
    </div>
</body>
</html>
