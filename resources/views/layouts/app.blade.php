<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VentureForge') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-2.svg') }}">
</head>
<body class="font-sans antialiased bg-white text-[#111111]">

    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white  pt-24 pb-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="">
            {{ $slot }}
        </main>
    </div>
    @include('components.landing-footer')
</body>
</html>