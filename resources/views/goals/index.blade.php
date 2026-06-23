@extends('layouts.app')

@section('title', 'Academic Milestones & Goals')

@section('content')
<div class="space-y-6" x-data="goalManager()">
    
    <!-- 1. Header with create trigger -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Milestones Tracker</h2>
            <p class="text-xs text-slate-400 mt-1">Configure weekly and monthly learning targets. The AI engine continuously predicts your success rate.</p>
        </div>

        <button type="button" @click="openCreateModal()" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
            <span>➕ Create Goal</span>
        </button>
    </div>

    <!-- 2. Goals columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- COLUMN: ACTIVE GOALS -->
        <div class="space-y-6">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Active Targets</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Keep pushing daily to lock in success</span>
            </div>

            <div class="space-y-4">
                @forelse($active as $goal)
                <div class="glass-panel p-6 rounded-2xl glow-card relative overflow-hidden transition-all duration-300">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="inline-block text-[8px] font-black uppercase tracking-widest px-2 py-0.5 bg-[#4F6EF7]/15 text-[#4F6EF7] rounded-md mb-2">
                                {{ $goal->type }}
                            </span>
                            <h4 class="text-sm font-extrabold text-white leading-snug">{{ $goal->title }}</h4>
                            <span class="block text-[9px] text-slate-500 font-semibold mt-1">📅 Deadline: {{ $goal->deadline->toFormattedDateString() }}</span>
                        </div>

                        <!-- Action controls -->
                        <div class="flex items-center shrink-0">
                            <button type="button" @click="openProgressModal({{ json_encode($goal) }})" class="text-xs font-bold text-[#10B981] hover:bg-[#10B981]/10 border border-[#10B981]/20 px-3 py-1.5 rounded-xl transition" title="Log achieved hours">
                                ➕ Progress
                            </button>
                            <form method="POST" action="{{ route('goals.destroy', $goal->id) }}" class="inline ml-1" onsubmit="return confirm('Remove this goal?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-rose-500 hover:text-rose-450 hover:bg-rose-500/10 rounded-lg transition" title="Delete">✕</button>
                            </form>
                        </div>
                    </div>

                    <!-- Progress Bar slider -->
                    <div class="mt-6 space-y-2">
                        <div class="flex justify-between text-[10px] text-slate-400 font-bold">
                            <span>Logged: {{ $goal->achieved_hours }}h / {{ $goal->target_hours }}h</span>
                            <span>{{ $goal->target_hours > 0 ? round(($goal->achieved_hours / $goal->target_hours) * 100) : 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-1.5">
                            <div class="bg-gradient-to-r from-[#4F6EF7] to-[#10B981] h-1.5 rounded-full" 
                                 style="width: {{ $goal->target_hours > 0 ? round(($goal->achieved_hours / $goal->target_hours) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- AI Success Rate projection -->
                    @if($goal->ai_predicted_success_rate !== null)
                    <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[10px] text-slate-400">
                        <span class="font-bold uppercase tracking-wider text-slate-500">AI Success probability:</span>
                        <span class="font-extrabold text-[#4F6EF7]"
                              :class="{'text-rose-400': {{ $goal->ai_predicted_success_rate }} < 0.5, 'text-amber-400': {{ $goal->ai_predicted_success_rate }} >= 0.5 && {{ $goal->ai_predicted_success_rate }} < 0.75, 'text-emerald-400': {{ $goal->ai_predicted_success_rate }} >= 0.75}">
                            {{ round($goal->ai_predicted_success_rate * 100) }}% Success Projected
                        </span>
                    </div>
                    @endif

                </div>
                @empty
                <div class="text-center py-8 rounded-2xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
                    <span class="text-xs font-bold text-slate-500">No active goals. Set a weekly target above!</span>
                </div>
                @endforelse
            </div>
        </div>

        <!-- COLUMN: COMPLETED & FAILED -->
        <div class="space-y-6">
            <div>
                <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Goal Archives</h3>
                <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5">Summary of historically completed targets</span>
            </div>

            <div class="space-y-4">
                @forelse($completed as $goal)
                <div class="p-4 rounded-2xl bg-emerald-500/5 border border-emerald-500/15 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-extrabold text-emerald-400">✓ Completed</span>
                        <h4 class="text-sm font-bold text-slate-300 mt-1 line-through">{{ $goal->title }}</h4>
                        <span class="block text-[9px] text-slate-500 font-semibold mt-1">Logged: {{ $goal->target_hours }}h / {{ $goal->target_hours }}h</span>
                    </div>
                    <span class="text-xs font-black text-emerald-400 bg-emerald-500/10 px-3 py-1.5 rounded-xl border border-emerald-500/20 shadow-sm">+50 XP Claimed</span>
                </div>
                @empty
                <div class="text-center py-6 bg-[#1A1D26]/40 border border-slate-800 rounded-2xl">
                    <span class="text-xs font-bold text-slate-500">Completed archives are currently empty.</span>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 3. CREATE GOAL MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Create Study Goal</h3>
                <button type="button" @click="openModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form method="POST" action="{{ route('goals.store') }}" class="space-y-4">
                @csrf
                <!-- Title -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Goal description</label>
                    <input type="text" name="title" placeholder="e.g. Master Calculus syllabus Double Integrals" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Goal Type</label>
                    <select name="type" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-300" required>
                        <option value="weekly">Weekly Target</option>
                        <option value="monthly">Monthly Target</option>
                    </select>
                </div>

                <!-- Target Hours -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Target study Hours</label>
                    <input type="number" name="target_hours" placeholder="e.g. 15" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200 text-center" required min="1" max="300">
                </div>

                <!-- Deadline -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Goal Deadline</label>
                    <input type="date" name="deadline" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-350" required min="{{ Carbon\Carbon::today()->toDateString() }}">
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    Create Milestone
                </button>
            </form>
        </div>
    </div>

    <!-- 4. INCREMENT PROGRESS MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openProgressModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-xs bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openProgressModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Increment Goal Progress</h3>
                <button type="button" @click="openProgressModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form :action="`{{ url('/goals') }}/${selectedGoal.id}/progress`" method="POST" class="space-y-4">
                @csrf
                <div>
                    <span class="block text-xs font-bold text-slate-400 mb-1" x-text="selectedGoal.title"></span>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Hours Studied to Add</label>
                    <input type="number" name="increment_hours" min="1" max="100" placeholder="e.g. 2" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-200 text-center font-bold" required>
                </div>

                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#10B981] hover:brightness-110 py-3 rounded-xl shadow-md transition">
                    ✓ Log Progress Hours
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function goalManager() {
        return {
            openModal: false,
            openProgressModal: false,
            
            selectedGoal: { id: null, title: '' },

            openCreateModal() {
                this.openModal = true;
            },

            openProgressModal(goal) {
                this.selectedGoal = goal;
                this.openProgressModal = true;
            }
        }
    }
</script>
@endsection
