<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkripsiKu - Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f3ff;
            color: #333;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #6c5ce7;
            color: white;
            padding: 30px 20px;
            position: fixed;
        }

        .sidebar h2 {
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #8e80f5;
        }

        .logout {
            width: 100%;
            padding: 13px;
            margin-top: 15px;
            background: #5145b8;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            text-align: left;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #5145b8;
        }

        .role {
            background: #e8e3ff;
            color: #5145b8;
            padding: 9px 16px;
            border-radius: 20px;
            font-weight: bold;
        }

        .welcome {
            background: linear-gradient(120deg, #8e80f5, #74b9ff);
            color: white;
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px #ddd;
        }

        .card h3 {
            color: #777;
            font-size: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #6c5ce7;
            margin-top: 12px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            overflow-x: auto;
        }

        .content h2 {
            margin-bottom: 15px;
            color: #5145b8;
        }

        .btn {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            margin-top: 15px;
        }

        .btn:hover {
            background: #5145b8;
        }

        .btn-detail, .btn-edit, .btn-delete {
            display: inline-block;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            margin: 2px;
        }

        .btn-detail {
            background: #74b9ff;
        }

        .btn-edit {
            background: #6c5ce7;
        }

        .btn-delete {
            background: #ef4444;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 850px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f3ff;
            color: #5145b8;
        }

        .status {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @php
        $user = auth()->user();

        $isAdmin = $user->role === 'admin';
        $isDosen = $user->role === 'dosen';
        $isMahasiswa = $user->role === 'mahasiswa';
    @endphp

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🎓 SkripsiKu</h2>

        <a href="{{ route('pengajuan.index') }}" class="active">
            🏠 Dashboard
        </a>

        @if($isMahasiswa)
            <a href="{{ route('pengajuan.create') }}">
                📝 Pengajuan Judul
            </a>
        @endif

        <a href="{{ route('pengajuan.index') }}">
            📚
            @if($isAdmin)
                Data Pengajuan
            @elseif($isDosen)
                Pengajuan Mahasiswa
            @else
                Riwayat Pengajuan
            @endif
        </a>

        @if($isAdmin)
            <a href="{{ route('admin.dosen.index') }}">
                👨‍🏫 Kelola Dosen
            </a>
        @endif

        <a href="{{ route('profile.edit') }}">
            👤 Profil Akun
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout">
                🚪 Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main">

        <!-- Header -->
        <div class="header">
            <h1>
                @if($isAdmin)
                    Dashboard Admin
                @elseif($isDosen)
                    Dashboard Dosen
                @else
                    Dashboard Mahasiswa
                @endif
            </h1>

            <span class="role">
                @if($isAdmin)
                    Admin
                @elseif($isDosen)
                    Dosen
                @else
                    Mahasiswa
                @endif
            </span>
        </div>

        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Welcome -->
        <div class="welcome">
            <h2>Selamat Datang, {{ $user->name }}! 👋</h2>

            @if($isAdmin)
                <p>
                    Selamat datang di panel Administrator SkripsiKu.
                    Kelola pengguna dan pantau aktivitas sistem.
                </p>
            @elseif($isDosen)
                <p>
                    Kelola dan periksa pengajuan judul skripsi
                    mahasiswa melalui sistem SkripsiKu.
                </p>
            @else
                <p>
                    Kelola pengajuan judul skripsimu dengan mudah
                    melalui sistem SkripsiKu.
                </p>
            @endif
        </div>

        <!-- Statistik -->
        <div class="cards">

            <div class="card">
                <h3>Total Pengajuan</h3>
                <p>{{ $pengajuans->count() }}</p>
            </div>

            <div class="card">
                <h3>Menunggu Persetujuan</h3>
                <p>
                    {{ $pengajuans->where('status', 'Menunggu')->count() }}
                </p>
            </div>

            <div class="card">
                <h3>Judul Disetujui</h3>
                <p>
                    {{ $pengajuans->where('status', 'Disetujui')->count() }}
                </p>
            </div>

        </div>

        <!-- Informasi Berdasarkan Role -->
        @if($isAdmin)

            <div class="content">
                <h2>Panel Administrator</h2>

                <p>
                    Anda login sebagai Administrator.
                    Melalui dashboard ini, Anda dapat memantau
                    data pengajuan skripsi dalam sistem SkripsiKu.
                </p>

                <a href="{{ route('admin.dosen.index') }}" class="btn">
                    👨‍🏫 Kelola Akun Dosen
                </a>
            </div>

        @elseif($isDosen)

            <div class="content">
                <h2>Pengelolaan Pengajuan Mahasiswa</h2>

                <p>
                    Periksa daftar pengajuan judul skripsi mahasiswa
                    dan berikan keputusan persetujuan atau penolakan.
                </p>
            </div>

        @else

            <div class="content">
                <h2>Mulai Pengajuan Skripsi</h2>

                <p>
                    Silakan ajukan judul skripsi yang ingin kamu teliti.
                    Dosen akan memeriksa dan memberikan keputusan
                    atas pengajuanmu.
                </p>

                <a href="{{ route('pengajuan.create') }}" class="btn">
                    + Ajukan Judul
                </a>
            </div>

        @endif

        <!-- Tabel Pengajuan -->
        <div class="content">

            @if($isAdmin)
                <h2>Data Pengajuan Skripsi</h2>
            @elseif($isDosen)
                <h2>Daftar Seluruh Pengajuan Mahasiswa</h2>
            @else
                <h2>Riwayat Pengajuan Judul</h2>
            @endif

            @if($pengajuans->count() > 0)

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Judul Skripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pengajuans as $index => $pengajuan)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $pengajuan->nama_mahasiswa }}</td>

                                <td>{{ $pengajuan->nim }}</td>

                                <td>{{ $pengajuan->judul }}</td>

                                <td>
                                    <span class="status">
                                        {{ $pengajuan->status }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('pengajuan.show', $pengajuan->id) }}"
                                        class="btn-detail">
                                        Detail
                                    </a>

                                    @if($isMahasiswa && $pengajuan->status === 'Menunggu')

                                        <a
                                            href="{{ route('pengajuan.edit', $pengajuan->id) }}"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('pengajuan.destroy', $pengajuan->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengajuan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <p>Belum ada pengajuan judul skripsi.</p>

            @endif

        </div>

    </div>

</body>
</html>