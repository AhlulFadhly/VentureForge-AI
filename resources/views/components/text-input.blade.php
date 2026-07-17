@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full bg-white border border-mb-border text-mb-text-main rounded-full px-5 py-3 focus:border-black focus:ring-1 focus:ring-black outline-none transition-colors duration-200 placeholder-mb-text-light disabled:bg-mb-surface disabled:text-mb-text-muted']) }}>