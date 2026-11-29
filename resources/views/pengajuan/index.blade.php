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

    <div class="sidebar">
        <h2>🎓 SkripsiKu</h2>
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="#">📝 Pengajuan Judul</a>
        <a href="#">📚 Riwayat Pengajuan</a>
        <a href="#">👤 Profil Mahasiswa</a>
    </div>

    <div class="main">

        <div class="header">
            <h1>Dashboard</h1>
            <span>Mahasiswa</span>
        </div>

        <div class="welcome">
            <h2>Selamat Datang di SkripsiKu! 👋</h2>
            <p>Kelola pengajuan judul skripsimu dengan mudah melalui sistem ini.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Pengajuan</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Menunggu Persetujuan</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Judul Disetujui</h3>
                <p>0</p>
            </div>
        </div>

        <div class="content">
            <h2>Mulai Pengajuan Skripsi</h2>
            <p>
                Silakan ajukan judul skripsi yang ingin kamu teliti.
                Dosen akan memeriksa dan memberikan keputusan atas pengajuanmu.
            </p>

            <a href="#" class="btn">+ Ajukan Judul</a>
        </div>

    </div>

</body>
</html>
