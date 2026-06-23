<!-- task-card.blade.php -->
<div class="p-4 rounded-2xl bg-[#1E222D] border border-slate-800 hover:border-slate-700/80 transition-all duration-300 relative group"
     @dblclick="openEditModal({{ json_encode($task) }})">
    
    <!-- Top Row: Course badge & Priority pill -->
    <div class="flex items-center justify-between gap-3 mb-2.5">
        <div>
            @if($task->subject)
                <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase"
                      style="background-color: {{ $task->subject->color_hex }}15; color: {{ $task->subject->color_hex }}; border: 1px solid {{ $task->subject->color_hex }}30;">
                    {{ $task->subject->name }}
                </span>
            @else
                <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-slate-850 text-slate-500 uppercase">
                    General
                </span>
            @endif
        </div>

        <span class="text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded"
              :class="{
                  'bg-rose-500/10 text-rose-400 border border-rose-500/20': '{{ $task->priority }}' === 'high',
                  'bg-amber-500/10 text-amber-400 border border-amber-500/20': '{{ $task->priority }}' === 'medium',
                  'bg-slate-800 text-slate-400': '{{ $task->priority }}' === 'low'
              }">
            {{ $task->priority }}
        </span>
    </div>

    <!-- Title and Description -->
    <div class="space-y-1">
        <h4 class="text-xs font-bold text-white leading-snug group-hover:text-[#4F6EF7] transition cursor-pointer"
            @click="openEditModal({{ json_encode($task) }})">
            {{ $task->title }}
        </h4>
        @if($task->description)
            <p class="text-[10px] text-slate-400 leading-normal line-clamp-2">{{ $task->description }}</p>
        @endif
    </div>

    <!-- Due date and Status Action row -->
    <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between gap-4">
        
        <!-- Due Date -->
        <div class="text-[9px] font-bold text-slate-500">
            @if($task->due_date)
                <span>🕒 {{ $task->due_date->format('M d H:i') }}</span>
            @else
                <span>No deadline</span>
            @endif
        </div>

        <!-- Quick Sliders / Button Controllers -->
        <div class="flex items-center gap-1.5">
            <!-- If Pending -> Start -->
            @if($task->status === 'pending')
            <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="in_progress">
                <button type="submit" class="text-[9px] font-extrabold text-[#4F6EF7] hover:bg-[#4F6EF7]/10 border border-[#4F6EF7]/20 px-2.5 py-1 rounded-lg transition">
                    ▶ Start
                </button>
            </form>
            @endif

            <!-- If In Progress -> Complete -->
            @if($task->status === 'in_progress')
            <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="text-[9px] font-extrabold text-[#22C55E] hover:bg-[#22C55E]/10 border border-[#22C55E]/20 px-2.5 py-1 rounded-lg transition">
                    ✓ Complete
                </button>
            </form>

            <!-- Fit AI calendar block -->
            @if(!$task->ai_slotted)
            <form method="POST" action="{{ route('tasks.assign-ai', $task->id) }}" class="inline">
                @csrf
                <button type="submit" class="text-[9px] font-extrabold text-[#10B981] hover:bg-[#10B981]/10 border border-[#10B981]/20 px-2 py-1 rounded-lg transition" title="Auto schedule a 1-hour study window in your timetable.">
                    🤖 Fit AI
                </button>
            </form>
            @endif
            @endif

            <!-- If Completed -> Done pill -->
            @if($task->status === 'completed')
                <span class="text-[8px] font-black uppercase text-[#22C55E] bg-[#22C55E]/10 px-2 py-0.5 rounded">✓ Finished</span>
            @endif
        </div>
    </div>
</div>
