<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      :class="{ 'dark': darkMode }" 
      class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AI Productivity Manager') - {{ config('app.name', 'Smart Timetable Generator') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS / JS Assets -->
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
</head>
<body class="h-full antialiased font-sans transition-colors duration-300"
      :class="darkMode ? 'bg-[#12151E] text-slate-100' : 'bg-[#F3F4F8] text-slate-800'"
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

    <!-- Wrapper Flex Frame -->
    <div class="h-full flex overflow-hidden">
        
        <!-- Left Sidebar navigation -->
        @include('components.sidebar')

        <!-- Right Content Area -->
        <div class="flex-grow flex flex-col min-w-0 overflow-hidden">
            
            <!-- Dynamic Top Navigation bar -->
            @include('components.topbar')

            <!-- Main Inner Scroll Content View -->
            <main class="flex-grow overflow-y-auto px-6 py-8 custom-scrollbar">
                
                <!-- Feedback Toast Notifications -->
                @if (session('success') || session('status'))
                <div class="mb-6 p-4 rounded-xl border flex items-center justify-between shadow-md"
                     x-data="{ show: true }" x-show="show" x-transition.opacity
                     :class="darkMode ? 'bg-[#10B981]/10 border-[#10B981]/25 text-emerald-400' : 'bg-emerald-50 border-emerald-200 text-emerald-700'">
                    <div class="flex items-center gap-2.5 text-xs font-bold">
                        <span>✓</span>
                        <span>{{ session('success') ?: session('status') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-xs opacity-60 hover:opacity-100 cursor-pointer">✕</button>
                </div>
                @endif

                @if (session('error'))
                <div class="mb-6 p-4 rounded-xl border flex items-center justify-between shadow-md"
                     x-data="{ show: true }" x-show="show" x-transition.opacity
                     :class="darkMode ? 'bg-[#EF4444]/10 border-[#EF4444]/25 text-rose-400' : 'bg-rose-50 border-rose-200 text-rose-700'">
                    <div class="flex items-center gap-2.5 text-xs font-bold">
                        <span>⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-xs opacity-60 hover:opacity-100 cursor-pointer">✕</button>
                </div>
                @endif

                <!-- Yielded Content Slot -->
                @yield('content')
                
            </main>
        </div>
    </div>
</body>
</html>
