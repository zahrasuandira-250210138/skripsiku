<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SkripsiKu') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10"
         style="background: linear-gradient(135deg, #ede9fe, #f5f3ff, #dbeafe);">

        <div class="w-full sm:max-w-md">

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden px-6 py-4">
                {{ $slot }}
            </div>

        </div>

    </div>

</body>
</html>