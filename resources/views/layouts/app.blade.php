<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SkripsiKu</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">

        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div id="notification"
                 class="fixed top-5 right-5 z-50 max-w-sm w-full bg-white border-l-4 border-green-500 rounded-xl shadow-lg p-4 flex items-start gap-3">
                <span class="text-green-500 text-xl">✓</span>
                <div class="flex-1">
                    <p class="font-bold text-gray-800">Berhasil!</p>
                    <p class="text-sm text-gray-600">
                        {{ session('success') }}
                    </p>
                </div>
                <button onclick="closeNotification()"
                        class="text-gray-400 hover:text-gray-700">
                    ✕
                </button>
            </div>
        @endif

        {{-- Notifikasi gagal --}}
        @if (session('error'))
            <div id="notification"
                 class="fixed top-5 right-5 z-50 max-w-sm w-full bg-white border-l-4 border-red-500 rounded-xl shadow-lg p-4 flex items-start gap-3">
                <span class="text-red-500 text-xl">!</span>
                <div class="flex-1">
                    <p class="font-bold text-gray-800">Gagal!</p>
                    <p class="text-sm text-gray-600">
                        {{ session('error') }}
                    </p>
                </div>
                <button onclick="closeNotification()"
                        class="text-gray-400 hover:text-gray-700">
                    ✕
                </button>
            </div>
        @endif

        <main>
            {{ $slot }}
        </main>

    </div>

    <script>
        function closeNotification() {
            const notification = document.getElementById('notification');
            if (notification) {
                notification.remove();
            }
        }

        setTimeout(() => {
            closeNotification();
        }, 4000);
    </script>
</body>
</html>