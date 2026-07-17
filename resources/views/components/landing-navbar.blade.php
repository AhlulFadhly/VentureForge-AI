<nav class="fixed top-4 left-1/2 -translate-x-1/2 z-50
    w-[92%] max-w-2xl
    h-15
    px-5
    flex items-center justify-between
    bg-[rgba(237,237,237,0.64)]
    backdrop-blur-[48px]
    rounded-full border border-white/50 shadow-sm">

    <!-- Logo -->
    <div class="flex items-center">
        <a href="/" class="flex items-center hover:opacity-70 transition-opacity">
            <img src="{{ asset('logo.svg') }}" alt="VentureForge Logo"
                class="h-7 w-auto object-contain">
        </a>
    </div>

    <!-- Menu -->
    <div class="flex items-center gap-6 md:gap-8">

        <!-- Disembunyikan di HP (hidden md:block) agar tidak kepanjangan -->
        <a href="#how-it-works" class="hidden md:block text-sm font-medium text-[#111111] hover:opacity-70 transition-opacity">
            How it Works
        </a>

        <a href="#features" class="hidden md:block text-sm font-medium text-[#111111] hover:opacity-70 transition-opacity">
            Features
        </a>

        @auth
            <a href="{{ route('startup.index') }}"
                class="h-10 md:h-11 px-5 md:px-6 flex items-center justify-center
                bg-[#111111] text-white rounded-full
                text-sm font-semibold hover:bg-black/80 transition-colors">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}"
                class="h-10 md:h-11 px-5 md:px-6 flex items-center justify-center
                bg-[#111111] text-white rounded-full
                text-sm font-semibold hover:bg-black/80 transition-colors">
                Log in
            </a>
        @endauth

    </div>

</nav>