@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-mb-text-main mb-1.5 ml-2']) }}>
    {{ $value ?? $slot }}
</label>