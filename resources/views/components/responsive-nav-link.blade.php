@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-4 pe-4 py-3 border-l-4 border-[#4F8DFF] text-start text-base font-medium text-mb-text-muted bg-white/5 focus:outline-none transition-all duration-250'
            : 'block w-full ps-4 pe-4 py-3 border-l-4 border-transparent text-start text-base font-medium text-black hover:text-white hover:bg-white/5 hover:border-white/10 focus:outline-none transition-all duration-250';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>