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

            <div class="mb-6">
                <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">New Password</h2>
                <p class="text-xs font-bold text-slate-550 dark:text-slate-400 mt-2 leading-relaxed">
                    Set a new secure password for your Accentra account.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                        Email Address
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                            ✉
                        </div>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email', $request->email) }}" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500 font-bold" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                        New Password
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                            🔒
                        </div>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               required 
                               autocomplete="new-password" 
                               class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                               placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500 font-bold" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                        Confirm New Password
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-550 text-xs font-bold">
                            🔒
                        </div>
                        <input id="password_confirmation" 
                               type="password" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password" 
                               class="block w-full pl-9 pr-4 py-2.5 bg-white dark:bg-black/40 border border-black/10 dark:border-white/10 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#FF7A00]/20 focus:border-[#FF7A00] text-sm text-slate-800 dark:text-white transition duration-200" 
                               placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-500 font-bold" />
                </div>

                <!-- Submit action -->
                <div class="pt-4">
                    <button type="submit" 
                            class="w-full py-3.5 px-4 bg-black dark:bg-white text-white dark:text-black font-extrabold text-xs uppercase tracking-widest rounded-xl hover:bg-slate-850 dark:hover:bg-slate-100 transition active:scale-[0.98] shadow-lg hover:shadow-black/5 dark:hover:shadow-white/5 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Reset Password</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
