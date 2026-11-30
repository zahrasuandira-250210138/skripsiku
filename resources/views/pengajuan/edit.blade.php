<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengajuan - SkripsiKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f3ff;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(120deg, #7057e8, #68b5f5);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .header a {
            color: white;
            text-decoration: none;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px #00000010;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            padding: 13px 25px;
            border: none;
            border-radius: 9px;
            background: #7057e8;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #5941c7;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .cancel {
            display: inline-block;
            margin-left: 10px;
            color: #7057e8;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <a href="{{ route('pengajuan.show', $pengajuan->id) }}">
            ← Kembali ke Detail
        </a>
        <h1>✏️ Edit Pengajuan Judul</h1>
        <p>Perbarui informasi pengajuan judul skripsi kamu.</p>
    </div>

    <div class="form-card">
        <h2>Formulir Edit Pengajuan</h2>

        @if($errors->any())
            @foreach($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa"
                value="{{ old('nama_mahasiswa', $pengajuan->nama_mahasiswa) }}"
                required>

            <label>NIM</label>
            <input type="text" name="nim"
                value="{{ old('nim', $pengajuan->nim) }}"
                required>

            <label>Judul Skripsi</label>
            <input type="text" name="judul"
                value="{{ old('judul', $pengajuan->judul) }}"
                required>

            <label>Deskripsi Penelitian</label>
            <textarea name="deskripsi" required>{{ old('deskripsi', $pengajuan->deskripsi) }}</textarea>

            <button type="submit">Simpan Perubahan</button>

            <a class="cancel"
                href="{{ route('pengajuan.show', $pengajuan->id) }}">
                Batal
            </a>
        </form>
    </div>

</div>
</body>
</html>
