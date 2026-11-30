<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen - SkripsiKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f6fa;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        h1 {
            color: #252b48;
            margin-bottom: 10px;
        }

        p {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #4f46e5;
        }

        .btn-back {
            background: #64748b;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Akun Dosen</h1>
    <p>Masukkan data dosen yang akan didaftarkan.</p>

    <form action="{{ route('admin.dosen.store') }}" method="POST">
        @csrf

        <label>Nama Dosen</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama dosen"
            required
        >
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="contoh@email.com"
            required
        >
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
            required
        >
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-save">
            Simpan Dosen
        </button>

        <a href="{{ route('admin.dosen.index') }}" class="btn btn-back">
            Kembali
        </a>
    </form>

</div>

</body>
</html>