<!-- stat-card.blade.php -->
@props(['title', 'value', 'icon' => 'indigo', 'trend' => null, 'trendType' => 'up'])
<div class="glass-panel hover:border-[#4F6EF7]/40 p-6 rounded-2xl glow-card relative overflow-hidden transition-all duration-300">
    <!-- Grid Line Highlights -->
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#8080800a_1px,transparent_1.5px)] pointer-events-none opacity-20"></div>

    <div class="flex items-center justify-between relative z-10">
        <div>
            <span class="block text-xs font-bold text-slate-500 uppercase tracking-widest">{{ $title }}</span>
            <span class="block text-2xl font-black text-white mt-1.5 tracking-tight">{{ $value }}</span>
            
            @if($trend)
            <div class="flex items-center gap-1 mt-2">
                <span class="text-xs font-extrabold {{ $trendType === 'up' ? 'text-[#22C55E]' : 'text-[#EF4444]' }}">
                    {{ $trendType === 'up' ? '▲' : '▼' }} {{ $trend }}
                </span>
                <span class="text-[10px] text-slate-500 font-semibold tracking-wider uppercase">vs last week</span>
            </div>
            @endif
        </div>

        <!-- Glowing Icon Frame -->
        <div class="w-12 h-12 rounded-xl flex items-center justify-center border transition"
             :class="darkMode ? 'bg-slate-900/50 border-slate-800' : 'bg-slate-100 border-slate-200'">
            @if($icon === 'study')
                <span class="text-2xl">⏱</span>
            @elseif($icon === 'tasks')
                <span class="text-2xl">📋</span>
            @elseif($icon === 'streak')
                <span class="text-2xl">🔥</span>
            @elseif($icon === 'xp')
                <span class="text-2xl">✨</span>
            @else
                <span class="text-2xl">📈</span>
            @endif
        </div>
    </div>
</div>
<!-- slide -->
<!-- ai-tip.blade.php -->
@props(['tip'])
<div class="p-4 rounded-2xl bg-gradient-to-r from-[#4F6EF7]/10 to-[#10B981]/10 border border-[#4F6EF7]/20 flex items-start gap-3 relative overflow-hidden animate-sparkle" x-data="{ dismissed: false }" x-show="!dismissed" x-transition>
    <!-- Background overlay flare -->
    <div class="absolute top-0 right-0 w-32 h-32 bg-[#4F6EF7]/5 filter blur-xl pointer-events-none"></div>

    <!-- Sparkle Icon -->
    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#4F6EF7] to-[#22C55E] flex items-center justify-center text-white text-base shrink-0 animate-pulse shadow-md">
        ✨
    </div>

    <!-- Message -->
    <div class="flex-grow">
        <span class="block text-xs font-extrabold text-[#4F6EF7] tracking-wider uppercase">AI Productivity tip</span>
        <p class="text-xs font-medium text-slate-300 mt-1 leading-relaxed">{{ $tip }}</p>
    </div>

    <!-- Dismiss Button -->
    <button type="button" @click="dismissed = true" class="text-slate-500 hover:text-white cursor-pointer transition text-xs font-bold p-1 hover:bg-slate-800/60 rounded" title="Dismiss tip">
        ✕
    </button>
</div>
<!-- slide -->
<!-- subject-badge.blade.php -->
@props(['subject'])
@if($subject)
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border shadow-inner"
      style="background-color: {{ $subject->color_hex }}15; color: {{ $subject->color_hex }}; border-color: {{ $subject->color_hex }}40;">
    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $subject->color_hex }}"></span>
    <span>{{ $subject->name }}</span>
</span>
@else
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border bg-slate-900/40 text-slate-400 border-slate-800">
    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
    <span>Rest Break</span>
</span>
@endif
