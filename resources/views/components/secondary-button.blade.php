<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-white border border-[#E4E4E7] rounded-full text-sm font-semibold text-[#111111] hover:bg-[#F4F4F5] transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#E4E4E7] disabled:opacity-50']) }}>
    {{ $slot }}
</button>