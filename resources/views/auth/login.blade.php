<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-[28px] font-bold text-white tracking-tight">Welcome back</h2>
    </div>

    <button type="button" class="w-full flex items-center justify-center px-4 py-3 border border-[#333333] rounded-full text-sm font-medium text-white hover:bg-[#1A1A1A] transition-colors mb-6 cursor-pointer">
        <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.15v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.15C1.43 8.55 1 10.22 1 12s.43 3.45 1.15 4.93l3.69-2.84z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.15 7.07l3.69 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
        </svg>
        Continue with Google
    </button>

    <div class="relative mb-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-[#333333]"></div>
        </div>
        <div class="relative flex justify-center text-xs">
            <span class="px-4 bg-[#111111] text-mb-text-muted">or</span>
        </div>
    </div>

    <x-auth-session-status class="mb-4 text-[#35D07F]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required autofocus autocomplete="username"
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div>
            <input id="password" type="password" name="password" placeholder="Password" required autocomplete="current-password"
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#FF5A5F]" />
            
            @if (Route::has('password.request'))
                <div class="text-right mt-2 mr-2">
                    <a class="text-xs text-mb-text-muted hover:text-white transition-colors" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                </div>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-5 py-3.5 bg-white text-black rounded-full text-sm font-semibold hover:bg-gray-200 transition-colors cursor-pointer">
                Continue
            </button>
        </div>
    </form>

    <p class="mt-6 text-center text-[11px] text-mb-text-muted leading-relaxed">
        By continuing, you agree to VentureForge's <a href="#" class="underline hover:text-white">Terms of Service</a> and <a href="#" class="underline hover:text-white">Privacy Policy</a>.
    </p>

    <div class="mt-6 text-center">
        <a href="{{ route('register') }}" class="text-sm font-medium text-mb-text-muted hover:text-white transition-colors">
            Don't have an account? Sign up
        </a>
    </div>
</x-guest-layout>