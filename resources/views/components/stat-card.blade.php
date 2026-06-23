@props(['title', 'value', 'icon' => 'indigo', 'trend' => null, 'trendType' => 'up'])
<div class="glass-panel hover:border-[#4F6EF7]/40 p-6 rounded-2xl glow-card relative overflow-hidden transition-all duration-300">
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

        <div class="w-12 h-12 rounded-xl flex items-center justify-center border transition bg-slate-900/50 border-slate-800">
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
