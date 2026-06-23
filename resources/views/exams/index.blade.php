@extends('layouts.app')

@section('title', 'Exam Countdowns')

@section('content')
<div class="space-y-6" x-data="examManager()">
    
    <!-- 1. Header with create trigger -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Exam Countdown Board</h2>
            <p class="text-xs text-slate-400 mt-1">Map out midterms and finals. Track self-reported preparation scores to avoid late cramming.</p>
        </div>

        <button type="button" @click="openCreateModal()" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
            <span>➕ Map New Exam</span>
        </button>
    </div>

    <!-- 2. Countdown Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($exams as $exam)
        <div class="glass-panel p-6 rounded-2xl glow-card relative overflow-hidden transition-all duration-300 border-t-4"
             :class="{
                 'border-rose-500 shadow-rose-500/5 hover:shadow-rose-500/15': '{{ $exam->urgency_color }}' === 'rose',
                 'border-amber-500 shadow-amber-500/5 hover:shadow-amber-500/15': '{{ $exam->urgency_color }}' === 'amber',
                 'border-emerald-500 shadow-emerald-500/5 hover:shadow-emerald-500/15': '{{ $exam->urgency_color }}' === 'emerald'
             }">
            
            <div class="flex justify-between items-start gap-4 relative z-10">
                <div>
                    <!-- Name & Course -->
                    <span class="block text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded {{ $exam->urgency_bg }} w-fit mb-2">
                        {{ $exam->days_remaining }} Days Left
                    </span>
                    <h3 class="text-sm font-extrabold text-white tracking-tight leading-snug">{{ $exam->name }}</h3>
                    <div class="mt-1">
                        <x-subject-badge :subject="$exam->subject" />
                    </div>
                </div>

                <!-- Action settings -->
                <div class="flex items-center shrink-0">
                    <button type="button" @click="openEditModal({{ json_encode($exam) }})" class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800/60 rounded-lg transition" title="Modify exam">
                        ⚙
                    </button>
                    <form method="POST" action="{{ route('exams.destroy', $exam->id) }}" class="inline" onsubmit="return confirm('Remove this exam from countdown?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-rose-500 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition" title="Delete exam">
                            ✕
                        </button>
                    </form>
                </div>
            </div>

            <!-- Details Block -->
            <div class="mt-4 space-y-2 text-[10px] text-slate-400 relative z-10">
                <div class="flex items-center gap-1.5">
                    <span>🕒 Hour:</span>
                    <span class="font-extrabold text-white">{{ $exam->exam_time ? \Carbon\Carbon::parse($exam->exam_time)->format('H:i') : 'TBA' }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span>📍 Venue:</span>
                    <span class="font-extrabold text-white">{{ $exam->venue ?: 'Main Exam Hall' }}</span>
                </div>
            </div>

            <!-- Prep Gauge progress -->
            <div class="mt-6 space-y-2 relative z-10 border-t border-slate-800/80 pt-4">
                <div class="flex justify-between text-[10px] text-slate-400 font-bold">
                    <span>Preparation Level</span>
                    <span class="text-[#10B981]" x-text="'{{ $exam->preparation_percentage }}%'"></span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-1.5">
                    <div class="bg-gradient-to-r from-[#4F6EF7] to-[#10B981] h-1.5 rounded-full" style="width: {{ $exam->preparation_percentage }}%"></div>
                </div>
            </div>

        </div>
        @empty
        <div class="col-span-full text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
            <span class="text-4xl">🎓</span>
            <h4 class="text-sm font-bold text-white mt-3">Countdown board is empty</h4>
            <p class="text-xs text-slate-500 mt-1">Link your courses to specific midterm or final exam dates to trigger revision priority highlights.</p>
        </div>
        @endforelse
    </div>

    <!-- 3. CREATE & EDIT MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openModal = false">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white" x-text="isEdit ? 'Modify Exam Mapping' : 'Map New Exam Schedule'"></h3>
                <button type="button" @click="openModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form :action="isEdit ? `{{ url('/exams') }}/${form.id}` : '{{ route("exams.store") }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <!-- Subject -->
                <div x-show="!isEdit">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Select Course</label>
                    <select name="subject_id" x-model="form.subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300">
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Name -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Exam Name</label>
                    <input type="text" name="name" x-model="form.name" placeholder="e.g. Quantum Mechanics Midterm" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Date -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Exam Date</label>
                        <input type="date" name="exam_date" x-model="form.exam_date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300" required min="{{ Carbon\Carbon::today()->toDateString() }}">
                    </div>

                    <!-- Time -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Exam Time</label>
                        <input type="time" name="exam_time" x-model="form.exam_time" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300">
                    </div>
                </div>

                <!-- Venue -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Venue Location</label>
                    <input type="text" name="venue" x-model="form.venue" placeholder="e.g. Science Block Annex 2" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-200">
                </div>

                <!-- Prep Range slider -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-2 flex justify-between">
                        <span>Preparation Level</span>
                        <span class="text-[#10B981] font-extrabold" x-text="form.preparation_percentage + '%'"></span>
                    </label>
                    <input type="range" name="preparation_percentage" min="0" max="100" x-model.number="form.preparation_percentage" class="w-full h-2 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-[#10B981] focus:outline-none mb-2">
                </div>

                <!-- Submit buttons -->
                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    <span x-text="isEdit ? 'Modify Exam details' : 'Map Exam Schedule'"></span>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function examManager() {
        return {
            openModal: false,
            isEdit: false,

            form: {
                id: null,
                subject_id: '{{ $subjects->first() ? $subjects->first()->id : "" }}',
                name: '',
                exam_date: '',
                exam_time: '',
                venue: '',
                preparation_percentage: 10
            },

            openCreateModal() {
                this.isEdit = false;
                this.form.id = null;
                this.form.subject_id = '{{ $subjects->first() ? $subjects->first()->id : "" }}';
                this.form.name = '';
                this.form.exam_date = '';
                this.form.exam_time = '';
                this.form.venue = '';
                this.form.preparation_percentage = 10;
                this.openModal = true;
            },

            openEditModal(exam) {
                this.isEdit = true;
                this.form.id = exam.id;
                this.form.subject_id = exam.subject_id ?? '';
                this.form.name = exam.name;
                
                // Format date & time strings
                this.form.exam_date = exam.exam_date ? exam.exam_date.substring(0, 10) : '';
                this.form.exam_time = exam.exam_time ? exam.exam_time.substring(0, 5) : '';
                this.form.venue = exam.venue ?? '';
                this.form.preparation_percentage = exam.preparation_percentage ?? 10;
                this.openModal = true;
            }
        }
    }
</script>
@endsection
