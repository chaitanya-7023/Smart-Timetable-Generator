<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      :class="{ 'dark': darkMode }"
      class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Timetable Generator') }} - AI Smart Timetable & Productivity Manager</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & CSS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            // Init dark mode immediately to avoid layout flash
            if (localStorage.getItem('darkMode') === 'true' || 
                (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <style>
            /* Custom adaptive classes */
            .theme-bg {
                transition: background-color 0.3s ease, color 0.3s ease;
            }
            .dark .theme-bg {
                background-color: #050505 !important;
                color: #ffffff !important;
            }
            .light-theme-bg {
                background-color: #F3F4F8;
                color: #1E293B;
            }
            
            /* Grid background overlay */
            .grid-bg {
                position: absolute;
                inset: 0;
                background-image: 
                    linear-gradient(to right, rgba(0, 0, 0, 0.02) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(0, 0, 0, 0.02) 1px, transparent 1px);
                background-size: 40px 40px;
                mask-image: radial-gradient(circle at center, black 50%, transparent 95%);
                pointer-events: none;
                z-index: 0;
                opacity: 0.8;
                transition: background-image 0.3s ease;
            }
            .dark .grid-bg {
                background-image: 
                    linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
                opacity: 0.6;
            }

            /* Ambient glowing spots */
            .ambient-glow-1 {
                position: absolute;
                top: -10%;
                left: 15%;
                width: 60%;
                height: 60%;
                border-radius: 9999px;
                background: radial-gradient(circle, rgba(255, 122, 0, 0.02) 0%, transparent 70%);
                pointer-events: none;
                z-index: 0;
                transition: background 0.3s ease;
            }
            .dark .ambient-glow-1 {
                background: radial-gradient(circle, rgba(255, 122, 0, 0.05) 0%, transparent 70%);
            }

            .ambient-glow-2 {
                position: absolute;
                bottom: -10%;
                right: -10%;
                width: 50%;
                height: 60%;
                border-radius: 9999px;
                background: radial-gradient(circle, rgba(16, 185, 129, 0.01) 0%, transparent 70%);
                pointer-events: none;
                z-index: 0;
                transition: background 0.3s ease;
            }
            .dark .ambient-glow-2 {
                background: radial-gradient(circle, rgba(16, 185, 129, 0.03) 0%, transparent 70%);
            }
        </style>
    </head>
    <body class="min-h-screen theme-bg light-theme-bg antialiased relative overflow-x-hidden font-sans selection:bg-[#FF7A00]/30 selection:text-white"
          x-data="{ 
              darkMode: localStorage.getItem('darkMode') === 'true',
              toggleDarkMode() {
                  this.darkMode = !this.darkMode;
                  localStorage.setItem('darkMode', this.darkMode);
                  if (this.darkMode) {
                      document.documentElement.classList.add('dark');
                  } else {
                      document.documentElement.classList.remove('dark');
                  }
              }
          }">

        <!-- Ambient glowing spots and Grid -->
        <div class="grid-bg"></div>
        <div class="ambient-glow-1"></div>
        <div class="ambient-glow-2"></div>

        <div class="relative z-10 min-h-screen flex flex-col justify-between">
            <!-- Header navigation bar -->
            <header class="w-full max-w-7xl mx-auto px-6 py-5 flex items-center justify-between border-b border-black/[0.04] dark:border-white/[0.04]">
                <!-- Brand Logo -->
                <a href="/" class="flex items-center gap-3 group transition">
                    <div class="w-8 h-8 rounded-lg bg-black dark:bg-white flex items-center justify-center shadow-lg font-black text-white dark:text-black text-md transition duration-300 group-hover:scale-105">
                        S
                    </div>
                    <span class="font-extrabold text-lg text-slate-800 dark:text-white tracking-tight uppercase">Smart Timetable Generator</span>
                </a>

                <!-- Right Side theme toggler -->
                <button type="button" 
                        @click="toggleDarkMode()" 
                        class="w-8 h-8 rounded-xl flex items-center justify-center text-xs text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-white border border-black/[0.06] dark:border-white/[0.04] bg-black/[0.02] dark:bg-white/[0.02] hover:bg-black/[0.05] dark:hover:bg-white/[0.05] cursor-pointer transition">
                    <span x-show="!darkMode">🌙</span>
                    <span x-show="darkMode">☀️</span>
                </button>
            </header>

            <!-- Main auth slot -->
            <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 flex items-center justify-center">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="w-full max-w-7xl mx-auto px-6 py-6 text-center text-[10px] font-bold text-slate-500 dark:text-slate-650 border-t border-black/[0.04] dark:border-white/[0.04]">
                &copy; 2026 Smart Timetable Generator Systems. Engineered for premium AI-powered scheduling and smart study optimization.
            </footer>
        </div>
    </body>
</html>

