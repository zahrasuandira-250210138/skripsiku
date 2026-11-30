<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan - SkripsiKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f3ff;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 3px 12px #ddd;
        }

        h1 {
            color: #5145b8;
            margin-bottom: 25px;
        }

        h2 {
            color: #5145b8;
            margin-bottom: 20px;
            font-size: 21px;
        }

        .detail {
            margin-bottom: 20px;
        }

        .detail label {
            display: block;
            color: #777;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .detail p {
            background: #f5f3ff;
            padding: 13px;
            border-radius: 9px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .status.disetujui {
            background: #d1fae5;
            color: #065f46;
        }

        .status.ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .section {
            border-top: 1px solid #eee;
            margin-top: 30px;
            padding-top: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
        }

        select:focus,
        textarea:focus {
            border-color: #6c5ce7;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .btn {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
            margin-top: 10px;
        }

        .btn:hover {
            background: #5145b8;
        }

        .btn-simpan {
            background: #5145b8;
        }

        .btn-simpan:hover {
            background: #40349c;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            padding-left: 20px;
        }

        /* Tampilan riwayat status */
        .riwayat-item {
            background: #f5f3ff;
            border-left: 4px solid #6c5ce7;
            padding: 16px;
            border-radius: 9px;
            margin-bottom: 15px;
        }

        .riwayat-item p {
            margin-bottom: 9px;
            line-height: 1.5;
        }

        .riwayat-item small {
            color: #777;
        }

        .status-lama {
            color: #856404;
            font-weight: bold;
        }

        .status-baru {
            color: #5145b8;
            font-weight: bold;
        }

        .kosong {
            background: #f5f3ff;
            padding: 15px;
            border-radius: 9px;
            color: #777;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 22px;
                margin: 15px auto;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>📄 Detail Pengajuan Skripsi</h1>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi mahasiswa --}}
        <div class="detail">
            <label>Nama Mahasiswa</label>
            <p>{{ $pengajuan->nama_mahasiswa }}</p>
        </div>

        <div class="detail">
            <label>NIM</label>
            <p>{{ $pengajuan->nim }}</p>
        </div>

        <div class="detail">
            <label>Judul Skripsi</label>
            <p>{{ $pengajuan->judul }}</p>
        </div>

        <div class="detail">
            <label>Deskripsi Penelitian</label>
            <p>{{ $pengajuan->deskripsi }}</p>
        </div>

        <div class="detail">
            <label>Status Pengajuan</label>

            <span class="status
                {{ $pengajuan->status == 'Disetujui' ? 'disetujui' : '' }}
                {{ $pengajuan->status == 'Ditolak' ? 'ditolak' : '' }}">
                {{ $pengajuan->status }}
            </span>
        </div>

        <div class="detail">
            <label>Catatan Dosen</label>
            <p>{{ $pengajuan->catatan_dosen ?? 'Belum ada catatan dari dosen.' }}</p>
        </div>

        {{-- Riwayat perubahan status --}}
        <div class="section">

            <h2>📚 Riwayat Perubahan Status</h2>

            @forelse ($pengajuan->riwayatStatuses->sortByDesc('created_at') as $riwayat)

                <div class="riwayat-item">

                    <p>
                        <strong>Status Sebelumnya:</strong>
                        <span class="status-lama">
                            {{ $riwayat->status_sebelumnya ?? 'Belum ada status sebelumnya' }}
                        </span>
                    </p>

                    <p>
                        <strong>Status Baru:</strong>
                        <span class="status-baru">
                            {{ $riwayat->status_baru }}
                        </span>
                    </p>

                    <p>
                        <strong>Catatan Dosen:</strong><br>
                        {{ $riwayat->catatan_dosen ?? 'Tidak ada catatan.' }}
                    </p>

                    <small>
                        📅 {{ $riwayat->created_at->format('d-m-Y H:i') }}
                    </small>

                </div>

            @empty

                <div class="kosong">
                    Belum ada riwayat perubahan status pengajuan.
                </div>

            @endforelse

        </div>

        {{-- Form perubahan status khusus dosen --}}
        @if (auth()->user()->role === 'dosen')

            <div class="section">

                <h2>📝 Persetujuan Pengajuan</h2>

                <form action="{{ route('pengajuan.updateStatus', $pengajuan->id) }}" method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="status">Status Pengajuan</label>

                        <select name="status" id="status" required>
                            <option value="Menunggu"
                                {{ old('status', $pengajuan->status) == 'Menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="Disetujui"
                                {{ old('status', $pengajuan->status) == 'Disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="Ditolak"
                                {{ old('status', $pengajuan->status) == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="catatan_dosen">Catatan Dosen</label>

                        <textarea
                            name="catatan_dosen"
                            id="catatan_dosen"
                            placeholder="Masukkan catatan atau alasan persetujuan/penolakan..."
                        >{{ old('catatan_dosen', $pengajuan->catatan_dosen) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-simpan">
                        Simpan Perubahan
                    </button>

                </form>

            </div>

        @endif

        <a href="{{ route('pengajuan.index') }}" class="btn">
            ← Kembali ke Dashboard
        </a>

    </div>

</body>
</html>
