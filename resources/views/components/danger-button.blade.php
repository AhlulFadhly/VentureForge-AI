<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-[#E5484D] border border-transparent rounded-full text-sm font-semibold text-white hover:bg-[#C93B40] focus:outline-none focus:ring-2 focus:ring-[#E5484D] focus:ring-offset-2 transition-colors duration-200 cursor-pointer active:scale-95']) }}>
    {{ $slot }}
</button>