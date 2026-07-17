<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-2.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VentureForge') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-white selection:bg-white selection:text-black">
    <div class="flex min-h-screen w-full bg-[#111111]">
        
        <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:w-1/2 lg:flex-none lg:px-20 xl:px-24">
            <div class="mx-auto w-full max-w-sm">
                <div class="flex justify-center mb-10">
                    <a href="/">
                        <img src="{{ asset('logo.svg') }}" alt="Logo" class="h-8 w-auto">
                    </a>
                </div>
                
                {{ $slot }}
            </div>
        </div>

        <div class="hidden lg:block lg:w-1/2 relative bg-[#1A1A1A] overflow-hidden border-l border-mb-action-hover">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop');"></div>
            <div class="absolute inset-0 bg-black/10"></div>
        </div>
        
    </div>
</body>
</html>