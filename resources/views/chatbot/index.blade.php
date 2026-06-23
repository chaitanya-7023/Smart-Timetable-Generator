@extends('layouts.app')

@section('title', 'AI Academic Study Assistant')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="chatbotEngine()" x-init="scrollToBottom()">

    <!-- 1. Header with context memory tags & clear control -->
    <div class="bg-[#1A1D26] border border-slate-800/85 p-6 rounded-3xl relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#80808005_1.5px,transparent_1.5px)] pointer-events-none opacity-20"></div>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-[#4F6EF7] to-[#10B981] flex items-center justify-center text-white text-xl shrink-0 shadow-lg shadow-[#4F6EF7]/20">
                🤖
            </div>
            <div>
                <h2 class="text-md font-extrabold text-white tracking-tight">AI Personal Study Tutor</h2>
                <p class="text-xs text-slate-400 mt-1">Converse with your tutor. I am pre-loaded with your syllabus, milestones, and upcoming exams!</p>
            </div>
        </div>

        <form method="POST" action="{{ route('chatbot.clear') }}" class="inline shrink-0 relative z-10" onsubmit="return confirm('Purge conversation history? This cannot be undone.');">
            @csrf
            <button type="submit" class="text-xs font-bold text-rose-400 hover:bg-rose-500/10 border border-rose-500/20 px-4 py-2.5 rounded-xl transition">
                🗑 Clear History
            </button>
        </form>
    </div>

    <!-- 2. Main Chat Panel -->
    <div class="glass-panel rounded-3xl border border-slate-800 flex flex-col h-[520px] overflow-hidden">
        
        <!-- Context Tags Bar -->
        <div class="bg-slate-900/40 border-b border-slate-800/80 px-6 py-3 flex items-center gap-2 overflow-x-auto whitespace-nowrap custom-scrollbar text-[10px] font-extrabold text-slate-500 tracking-wider">
            <span class="uppercase">Tutor Context:</span>
            <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-800 text-slate-400 font-semibold">📚 Enrolled Courses</span>
            <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-800 text-slate-400 font-semibold">🕒 Timetable slots</span>
            <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-800 text-slate-400 font-semibold">🎯 Milestones</span>
            <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-800 text-slate-400 font-semibold">📅 Exam dates</span>
        </div>

        <!-- Messages stream box -->
        <div id="chatStream" class="flex-grow p-6 overflow-y-auto space-y-4 custom-scrollbar bg-slate-950/20">
            @forelse($messages as $msg)
                <div class="flex {{ $msg->role === 'user' ? 'justify-end' : 'justify-start' }} transition-all duration-300">
                    <div class="max-w-[75%] p-4 rounded-2xl text-xs leading-relaxed relative"
                         :class="{
                             'bg-[#4F6EF7] text-white rounded-br-none shadow-md shadow-[#4F6EF7]/10': '{{ $msg->role }}' === 'user',
                             'bg-[#1A1D26] text-slate-200 rounded-bl-none border border-slate-800': '{{ $msg->role }}' === 'assistant'
                         }">
                        
                        <!-- Role pill badge -->
                        <span class="block text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1"
                              :class="{'text-slate-100': '{{ $msg->role }}' === 'user', 'text-[#4F6EF7]': '{{ $msg->role }}' === 'assistant'}">
                            {{ $msg->role === 'user' ? 'You' : 'AI Study Tutor' }}
                        </span>

                        <span class="font-medium whitespace-pre-line">{{ $msg->message }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 text-slate-500 font-semibold text-xs relative">
                    <span class="text-4xl block mb-3">👋</span>
                    <h4 class="text-white font-extrabold">I am your Study Partner!</h4>
                    <p class="text-slate-500 mt-1 max-w-xs mx-auto">Ask me: "When are my exams?", "How should I structure my Calculus revision?", or request study hacks!</p>
                </div>
            @endforelse

            <!-- Dynamically added messages -->
            <template x-for="item in dynamicMessages" :key="item.id">
                <div class="flex" :class="item.role === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[75%] p-4 rounded-2xl text-xs leading-relaxed relative"
                         :class="item.role === 'user' 
                             ? 'bg-[#4F6EF7] text-white rounded-br-none shadow-md' 
                             : 'bg-[#1A1D26] text-slate-200 rounded-bl-none border border-slate-800'">
                        
                        <span class="block text-[8px] font-black uppercase tracking-widest mb-1"
                              :class="item.role === 'user' ? 'text-slate-100' : 'text-[#4F6EF7]'"
                              x-text="item.role === 'user' ? 'You' : 'AI Study Tutor'"></span>

                        <span class="font-medium whitespace-pre-line" x-text="item.message"></span>
                    </div>
                </div>
            </template>

            <!-- Typing indicator -->
            <div class="flex justify-start" x-show="typing" x-transition>
                <div class="max-w-[75%] p-4 rounded-2xl bg-[#1A1D26] border border-slate-800 rounded-bl-none flex items-center gap-1">
                    <div class="w-2 h-2 bg-slate-500 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-slate-500 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    <div class="w-2 h-2 bg-slate-500 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>

        <!-- Chat Input Footer -->
        <div class="p-4 bg-[#0F1117]/85 border-t border-slate-800 flex items-center gap-3 relative z-10">
            <input type="text" x-model="userInput" @keydown.enter.prevent="sendMessage()" placeholder="Formulate your query here..." 
                   class="flex-grow bg-[#161922] border border-slate-800 focus:border-[#4F6EF7] focus:ring-1 focus:ring-[#4F6EF7] rounded-xl px-4 py-3.5 text-xs text-slate-200 transition focus:outline-none"
                   :disabled="typing">
            
            <button type="button" @click="sendMessage()" :disabled="typing || !userInput.trim()"
                    class="h-11 px-5 bg-[#4F6EF7] hover:bg-[#4F6EF7]/90 text-white rounded-xl shadow-md transition disabled:opacity-50 flex items-center justify-center cursor-pointer">
                <span>Send</span>
            </button>
        </div>

    </div>

</div>

<script>
    function chatbotEngine() {
        return {
            userInput: '',
            typing: false,
            dynamicMessages: [],
            msgIdCounter: 1,

            scrollToBottom() {
                setTimeout(() => {
                    const stream = document.getElementById('chatStream');
                    stream.scrollTop = stream.scrollHeight;
                }, 80);
            },

            sendMessage() {
                if (!this.userInput.trim() || this.typing) return;

                const text = this.userInput;
                this.userInput = '';

                // Append user message bubble dynamically
                this.dynamicMessages.push({
                    id: 'user-' + this.msgIdCounter++,
                    role: 'user',
                    message: text
                });
                
                this.typing = true;
                this.scrollToBottom();

                // Post prompt to controller
                fetch('{{ route("chatbot.message") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: text })
                })
                .then(r => r.json())
                .then(data => {
                    this.typing = false;
                    
                    // Append assistant response dynamically
                    this.dynamicMessages.push({
                        id: 'assistant-' + this.msgIdCounter++,
                        role: 'assistant',
                        message: data.assistant_response
                    });

                    this.scrollToBottom();
                })
                .catch(e => {
                    this.typing = false;
                    this.dynamicMessages.push({
                        id: 'error-' + this.msgIdCounter++,
                        role: 'assistant',
                        message: "Tutor Connection timeout. Let's make sure our local configurations are synced."
                    });
                    this.scrollToBottom();
                });
            }
        }
    }
</script>
@endsection
