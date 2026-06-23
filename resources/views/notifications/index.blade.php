@extends('layouts.app')

@section('title', 'Notifications Log Feed')

@section('content')
<div class="space-y-6" x-data="notificationsInbox()">

    <!-- 1. Header controls -->
    <div class="flex items-center justify-between bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div>
            <h2 class="text-md font-extrabold text-white tracking-tight">Inbox Notifications</h2>
            <p class="text-xs text-slate-400 mt-1">Audit log of system reminders, study tips, countdown triggers, and attendance warnings.</p>
        </div>

        <button type="button" @click="markAllInboxRead()" class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-slate-850 hover:bg-slate-800 border border-slate-800 transition cursor-pointer">
            ✓ Mark All Read
        </button>
    </div>

    <!-- 2. Notifications inbox -->
    <div class="glass-panel p-6 rounded-3xl space-y-4">
        <div class="space-y-3">
            @forelse($notifications as $item)
            <div class="p-4 rounded-2xl border flex items-start justify-between gap-4 transition duration-300"
                 :class="darkMode ? 'bg-slate-900/30' : 'bg-white'"
                 class="{{ $item->is_read ? 'opacity-60 border-slate-800' : 'border-l-4 border-l-[#4F6EF7] border-[#4F6EF7]/20 bg-[#4F6EF7]/5' }}"
                 id="notification-card-{{ $item->id }}">
                
                <div class="flex items-start gap-3">
                    <span class="text-lg">
                        @if($item->type === 'attendance_warning')
                            ⚠️
                        @elseif($item->type === 'study_reminder')
                            ⏱
                        @elseif($item->type === 'exam_alert')
                            🎓
                        @elseif($item->type === 'goal_achieved')
                            ✨
                        @else
                            🔔
                        @endif
                    </span>
                    <div>
                        <span class="block font-bold text-xs text-white">{{ $item->title }}</span>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $item->message }}</p>
                        <span class="block text-[9px] text-slate-500 font-bold mt-2 uppercase tracking-wider">🕒 Received: {{ $item->created_at->toDayDateTimeString() }}</span>
                    </div>
                </div>

                <!-- Mark single as read button -->
                @if(!$item->is_read)
                <button type="button" @click="markItemRead({{ $item->id }})" class="text-xs font-bold text-[#4F6EF7] hover:underline shrink-0 px-3 py-1 bg-[#4F6EF7]/10 border border-[#4F6EF7]/25 rounded-lg cursor-pointer">
                    Mark Read
                </button>
                @endif
            </div>
            @empty
            <div class="text-center py-12 rounded-3xl border border-dashed border-slate-800 bg-[#1A1D26]/40">
                <span class="text-3xl">✨</span>
                <h4 class="text-sm font-bold text-white mt-3">Notification inbox is clean</h4>
                <p class="text-xs text-slate-500 mt-1 font-sans">You are fully caught up with all academic reminders!</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pt-4 border-t border-slate-850">
            {{ $notifications->links() }}
        </div>
    </div>

</div>

<script>
    function notificationsInbox() {
        return {
            markItemRead(id) {
                const url = `{{ url('/notifications') }}/${id}/read`;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    // Update classes dynamically
                    const card = document.getElementById(`notification-card-${id}`);
                    card.classList.add('opacity-60', 'border-slate-800');
                    card.classList.remove('border-l-4', 'border-l-[#4F6EF7]', 'border-[#4F6EF7]/20', 'bg-[#4F6EF7]/5');
                    
                    // Hide button
                    const btn = card.querySelector('button');
                    if (btn) btn.remove();
                });
            },

            markAllInboxRead() {
                fetch('{{ route("notifications.read-all") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    window.location.reload();
                });
            }
        }
    }
</script>
@endsection
