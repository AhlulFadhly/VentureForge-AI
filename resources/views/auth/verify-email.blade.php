<x-guest-layout>
    <div class="text-center mb-8">
        <div class="mx-auto w-16 h-16 rounded-full bg-[#4F8DFF]/10 flex items-center justify-center border border-[#4F8DFF]/20 mb-6">
            <svg class="w-8 h-8 text-[#4F8DFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-white mb-2">Verify Your Email</h2>
        <p class="text-[#A8A8B3] text-sm font-light leading-relaxed">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-sm text-[#35D07F] text-center bg-[#35D07F]/10 py-3 rounded-full border border-[#35D07F]/20">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="flex flex-col items-center justify-center space-y-4 pt-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full">
            @csrf
            <button type="submit" class="group w-full flex items-center justify-center px-8 py-3.5 bg-white/6 border border-white/8 rounded-full hover:bg-white/12 hover:-translate-y-0.5 hover:shadow-[0_10px_40px_rgba(0,0,0,0.45)] transition-all duration-300 ease-out">
                <span class="font-medium text-white text-base">{{ __('Resend Verification Email') }}</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full text-center mt-2">
            @csrf
            <button type="submit" class="text-sm font-medium text-[#6F7282] hover:text-[#FF5A5F] transition-colors focus:outline-none">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>