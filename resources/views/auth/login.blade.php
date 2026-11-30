<x-guest-layout>

    <div style="
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 16px;
        background: linear-gradient(135deg, #ede9fe, #f5f3ff, #dbeafe);
    ">

        <div style="
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(79, 70, 229, 0.15);
        ">

            <!-- Header -->
            <div style="text-align: center; margin-bottom: 30px;">

                <div style="
                    width: 65px;
                    height: 65px;
                    background: #ede9fe;
                    border-radius: 18px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 15px;
                    font-size: 32px;
                ">
                    🎓
                </div>

                <h1 style="
                    font-size: 30px;
                    font-weight: 800;
                    color: #5145b8;
                    letter-spacing: 0.5px;
                ">
                    SkripsiKu
                </h1>

                <p style="
                    color: #777;
                    font-size: 14px;
                    margin-top: 7px;
                ">
                    Sistem Pengajuan Judul Skripsi
                </p>

            </div>

            <!-- Judul Login -->
            <div style="text-align: center; margin-bottom: 25px;">

                <h2 style="
                    font-size: 22px;
                    font-weight: 700;
                    color: #292544;
                ">
                    Selamat Datang!
                </h2>

                <p style="
                    color: #888;
                    font-size: 14px;
                    margin-top: 7px;
                ">
                    Silakan masuk untuk melanjutkan
                </p>

            </div>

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
                    <label for="role" style="
                        display: block;
                        font-size: 14px;
                        font-weight: 600;
                        color: #444;
                        margin-bottom: 8px;
                    ">
                        Masuk sebagai
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        style="
                            width: 100%;
                            padding: 12px;
                            border: 1px solid #ddd;
                            border-radius: 9px;
                            background: white;
                            color: #444;
                            outline: none;
                            font-size: 14px;
                        "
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
                <div style="margin-top: 20px;">

                    <label for="email" style="
                        display: block;
                        font-size: 14px;
                        font-weight: 600;
                        color: #444;
                        margin-bottom: 8px;
                    ">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan email"
                        style="
                            width: 100%;
                            padding: 12px;
                            border: 1px solid #ddd;
                            border-radius: 9px;
                            font-size: 14px;
                            outline: none;
                        "
                    >

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                </div>

                <!-- Password -->
                <div style="margin-top: 18px;">

                    <label for="password" style="
                        display: block;
                        font-size: 14px;
                        font-weight: 600;
                        color: #444;
                        margin-bottom: 8px;
                    ">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        style="
                            width: 100%;
                            padding: 12px;
                            border: 1px solid #ddd;
                            border-radius: 9px;
                            font-size: 14px;
                            outline: none;
                        "
                    >

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                </div>

                <!-- Remember Me -->
                <div style="margin-top: 18px;">

                    <label for="remember_me" style="
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        cursor: pointer;
                    ">

                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            value="1"
                            style="
                                width: 16px;
                                height: 16px;
                                accent-color: #6c5ce7;
                            "
                        >

                        <span style="
                            font-size: 13px;
                            color: #666;
                        ">
                            Ingat saya
                        </span>

                    </label>

                </div>

                <!-- Tombol Login -->
                <div style="margin-top: 27px;">

                    <button
                        type="submit"
                        style="
                            display: block;
                            width: 100%;
                            padding: 14px;
                            background: #6c5ce7;
                            color: white;
                            border: none;
                            border-radius: 10px;
                            font-size: 15px;
                            font-weight: 700;
                            cursor: pointer;
                            letter-spacing: 0.5px;
                        "
                    >
                        MASUK KE AKUN
                    </button>

                </div>

                <!-- Link Registrasi -->
                <div style="
                    text-align: center;
                    margin-top: 25px;
                    font-size: 13px;
                    color: #777;
                ">

                    Belum punya akun?

                    <a
                        href="{{ route('register') }}"
                        style="
                            color: #6c5ce7;
                            font-weight: 700;
                            text-decoration: none;
                        "
                    >
                        Daftar sebagai mahasiswa
                    </a>

                </div>

            </form>

            <!-- Footer -->
            <div style="
                text-align: center;
                margin-top: 30px;
                padding-top: 18px;
                border-top: 1px solid #eee;
                color: #aaa;
                font-size: 11px;
            ">
                © {{ date('Y') }} SkripsiKu. All Rights Reserved.
            </div>

        </div>

    </div>

</x-guest-layout>