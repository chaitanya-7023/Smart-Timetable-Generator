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
