@props(['tip'])
<div class="p-4 rounded-2xl bg-gradient-to-r from-[#4F6EF7]/10 to-[#10B981]/10 border border-[#4F6EF7]/20 flex items-start gap-3 relative overflow-hidden animate-sparkle" x-data="{ dismissed: false }" x-show="!dismissed" x-transition>
    <div class="absolute top-0 right-0 w-32 h-32 bg-[#4F6EF7]/5 filter blur-xl pointer-events-none"></div>

    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#4F6EF7] to-[#22C55E] flex items-center justify-center text-white text-base shrink-0 animate-pulse shadow-md">
        ✨
    </div>

    <div class="flex-grow">
        <span class="block text-xs font-extrabold text-[#4F6EF7] tracking-wider uppercase">AI Productivity tip</span>
        <p class="text-xs font-medium text-slate-300 mt-1 leading-relaxed">{{ $tip }}</p>
    </div>

    <button type="button" @click="dismissed = true" class="text-slate-500 hover:text-white cursor-pointer transition text-xs font-bold p-1 hover:bg-slate-800/60 rounded" title="Dismiss tip">
        ✕
    </button>
</div>
