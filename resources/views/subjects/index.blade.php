@extends('layouts.app')

@section('title', 'Subjects Library')

@section('content')
<div class="space-y-6" x-data="subjectManager()">
    
    <!-- 1. Header with add trigger -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight font-sans">Course Curriculum</h2>
            <p class="text-xs text-slate-400 mt-1">Configure difficulties and weekly study hour targets for your active academic courses.</p>
        </div>

        <button type="button" @click="openCreateModal()" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
            <span>➕ Add New Course</span>
        </button>
    </div>

    <!-- 2. Course Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($subjects as $sub)
        <div class="glass-panel p-6 rounded-2xl glow-card relative overflow-hidden transition-all duration-300 border-l-4"
             style="border-left-color: {{ $sub->color_hex }}">
            
            <div class="flex justify-between items-start gap-4 relative z-10">
                <div>
                    <!-- Name & difficulty -->
                    <h3 class="text-sm font-extrabold text-white tracking-tight">{{ $sub->name }}</h3>
                    <div class="flex items-center gap-1.5 mt-1.5 text-xs">
                        <span class="text-slate-500 font-semibold uppercase tracking-wider text-[9px]">Difficulty:</span>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-xs {{ $i <= $sub->difficulty ? 'text-amber-400' : 'text-slate-700' }}">★</span>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" @click="openEditModal({{ json_encode($sub) }})" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800/60 rounded-lg transition" title="Edit course">
                        ⚙
                    </button>
                    
                    <form method="POST" action="{{ route('subjects.destroy', $sub->id) }}" class="inline" onsubmit="return confirm('Deleting a subject will wipe out all its associated timetable study slots and tasks. Proceed?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-rose-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition" title="Delete course">
                            ✕
                        </button>
                    </form>
                </div>
            </div>

            <!-- Hours Progress tracking -->
            <div class="mt-6 space-y-2 relative z-10">
                <div class="flex justify-between text-[10px] text-slate-400 font-bold">
                    <span>Revision: {{ $sub->hours_logged }}h / {{ $sub->target_hours }}h</span>
                    <span>{{ $sub->progress_percentage }}%</span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full" 
                         style="background-color: {{ $sub->color_hex }}; width: {{ $sub->progress_percentage }}%;"></div>
                </div>
            </div>

            <!-- Exam Countdown label -->
            @if($sub->days_to_exam !== null)
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[10px] relative z-10">
                <span class="text-slate-500 font-bold uppercase tracking-wider">Upcoming Exam:</span>
                <span class="font-extrabold"
                      :class="{'text-rose-400': {{ $sub->days_to_exam }} < 7, 'text-amber-400': {{ $sub->days_to_exam }} >= 7 && {{ $sub->days_to_exam }} < 14, 'text-emerald-400': {{ $sub->days_to_exam }} >= 14}">
                    {{ $sub->days_to_exam }} days remaining
                </span>
            </div>
            @endif

        </div>
        @empty
        <div class="col-span-full text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
            <span class="text-4xl">📚</span>
            <h4 class="text-sm font-bold text-white mt-3">Curriculum list is empty</h4>
            <p class="text-xs text-slate-500 mt-1">Get started by creating your primary academic courses.</p>
        </div>
        @endforelse
    </div>

    <!-- 3. ADD & EDIT MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white" x-text="isEdit ? 'Modify Course Profile' : 'Add Academic Course'"></h3>
                <button type="button" @click="openModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form :action="isEdit ? `{{ url('/subjects') }}/${form.id}` : '{{ route("subjects.store") }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <!-- Name -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Course Name</label>
                    <input type="text" name="name" x-model="form.name" placeholder="e.g. Advanced Calculus" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <!-- Difficulty selection -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Difficulty level (1-5)</label>
                    <div class="flex items-center gap-1.5">
                        <template x-for="star in 5">
                            <button type="button" @click="form.difficulty = star" class="text-2xl transition focus:outline-none" 
                                    :class="star <= form.difficulty ? 'text-amber-400 scale-105' : 'text-slate-700 hover:text-slate-500'">★</button>
                        </template>
                    </div>
                    <input type="hidden" name="difficulty" :value="form.difficulty">
                </div>

                <!-- Target hours & color -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Weekly Target</label>
                        <input type="number" name="target_hours" x-model.number="form.target_hours" min="1" max="100" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200 text-center" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Badge Color</label>
                        <div class="flex items-center gap-2">
                            <div class="relative w-8 h-8 rounded-lg overflow-hidden border border-slate-800 flex items-center justify-center shrink-0">
                                <input type="color" name="color_hex" x-model="form.color_hex" class="absolute w-12 h-12 -cursor-pointer opacity-100 scale-150">
                            </div>
                            <span class="text-xs text-slate-500 uppercase tracking-widest font-mono" x-text="form.color_hex"></span>
                        </div>
                    </div>
                </div>

                <!-- Exam Date optional -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Exam Date (Optional)</label>
                    <input type="date" name="exam_date" x-model="form.exam_date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300" min="{{ Carbon\Carbon::today()->toDateString() }}">
                </div>

                <!-- Submit buttons -->
                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    <span x-text="isEdit ? 'Modify Course' : 'Create Course'"></span>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function subjectManager() {
        return {
            openModal: false,
            isEdit: false,

            form: {
                id: null,
                name: '',
                difficulty: 3,
                target_hours: 6,
                color_hex: '#4F6EF7',
                exam_date: ''
            },

            openCreateModal() {
                this.isEdit = false;
                this.form.id = null;
                this.form.name = '';
                this.form.difficulty = 3;
                this.form.target_hours = 6;
                this.form.color_hex = '#4F6EF7';
                this.form.exam_date = '';
                this.openModal = true;
            },

            openEditModal(sub) {
                this.isEdit = true;
                this.form.id = sub.id;
                this.form.name = sub.name;
                this.form.difficulty = sub.difficulty ?? 3;
                this.form.target_hours = sub.target_hours ?? 6;
                this.form.color_hex = sub.color_hex ?? '#4F6EF7';
                
                // Format date string for HTML date input
                this.form.exam_date = sub.exam_date ? sub.exam_date.substring(0, 10) : '';
                this.openModal = true;
            }
        }
    }
</script>
@endsection
