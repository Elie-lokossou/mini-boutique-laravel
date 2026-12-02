<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" style="background:#f4f6fb;">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8" style="background:#f4f6fb;">
            <div style="text-align:center; margin-bottom:18px;">
                <a href="/" style="color:#0B2447; text-decoration:none; font-weight:700; font-size:24px;">Mini-Boutique</a>
                <div style="color:#5b6472; font-size:13px; margin-top:4px;">Espace administrateur</div>
            </div>

            <div class="w-full bg-white shadow-md overflow-hidden" style="max-width:430px; border-radius:12px; padding:28px 24px;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
