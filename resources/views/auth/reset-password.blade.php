<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-[28px] font-bold text-white tracking-tight">New password</h2>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" placeholder="Email address" required autofocus autocomplete="username"
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div>
            <input id="password" type="password" name="password" placeholder="New password" required autocomplete="new-password"
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm new password" required autocomplete="new-password"
                class="w-full px-5 py-3.5 bg-[#1F1F1F] border border-transparent rounded-full text-white placeholder-mb-text-muted focus:border-mb-border focus:ring-1 focus:ring-mb-border transition-all text-sm outline-none">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-5 py-3.5 bg-white text-black rounded-full text-sm font-semibold hover:bg-gray-200 transition-colors cursor-pointer">
                Reset Password
            </button>
        </div>
    </form>
</x-guest-layout>