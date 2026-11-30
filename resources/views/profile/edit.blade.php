<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Pengaturan Profil
                </h1>
                <p class="text-gray-500 mt-2">
                    Kelola informasi akun dan keamanan akun SkripsiKu.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8 mb-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                        <span class="text-2xl">👤</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            Informasi Profil
                        </h2>
                        <p class="text-sm text-gray-500">
                            Perbarui nama dan alamat email akun.
                        </p>
                    </div>
                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8 mb-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            Keamanan Akun
                        </h2>
                        <p class="text-sm text-gray-500">
                            Ubah password untuk menjaga keamanan akun.
                        </p>
                    </div>
                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-5 sm:p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center">
                        <span class="text-2xl">⚠️</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-red-600">
                            Hapus Akun
                        </h2>
                        <p class="text-sm text-gray-500">
                            Hapus akun secara permanen jika sudah tidak digunakan.
                        </p>
                    </div>
                </div>

                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('pengajuan.index') }}"
                   class="inline-flex items-center px-5 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
