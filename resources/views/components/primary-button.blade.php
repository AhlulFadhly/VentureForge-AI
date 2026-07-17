<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-[#111111] rounded-full text-sm font-semibold text-white hover:bg-[#27272A] transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#111111] disabled:opacity-50']) }}>
    {{ $slot }}
</button>