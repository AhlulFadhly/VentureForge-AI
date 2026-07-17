<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-[28px] font-bold text-white tracking-tight">Reset password</h2>
        <p class="mt-3 text-sm text-mb-text-muted">
            Enter your email and we will send you a reset link.
        </p>
    </div>

    <x-auth-session-status class="mb-4 text-[#35D07F]" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required autofocus
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-5 py-3.5 bg-white text-black rounded-full text-sm font-semibold hover:bg-gray-200 transition-colors cursor-pointer">
                Send reset link
            </button>
        </div>
    </form>

    <div class="mt-8 text-center">
        <a href="{{ route('login') }}" class="text-sm font-medium text-mb-text-muted hover:text-white transition-colors">
            &larr; Back to login
        </a>
    </div>
</x-guest-layout>