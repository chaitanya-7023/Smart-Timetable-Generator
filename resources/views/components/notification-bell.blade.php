<!-- notification-bell.blade.php -->
<div class="relative" x-data="bellNotifications()" x-init="fetchUnreadCount()">
    <!-- Bell Button -->
    <button type="button" @click="toggleDropdown" class="w-8 h-8 rounded-lg border border-slate-800 flex items-center justify-center text-slate-400 hover:text-white cursor-pointer hover:bg-slate-800 transition relative">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        
        <!-- Red count badge -->
        <span x-show="unreadCount > 0" class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 rounded-full text-[9px] font-black text-white flex items-center justify-center shadow-md animate-pulse" x-text="unreadCount"></span>
    </button>

    <!-- Dropdown Feed panel -->
    <div x-show="open" @click.away="open = false" x-transition.opacity class="absolute right-0 mt-3 w-80 bg-[#1A1D26] border border-slate-800 rounded-2xl shadow-xl p-4 z-30">
        <div class="flex items-center justify-between mb-3 border-b border-slate-800/80 pb-2">
            <span class="text-xs font-extrabold text-white">Notifications Feed</span>
            <button type="button" @click="markAllAsRead" x-show="unreadCount > 0" class="text-[10px] font-bold text-[#4F6EF7] hover:text-[#4F6EF7]/80 cursor-pointer">Mark all read</button>
        </div>

        <!-- Alert Items list -->
        <div class="space-y-2 max-h-60 overflow-y-auto pr-1 custom-scrollbar">
            <template x-for="item in items" :key="item.id">
                <div class="p-2.5 rounded-xl border border-slate-800/50 hover:bg-slate-800/30 transition relative cursor-pointer"
                     :class="item.is_read ? 'opacity-60' : 'bg-[#4F6EF7]/5 border-l-4 border-l-[#4F6EF7]'"
                     @click="markItemRead(item)">
                    <div class="flex justify-between items-start">
                        <span class="block text-xs font-bold text-slate-200" x-text="item.title"></span>
                        <span class="text-[9px] text-slate-500 font-semibold" x-text="formatTime(item.created_at)"></span>
                    </div>
                    <span class="block text-[10px] text-slate-400 mt-1 leading-relaxed" x-text="item.message"></span>
                </div>
            </template>

            <template x-if="items.length === 0">
                <div class="text-center py-6 text-[10px] text-slate-500 font-semibold">
                    <span>✨ All caught up! No new alerts.</span>
                </div>
            </template>
        </div>

        <div class="h-[1px] bg-slate-800 my-2"></div>
        <a href="{{ route('notifications.index') }}" class="block text-center text-[10px] font-bold text-slate-400 hover:text-white transition">View all logs</a>
    </div>
</div>

<script>
    function bellNotifications() {
        return {
            open: false,
            unreadCount: 0,
            items: [],

            toggleDropdown() {
                this.open = !this.open;
                if (this.open) {
                    this.fetchNotifications();
                }
            },

            fetchUnreadCount() {
                // Fetch unread count from custom endpoint
                fetch('{{ route("notifications.index") }}', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    this.unreadCount = data.unread_count ?? 0;
                })
                .catch(e => console.warn('Notification fetch warning:', e));
            },

            fetchNotifications() {
                fetch('{{ route("notifications.index") }}', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    this.items = data.notifications ?? [];
                    this.unreadCount = data.unread_count ?? 0;
                });
            },

            markItemRead(item) {
                if (item.is_read) return;
                
                // Formulate correct route
                const url = `{{ url('/notifications') }}/${item.id}/read`;
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    item.is_read = true;
                    this.unreadCount = Math.max(this.unreadCount - 1, 0);
                });
            },

            markAllAsRead() {
                fetch('{{ route("notifications.read-all") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    this.items.forEach(i => i.is_read = true);
                    this.unreadCount = 0;
                });
            },

            formatTime(dateStr) {
                const date = new Date(dateStr);
                return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }
        }
    }
</script>
