<x-guest-layout>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        }
        .dark .glass-card {
            background: rgba(12, 12, 14, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 40px -15px rgba(0,0,0,0.4);
        }
    </style>

    <div class="w-full max-w-md mx-auto">
        <div class="glass-card rounded-3xl p-8 sm:p-10 shadow-2xl relative overflow-hidden">
            <!-- Glowing accent line -->
            <div class="absolute top-0 left-0 w-full h-[3px] bg-gradient-to-r from-[#FF7A00] to-orange-400"></div>

            <div class="mb-6 text-center space-y-4">
                <div class="w-16 h-16 bg-[#FF7A00]/10 border border-[#FF7A00]/25 rounded-full flex items-center justify-center text-2xl mx-auto">
                    ✉️
                </div>
                <div>
                    <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">Verify Email</h2>
                    <p class="text-xs font-bold text-slate-550 dark:text-slate-400 mt-2 leading-relaxed">
                        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?
                    </p>
                </div>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 p-4 rounded-xl border border-emerald-250 bg-emerald-50/10 text-emerald-500 text-xs font-bold text-center">
                    {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                </div>
            @endif

            <div class="space-y-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" 
                            class="w-full py-3.5 px-4 bg-[#FF7A00] hover:bg-orange-600 text-white font-extrabold text-xs uppercase tracking-widest rounded-xl transition active:scale-[0.98] shadow-lg shadow-orange-500/10 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Resend Verification Email</span>
                        <span>&rarr;</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="text-center pt-2">
                    @csrf
                    <button type="submit" class="text-xs font-extrabold text-slate-550 hover:text-[#FF7A00] dark:text-slate-450 dark:hover:text-[#FF7A00] transition underline cursor-pointer">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
