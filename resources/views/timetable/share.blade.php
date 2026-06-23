<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shared Study Timetable - {{ $user->name }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#12151E] text-slate-100 flex flex-col justify-between overflow-x-hidden antialiased">

    <!-- Background overlays -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[30%] -left-[20%] w-[60%] h-[60%] rounded-full bg-[#4F6EF7]/8 filter blur-[140px]"></div>
        <div class="absolute -bottom-[30%] -right-[20%] w-[60%] h-[60%] rounded-full bg-[#10B981]/6 filter blur-[140px]"></div>
    </div>

    <!-- Top nav logo -->
    <header class="relative z-10 w-full max-w-5xl mx-auto px-6 py-6 flex items-center justify-between border-b border-slate-800/60 bg-transparent">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center shadow-lg shadow-[#4F6EF7]/20">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <span class="font-extrabold text-sm text-white tracking-wide uppercase">Smart Timetable Generator AI</span>
                <span class="block text-[9px] font-bold text-[#4F6EF7] tracking-widest uppercase">Shared Plan</span>
            </div>
        </div>
        <div class="text-xs font-semibold text-slate-400 bg-slate-900/40 border border-slate-800 px-3 py-1.5 rounded-lg">
            ⏰ Link expires: {{ $expiresFormatted }}
        </div>
    </header>

    <!-- Main Schedule container -->
    <main class="relative z-10 flex-grow max-w-5xl w-full mx-auto px-6 py-10 space-y-8">
        
        <!-- Header details -->
        <div class="flex items-center gap-4 bg-[#1A1D26] border border-slate-800/80 p-6 rounded-3xl">
            <div class="w-14 h-14 rounded-2xl border border-slate-750 bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white font-extrabold text-md shrink-0 shadow-lg shadow-[#4F6EF7]/20">
                {{ strtoupper(substr($user->name, 0, 1)) }}{{ count(explode(' ', $user->name)) > 1 ? strtoupper(substr(explode(' ', $user->name)[1], 0, 1)) : '' }}
            </div>
            <div>
                <h1 class="text-lg font-black text-white tracking-tight">Academic study Calendar for {{ $user->name }}</h1>
                <p class="text-xs text-slate-400 mt-1">This optimized plan was synthesized by the Smart Timetable Generator AI Engine based on course priorities.</p>
            </div>
        </div>

        <!-- Weekly Timeline Grouping -->
        <div class="space-y-6">
            @forelse($slots as $date => $daySlots)
            <div class="space-y-3">
                <h3 class="text-xs font-extrabold text-[#4F6EF7] uppercase tracking-widest px-1">
                    {{ Carbon\Carbon::parse($date)->format('l, M d') }}
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($daySlots as $slot)
                    <div class="p-4 rounded-2xl bg-[#1A1D26]/60 border border-slate-800/60 flex items-center justify-between">
                        <div class="flex items-start gap-3">
                            <div class="w-1 h-10 rounded-full shrink-0" style="background-color: {{ $slot->subject ? $slot->subject->color_hex : '#64748b' }}"></div>
                            <div>
                                <span class="block font-bold text-xs text-white">{{ $slot->title }}</span>
                                <span class="block text-[9px] text-slate-500 font-semibold mt-1">
                                    🕒 {{ $slot->start_time->format('H:i') }} - {{ $slot->end_time->format('H:i') }}
                                    ({{ $slot->start_time->diffInMinutes($slot->end_time) }} mins)
                                </span>
                            </div>
                        </div>

                        <!-- Pill Type -->
                        <span class="inline-flex px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"
                              style="background-color: {{ $slot->subject ? $slot->subject->color_hex : '#64748b' }}15; color: {{ $slot->subject ? $slot->subject->color_hex : '#64748b' }}; border: 1px solid {{ $slot->subject ? $slot->subject->color_hex : '#64748b' }}30;">
                            {{ $slot->slot_type }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
                <span class="text-3xl">🗓</span>
                <h4 class="text-sm font-bold text-white mt-3">No active schedules found</h4>
            </div>
            @endforelse
        </div>

    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full max-w-5xl mx-auto px-6 py-6 text-center text-xs text-slate-600 border-t border-slate-800/40">
        &copy; 2026 Smart Timetable Generator AI Systems. Secure study schedule compilation.
    </footer>

</body>
</html>
