@extends('layouts.app')

@section('title', 'Tasks Board & Kanban')

@section('content')
<div class="space-y-6" x-data="taskManager()">
    
    <!-- 1. Header controls with tab toggle and create trigger -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Kanban Task Board</h2>
            <p class="text-xs text-slate-400 mt-1">Organize your assignments. Use the AI engine to fit revision blocks into your calendar.</p>
        </div>

        <div class="flex items-center gap-3 relative z-10 shrink-0">
            <!-- View toggler -->
            <div class="flex bg-slate-900/60 p-1.5 rounded-xl border border-slate-800">
                <button type="button" @click="viewMode = 'kanban'" class="px-3 py-1.5 text-xs font-bold rounded-lg transition"
                        :class="viewMode === 'kanban' ? 'bg-[#4F6EF7] text-white' : 'text-slate-400 hover:text-white'">
                    📊 Kanban
                </button>
                <button type="button" @click="viewMode = 'list'" class="px-3 py-1.5 text-xs font-bold rounded-lg transition"
                        :class="viewMode === 'list' ? 'bg-[#4F6EF7] text-white' : 'text-slate-400 hover:text-white'">
                    📋 List View
                </button>
            </div>

            <!-- Create Task -->
            <button type="button" @click="openCreateModal()" class="flex items-center gap-1 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
                <span>➕ Add Task</span>
            </button>
        </div>
    </div>

    <!-- 2. KANBAN BOARD CONTAINER -->
    <div x-show="viewMode === 'kanban'" class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-transition.opacity>
        
        <!-- COLUMN 1: PENDING -->
        <div class="glass-panel p-5 rounded-3xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-500 animate-pulse"></span>
                    <span class="text-xs font-extrabold text-white uppercase tracking-wider">Pending</span>
                </div>
                <span class="text-[10px] font-black text-slate-500 bg-slate-900/60 px-2 py-0.5 rounded-md" x-text="pendingCount"></span>
            </div>

            <div class="space-y-4 max-h-[500px] overflow-y-auto pr-1 custom-scrollbar">
                @foreach($pending as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach
                @if($pending->isEmpty())
                    <div class="text-center py-8 text-[10px] text-slate-500 font-semibold">No pending tasks!</div>
                @endif
            </div>
        </div>

        <!-- COLUMN 2: IN PROGRESS -->
        <div class="glass-panel p-5 rounded-3xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#4F6EF7] animate-pulse"></span>
                    <span class="text-xs font-extrabold text-white uppercase tracking-wider">In Progress</span>
                </div>
                <span class="text-[10px] font-black text-slate-500 bg-slate-900/60 px-2 py-0.5 rounded-md" x-text="progressCount"></span>
            </div>

            <div class="space-y-4 max-h-[500px] overflow-y-auto pr-1 custom-scrollbar">
                @foreach($inProgress as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach
                @if($inProgress->isEmpty())
                    <div class="text-center py-8 text-[10px] text-slate-500 font-semibold">Ready to start something?</div>
                @endif
            </div>
        </div>

        <!-- COLUMN 3: COMPLETED -->
        <div class="glass-panel p-5 rounded-3xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#22C55E]"></span>
                    <span class="text-xs font-extrabold text-white uppercase tracking-wider">Completed</span>
                </div>
                <span class="text-[10px] font-black text-slate-500 bg-slate-900/60 px-2 py-0.5 rounded-md" x-text="completedCount"></span>
            </div>

            <div class="space-y-4 max-h-[500px] overflow-y-auto pr-1 custom-scrollbar">
                @foreach($completed as $task)
                    @include('tasks.partials.task-card', ['task' => $task])
                @endforeach
                @if($completed->isEmpty())
                    <div class="text-center py-8 text-[10px] text-slate-500 font-semibold">Complete items to earn XP!</div>
                @endif
            </div>
        </div>

    </div>

    <!-- 3. LIST VIEW CONTAINER -->
    <div x-show="viewMode === 'list'" class="glass-panel p-6 rounded-3xl space-y-4" x-transition.opacity style="display: none;">
        <table class="w-full text-xs text-left text-slate-300">
            <thead>
                <tr class="border-b border-slate-800 text-[10px] uppercase font-bold text-slate-500 tracking-wider">
                    <th class="py-3 px-4">Task Activity</th>
                    <th class="py-3 px-4">Subject</th>
                    <th class="py-3 px-4">Due Date</th>
                    <th class="py-3 px-4 text-center">Priority</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr class="border-b border-slate-850 hover:bg-slate-900/20 transition">
                    <td class="py-4 px-4 font-bold text-white">{{ $task->title }}</td>
                    <td class="py-4 px-4">
                        @if($task->subject)
                            <span class="font-semibold" style="color: {{ $task->subject->color_hex }}">{{ $task->subject->name }}</span>
                        @else
                            <span class="text-slate-500">General</span>
                        @endif
                    </td>
                    <td class="py-4 px-4 font-medium text-slate-400">
                        {{ $task->due_date ? $task->due_date->toDayDateTimeString() : 'No Deadline' }}
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider"
                              :class="{
                                  'bg-rose-500/10 text-rose-400 border border-rose-500/20': '{{ $task->priority }}' === 'high',
                                  'bg-amber-500/10 text-amber-400 border border-amber-500/20': '{{ $task->priority }}' === 'medium',
                                  'bg-slate-800 text-slate-400': '{{ $task->priority }}' === 'low'
                              }">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider"
                              :class="{
                                  'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20': '{{ $task->status }}' === 'completed',
                                  'bg-[#4F6EF7]/10 text-[#4F6EF7] border border-[#4F6EF7]/20': '{{ $task->status }}' === 'in_progress',
                                  'bg-slate-800 text-slate-400': '{{ $task->status }}' === 'pending'
                              }">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right space-x-2">
                        @if($task->status !== 'completed' && !$task->ai_slotted)
                        <form method="POST" action="{{ route('tasks.assign-ai', $task->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-[10px] font-extrabold text-[#4F6EF7] hover:underline" title="AI Calendar Allocation">🤖 Fit AI</button>
                        </form>
                        @endif
                        <button type="button" @click="openEditModal({{ json_encode($task) }})" class="text-slate-400 hover:text-white font-bold" title="Edit">⚙</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500 font-bold">No tasks assigned yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 4. ADD & EDIT TASK MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white" x-text="isEdit ? 'Modify Task Details' : 'Add New Task'"></h3>
                <button type="button" @click="openModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form :action="isEdit ? `{{ url('/tasks') }}/${form.id}` : '{{ route("tasks.store") }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <!-- Title -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Task Title</label>
                    <input type="text" name="title" x-model="form.title" placeholder="e.g. Code balanced red-black tree" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Task Description</label>
                    <textarea name="description" x-model="form.description" rows="2" placeholder="e.g. Exercises and notes" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300"></textarea>
                </div>

                <!-- Linked Subject -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Link to Course</label>
                    <select name="subject_id" x-model="form.subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300">
                        <option value="">General (No Course)</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Priority & Status -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Priority</label>
                        <select name="priority" x-model="form.priority" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" x-model="form.status" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>

                <!-- Due date -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Due Date</label>
                    <input type="datetime-local" name="due_date" x-model="form.due_date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300">
                </div>

                <!-- Submit buttons -->
                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    <span x-text="isEdit ? 'Modify Task' : 'Create Task'"></span>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function taskManager() {
        return {
            viewMode: 'kanban',
            openModal: false,
            isEdit: false,

            // Columns counters
            pendingCount: {{ $pending->count() }},
            progressCount: {{ $inProgress->count() }},
            completedCount: {{ $completed->count() }},

            form: {
                id: null,
                title: '',
                description: '',
                subject_id: '',
                priority: 'medium',
                status: 'pending',
                due_date: ''
            },

            openCreateModal() {
                this.isEdit = false;
                this.form.id = null;
                this.form.title = '';
                this.form.description = '';
                this.form.subject_id = '';
                this.form.priority = 'medium';
                this.form.status = 'pending';
                this.form.due_date = '';
                this.openModal = true;
            },

            openEditModal(task) {
                this.isEdit = true;
                this.form.id = task.id;
                this.form.title = task.title;
                this.form.description = task.description ?? '';
                this.form.subject_id = task.subject_id ?? '';
                this.form.priority = task.priority ?? 'medium';
                this.form.status = task.status ?? 'pending';
                
                // Format date string for HTML datetime-local input (YYYY-MM-DDTHH:MM)
                this.form.due_date = task.due_date ? task.due_date.substring(0, 16) : '';
                this.openModal = true;
            }
        }
    }
</script>
@endsection
