php
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-indigo-700">
                    SkripsiKu
                </h1>
                <p class="text-gray-500 mt-2">
                    Sistem Pengajuan Judul Skripsi
                </p>
            </div>

            <h2 class="text-xl font-semibold text-gray-800 text-center">
                Selamat Datang
            </h2>

            <p class="text-sm text-gray-500 text-center mt-2 mb-6">
                Silakan masuk ke akun Anda
            </p>

            <!-- Pesan Status -->
            <x-auth-session-status
                class="mb-4"
                :status="session('status')"
            />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Pilihan Role -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                        Masuk sebagai
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="mahasiswa" {{ old('role', 'mahasiswa') == 'mahasiswa' ? 'selected' : '' }}>
                            Mahasiswa
                        </option>

                        <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>
                            Dosen
                        </option>

                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>

                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                <!-- Email -->
                <div class="mt-5">
                    <x-input-label for="email" value="Email" />

                    <x-text-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan email"
                    />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" value="Password" />

                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                    />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >

                        <span class="ms-2 text-sm text-gray-600">
                            Ingat saya
                        </span>
                    </label>
                </div>

                <!-- Tombol Login -->
<div style="display: block; width: 100%; margin-top: 28px;">
    <button
        type="submit"
        style="
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            cursor: pointer;
        "
    >
        MASUK KE AKUN
    </button>
</div>

                <!-- Link Registrasi -->
                <div class="text-center mt-6 text-sm text-gray-600">
                    Belum punya akun?

                    <a
                        href="{{ route('register') }}"
                        class="text-indigo-600 font-semibold hover:underline"
                    >
                        Daftar sebagai mahasiswa
                    </a>
                </div>

            </form>

        </div>
    </div>
</x-guest-layout>