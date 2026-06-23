<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard - {{ config('app.name', 'Smart Timetable Generator') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#12151E] text-slate-100 antialiased font-sans">

    <!-- flex grids wrapper -->
    <div class="h-full flex overflow-hidden">
        
        <!-- Left Sidebar -->
        @include('components.sidebar')

        <!-- Right Content pane -->
        <div class="flex-grow flex flex-col min-w-0 overflow-hidden">
            
            <!-- Sticky header with Admin details -->
            <header class="h-16 border-b border-slate-800/60 bg-[#0F1117]/80 backdrop-blur-md px-6 flex items-center justify-between sticky top-0 z-20">
                <div>
                    <h1 class="text-md font-extrabold text-white tracking-tight">🛡 Administrative Panel</h1>
                    <span class="block text-[9px] text-[#EF4444] font-bold tracking-wider uppercase">System Security & Analytics Auditor</span>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Crimson security flag -->
                    <div class="flex items-center gap-1.5 px-3 py-1.5 bg-rose-500/10 border border-rose-500/20 rounded-xl">
                        <span class="text-[#EF4444] text-xs font-extrabold uppercase tracking-wide">Secure Shield Active</span>
                    </div>

                    <!-- Return to client -->
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold text-slate-400 hover:text-white transition">Return to student hub</a>
                </div>
            </header>

            <!-- Main view container -->
            <main class="flex-grow overflow-y-auto px-6 py-8 custom-scrollbar">
                <!-- Yield view -->
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
