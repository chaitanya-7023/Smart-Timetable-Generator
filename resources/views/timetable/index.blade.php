@extends('layouts.app')

@section('title', 'Weekly Study Calendar')

@section('content')
<!-- Include FullCalendar.js v6 via CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<div class="space-y-6" x-data="calendarManager()">
    
    <!-- 1. Header controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1A1D26] border border-slate-800/80 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">SmartTimetable Optimizer</h2>
            <p class="text-xs text-slate-400 mt-1">Schedules are generated based on course difficulty and exam countdowns. Drag blocks to adjust hours.</p>
        </div>

        <div class="flex items-center gap-3 relative z-10">
            <!-- Declare Holiday -->
            <button type="button" @click="openHolidayModal = true" class="text-xs font-bold text-slate-400 hover:text-white bg-slate-850 hover:bg-slate-800 border border-slate-800 px-4 py-2.5 rounded-xl transition">
                🌴 Book a Holiday
            </button>

            <!-- Generate Timetable -->
            <form method="POST" action="{{ route('timetable.generate') }}" class="inline" @submit="generating = true">
                @csrf
                <button type="submit" :disabled="generating" class="flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-[#4F6EF7] to-[#10B981] hover:brightness-110 shadow-lg shadow-[#4F6EF7]/20 transition disabled:opacity-50">
                    <span x-text="generating ? 'Generating...' : '🤖 SmartTimetable Compile'"></span>

                    <svg x-show="generating" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- 2. Main Calendar Container -->
    <div class="glass-panel p-6 rounded-3xl glow-card overflow-hidden">
        <div id="calendar" class="text-xs text-slate-200"></div>
    </div>

    <!-- 3. CREATE & EDIT SLOT MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300" 
         x-show="openModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-md bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative overflow-hidden"
             @click.away="closeSlotModal()">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white" x-text="isEdit ? 'Edit Calendar Block' : 'Schedule Custom Block'"></h3>
                <button type="button" @click="closeSlotModal()" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <!-- Modal Forms -->
            <form @submit.prevent="submitSlotForm" class="space-y-4">
                <!-- Title -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Block Title</label>
                    <input type="text" x-model="form.title" placeholder="e.g. Calculus Integration Practice" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-sm text-slate-200" required>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Link to Course (Optional)</label>
                    <select x-model="form.subject_id" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2.5 text-sm text-slate-300">
                        <option value="">Rest / Personal Break</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Start Time -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Start Hour</label>
                        <input type="datetime-local" x-model="form.start_time" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300" required>
                    </div>

                    <!-- End Time -->
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">End Hour</label>
                        <input type="datetime-local" x-model="form.end_time" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-2 text-xs text-slate-300" required>
                    </div>
                </div>

                <!-- Slot Type -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Block Type</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="form.slot_type = 'study'" class="py-2 px-3 rounded-lg border text-xs font-bold transition"
                                :class="form.slot_type === 'study' ? 'border-[#4F6EF7] bg-[#4F6EF7]/10 text-white' : 'border-slate-800 bg-[#161922]/50 text-slate-500 hover:border-slate-700'">
                            📚 Study
                        </button>
                        <button type="button" @click="form.slot_type = 'break'" class="py-2 px-3 rounded-lg border text-xs font-bold transition"
                                :class="form.slot_type === 'break' ? 'border-slate-700 bg-slate-800/10 text-white' : 'border-slate-800 bg-[#161922]/50 text-slate-500 hover:border-slate-700'">
                            🌴 Break
                        </button>
                        <button type="button" @click="form.slot_type = 'revision'" class="py-2 px-3 rounded-lg border text-xs font-bold transition"
                                :class="form.slot_type === 'revision' ? 'border-[#10B981] bg-[#10B981]/10 text-white' : 'border-slate-800 bg-[#161922]/50 text-slate-500 hover:border-slate-700'">
                            ⚡ Revision
                        </button>
                    </div>
                </div>

                <!-- Complete Checkbox (Only if Edit mode) -->
                <div class="flex items-center gap-2.5 pt-2" x-show="isEdit">
                    <input type="checkbox" x-model="form.is_completed" class="w-4 h-4 rounded border-slate-800 text-[#4F6EF7] focus:ring-[#4F6EF7] bg-[#161922]">
                    <span class="text-xs font-bold text-slate-300">Mark session as fully completed (+10 XP)</span>
                </div>

                <!-- Footer buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-slate-800/60">
                    <button type="button" x-show="isEdit" @click="deleteSlot()" class="text-xs font-bold text-rose-400 hover:bg-rose-500/10 border border-rose-500/20 px-4 py-2.5 rounded-xl transition">
                        Delete Block
                    </button>
                    <div x-show="!isEdit"></div>

                    <button type="submit" class="flex items-center gap-1 text-xs font-extrabold text-white bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 px-5 py-2.5 rounded-xl shadow-md transition">
                        <span x-text="isEdit ? 'Save Changes' : 'Schedule Block'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. HOLIDAY MODAL -->
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300" 
         x-show="openHolidayModal" x-transition.opacity style="display: none;">
        <div class="w-full max-w-sm bg-[#1A1D26] border border-slate-800 rounded-3xl p-6 shadow-2xl relative"
             @click.away="openHolidayModal = false">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                <h3 class="text-sm font-extrabold text-white">Declare Rest Holiday</h3>
                <button type="button" @click="openHolidayModal = false" class="text-slate-500 hover:text-white transition">✕</button>
            </div>

            <form method="POST" action="{{ route('timetable.reschedule') }}" class="space-y-4" @submit="generating = true">
                @csrf
                <input type="hidden" name="action_type" value="holiday">
                
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Choose Holiday Date</label>
                    <input type="date" name="holiday_date" class="w-full bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-3 text-sm text-slate-200" required min="{{ Carbon\Carbon::today()->toDateString() }}">
                </div>

                <p class="text-[10px] text-slate-500 leading-relaxed">Declaring a holiday will automatically wipe out all study schedules on that date, and **redistribute missed study blocks** proportionally across other remaining calendar days without overloading your daily hours limit!</p>

                <button type="submit" class="w-full text-xs font-extrabold text-white bg-gradient-to-r from-amber-500 to-rose-500 hover:brightness-110 py-3 rounded-xl shadow-lg transition">
                    🌴 Declare and Reschedule Hours
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function calendarManager() {
        return {
            openModal: false,
            openHolidayModal: false,
            generating: false,
            isEdit: false,
            calendar: null,

            // Form Payload
            form: {
                id: null,
                title: '',
                subject_id: '',
                start_time: '',
                end_time: '',
                slot_type: 'study',
                is_completed: false
            },

            init() {
                // Initialize FullCalendar safely
                const calendarEl = document.getElementById('calendar');
                if (typeof FullCalendar !== 'undefined' && calendarEl) {
                    try {
                        this.calendar = new FullCalendar.Calendar(calendarEl, {
                            initialView: 'timeGridWeek',
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'timeGridWeek,timeGridDay'
                            },
                            slotMinTime: '06:00:00',
                            slotMaxTime: '23:00:00',
                            allDaySlot: false,
                            editable: true,
                            droppable: true,
                            selectable: true,
                            
                            // Fetch slots from API endpoint
                            events: '{{ route("timetable.index") }}',

                            // Handle date selection to open Create modal
                            select: (info) => {
                                this.openCreateModal(info.startStr, info.endStr);
                            },

                            // Handle event click to open Edit modal
                            eventClick: (info) => {
                                this.openEditModal(info.event);
                            },

                            // Handle event drag-and-drop movement
                            eventDrop: (info) => {
                                this.updateEventTimes(info.event);
                            },

                            // Handle event resizing duration change
                            eventResize: (info) => {
                                this.updateEventTimes(info.event);
                            }
                        });

                        this.calendar.render();
                    } catch (err) {
                        console.error("FullCalendar initialization failed:", err);
                    }
                } else {
                    console.warn("FullCalendar is not loaded or calendar element is missing.");
                }
            },

            openCreateModal(startStr, endStr) {
                this.isEdit = false;
                this.form.id = null;
                this.form.title = '';
                this.form.subject_id = '';
                this.form.start_time = this.formatDatetimeLocal(startStr);
                this.form.end_time = this.formatDatetimeLocal(endStr);
                this.form.slot_type = 'study';
                this.form.is_completed = false;
                this.openModal = true;
            },

            openEditModal(event) {
                this.isEdit = true;
                const props = event.extendedProps;
                this.form.id = event.id;
                this.form.title = event.title;
                this.form.subject_id = props.subject_id ?? '';
                this.form.start_time = this.formatDatetimeLocal(event.start);
                this.form.end_time = this.formatDatetimeLocal(event.end);
                this.form.slot_type = props.slot_type ?? 'study';
                this.form.is_completed = props.is_completed ?? false;
                this.openModal = true;
            },

            closeSlotModal() {
                this.openModal = false;
            },

            formatDatetimeLocal(dateInput) {
                const date = new Date(dateInput);
                const ten = (i) => (i < 10 ? '0' : '') + i;
                const YYYY = date.getFullYear();
                const MM = ten(date.getMonth() + 1);
                const DD = ten(date.getDate());
                const HH = ten(date.getHours());
                const II = ten(date.getMinutes());
                return `${YYYY}-${MM}-${DD}T${HH}:${II}`;
            },

            submitSlotForm() {
                const method = this.isEdit ? 'PATCH' : 'POST';
                const url = this.isEdit 
                    ? `{{ url('/timetable') }}/${this.form.id}` 
                    : '{{ route("timetable.store") }}';

                fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        title: this.form.title,
                        subject_id: this.form.subject_id || null,
                        start_time: this.form.start_time,
                        end_time: this.form.end_time,
                        slot_type: this.form.slot_type,
                        is_completed: this.form.is_completed
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    this.closeSlotModal();
                    this.calendar.refetchEvents();
                    window.location.reload(); // reload to sync stats and xp points!
                })
                .catch(e => alert('Scheduling conflict or connection failure.'));
            },

            updateEventTimes(event) {
                const url = `{{ url('/timetable') }}/${event.id}`;
                fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        start_time: event.start.toISOString(),
                        end_time: event.end.toISOString()
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        this.calendar.refetchEvents();
                    }
                });
            },

            deleteSlot() {
                if (!confirm('Are you sure you want to delete this study block?')) return;
                
                const url = `{{ url('/timetable') }}/${this.form.id}`;
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    this.closeSlotModal();
                    this.calendar.refetchEvents();
                    window.location.reload();
                });
            }
        }
    }
</script>
@endsection
