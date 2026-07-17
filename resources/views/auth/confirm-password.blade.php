<x-guest-layout>
    <div class="text-center mb-8">
        <div class="mx-auto w-16 h-16 rounded-full bg-[#F7C948]/10 flex items-center justify-center border border-[#F7C948]/20 mb-6">
            <svg class="w-8 h-8 text-[#F7C948]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-white mb-2">Security Confirmation</h2>
        <p class="text-[#A8A8B3] text-sm font-light leading-relaxed">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-[#A8A8B3] ml-2 mb-2">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full bg-white/2 border border-white/8 text-white rounded-full px-5 py-3 focus:bg-white/5 focus:border-[#4F8DFF] focus:ring-1 focus:ring-[#4F8DFF] outline-none transition-all duration-300" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#FF5A5F]" />
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="group w-full flex items-center justify-center px-8 py-3.5 bg-white/6 border border-white/8 rounded-full hover:bg-white/12 hover:-translate-y-0.5 hover:shadow-[0_10px_40px_rgba(0,0,0,0.45)] transition-all duration-300 ease-out">
                <span class="font-medium text-white text-base">{{ __('Confirm') }}</span>
            </button>
        </div>
    </form>
</x-guest-layout>