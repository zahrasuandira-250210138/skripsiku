
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - SkripsiKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-purple-50 flex items-center justify-center p-6">
    <div class="text-center max-w-lg bg-white p-10 rounded-3xl shadow-lg">
        <h1 class="text-8xl font-bold text-purple-600">404</h1>

        <h2 class="text-2xl font-bold text-gray-800 mt-4">
            Halaman Tidak Ditemukan!
        </h2>

        <p class="text-gray-500 mt-3">
            Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.
        </p>

        <a href="{{ route('dashboard') }}"
           class="inline-block mt-7 px-6 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>