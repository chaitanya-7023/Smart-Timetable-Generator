@extends('layouts.app')

@section('title', 'Academic Attendance Tracking')

@section('content')
<div class="space-y-6" x-data="{ openLogModal: false }">
    
    <!-- 1. Header controls -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Class Attendance Tracker</h2>
            <p class="text-xs text-slate-400 mt-1">Mark attendance daily. Keep presence levels above 75% to satisfy syllabus prerequisites.</p>
        </div>

        <button type="button" @click="openLogModal = true" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 shadow-md shadow-[#4F6EF7]/15 transition">
            <span>➕ Record Class Attendance</span>
        </button>
    </div>

    <!-- 2. Attendance Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($attendanceStats as $stat)
        <div class="glass-panel p-6 rounded-2xl glow-card relative overflow-hidden border-t-4"
             :class="{'border-rose-500 hover:shadow-rose-500/10': {{ $stat->is_low ? 'true' : 'false' }}, 'border-emerald-500 hover:shadow-emerald-500/10': !{{ $stat->is_low ? 'true' : 'false' }} }">
            
            <div class="flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-sm font-extrabold text-white tracking-tight">{{ $stat->subject->name }}</h3>
                    <span class="block text-[9px] text-slate-500 font-semibold mt-1">Total classes logged: {{ $stat->total }}</span>
                </div>
                
                <!-- Attendance rate percentage badge -->
                <span class="text-xs font-black tracking-wider px-2.5 py-1 rounded-xl"
                      :class="{'bg-rose-500/10 text-rose-400 border border-rose-500/20 animate-pulse': {{ $stat->is_low ? 'true' : 'false' }}, 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20': !{{ $stat->is_low ? 'true' : 'false' }} }"
                      x-text="'{{ $stat->percentage }}%'"></span>
            </div>

            <!-- Numbers details -->
            <div class="grid grid-cols-3 gap-2 mt-4 text-center py-2 bg-slate-900/40 rounded-xl text-[10px] font-bold border border-slate-800/40">
                <div>
                    <span class="block text-slate-500 uppercase tracking-widest text-[8px]">Present</span>
                    <span class="text-emerald-400 mt-1 block" x-text="'{{ $stat->present }}'"></span>
                </div>
                <div>
                    <span class="block text-slate-500 uppercase tracking-widest text-[8px]">Late</span>
                    <span class="text-amber-400 mt-1 block" x-text="'{{ $stat->late }}'"></span>
                </div>
                <div>
                    <span class="block text-slate-500 uppercase tracking-widest text-[8px]">Absent</span>
                    <span class="text-rose-400 mt-1 block" x-text="'{{ $stat->absent }}'"></span>
                </div>
            </div>

            <!-- Warning message -->
            @if($stat->is_low)
            <div class="mt-4 pt-3 border-t border-slate-800/80 text-[9px] font-bold text-rose-400 leading-normal">
                ⚠️ Attendance has dropped below the 75% benchmark! Log upcoming classes as present to fix this.
            </div>
            @endif

        </div>
        @empty
        <div class="col-span-full text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
            <span class="text-4xl">📋</span>
            <h4 class="text-sm font-bold text-white mt-3">No attendance logs found</h4>
            <p class="text-xs text-slate-500 mt-1">Get started by logging presence/absence metrics for your courses!</p>
        </div>
        @endforelse
    </div>

    <!-- 3. Recent Logs Table -->
    <div class="glass-panel p-6 rounded-3xl space-y-4">
        <div>
            <h3 class="text-xs font-extrabold text-white uppercase tracking-widest px-1">Recent Logs Feed</h3>
            <span class="block text-[9px] text-slate-500 font-semibold tracking-wider mt-0.5 font-sans">Audit trail of marked classes</span>
        </div>

        <table class="w-full text-xs text-left text-slate-300">
            <thead>
                <tr class="border-b border-slate-800 text-[10px] uppercase font-bold text-slate-500 tracking-wider">
                    <th class="py-3 px-4">Date logged</th>
                    <th class="py-3 px-4">Course Name</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-b border-slate-850 hover:bg-slate-900/20 transition">
                    <td class="py-4 px-4 font-semibold text-slate-400">{{ $log->date->toFormattedDateString() }}</td>
                    <td class="py-4 px-4 font-bold text-white">{{ $log->subject->name }}</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider"
                              :class="{
                                  'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20': '{{ $log->status }}' === 'present',
                                  'bg-amber-500/10 text-amber-400 border border-amber-500/20': '{{ $log->status }}' === 'late',
                                  'bg-rose-500/10 text-rose-400 border border-rose-500/20': '{{ $log->status }}' === 'absent'
                              }">
                            {{ $log->status }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right">
                        <form method="POST" action="{{ route('attendance.destroy', $log->id) }}" class="inline" onsubmit="return confirm('Delete this attendance log?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-400 hover:underline">✕ Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-slate-500 font-bold">Log feed is currently empty.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 4. LOG ATTENDANCE MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300"
         x-show="openLogModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openLogModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Record Daily Attendance</h3>
                <button type="button" @click="openLogModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form method="POST" action="{{ route('attendance.store') }}" class="space-y-4">
                @csrf
                <!-- Subject -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Link to Course</label>
                    <select name="subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300" required>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Class Date</label>
                    <input type="date" name="date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required max="{{ Carbon\Carbon::today()->toDateString() }}">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Attendance Status</label>
                    <select name="status" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-350" required>
                        <option value="present">👥 Present</option>
                        <option value="late">⏱ Late</option>
                        <option value="absent">✕ Absent</option>
                    </select>
                </div>

                <button type="submit" class="w-full text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 py-3.5 rounded-xl shadow-lg transition">
                    Record Attendance Status
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
