<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VentureForge AI - Transform Ideas into Ventures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-vf-bg text-vf-primary font-sans antialiased selection:bg-vf-accent selection:text-white">
    
    <x-landing-navbar />

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <x-landing-footer />

</body>
</html>