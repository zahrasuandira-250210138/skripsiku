<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dosen - SkripsiKu</title>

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
            max-width: 1100px;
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

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #4f46e5;
            margin-bottom: 20px;
        }

        .btn-edit {
            background: #e9a23b;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-back {
            background: #64748b;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fc;
            color: #555;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Kelola Akun Dosen</h1>
    <p class="subtitle">Halaman Admin SkripsiKu untuk mengelola akun dosen.</p>

    <a href="{{ route('pengajuan.index') }}" class="btn btn-back">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <br>

    <a href="{{ route('admin.dosen.create') }}" class="btn btn-add">
        + Tambah Dosen
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dosen</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($dosens as $dosen)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dosen->name }}</td>
                    <td>{{ $dosen->email }}</td>
                    <td>
                        <a href="{{ route('admin.dosen.edit', $dosen->id) }}"
                           class="btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('admin.dosen.destroy', $dosen->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus akun dosen ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        Belum ada akun dosen.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>