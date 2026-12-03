<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - SIAKAD-KITA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263238;
        }
        header {
            background: #174a75;
            color: white;
            padding: 22px 7%;
        }
        header h1 { margin: 0 0 8px; }
        nav {
            background: white;
            padding: 16px 7%;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 2px 5px #0001;
        }
        nav a {
            color: #174a75;
            text-decoration: none;
            font-weight: bold;
        }
        main { padding: 35px 7%; }
        .welcome, .menu-card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #0000000d;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }
        .menu-card h3 { color: #174a75; }
        .menu-card a {
            display: inline-block;
            background: #174a75;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
        button {
            background: #c0392b;
            color: white;
            border: 0;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        footer { padding: 20px 7%; color: #777; }
    </style>
</head>
<body>

<header>
    <h1>SIAKAD-KITA</h1>
    <p>Sistem Informasi Akademik - Portal Mahasiswa</p>
</header>

<nav>
    <a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a>
    <a href="{{ route('ruangan.index') }}">Daftar Ruangan</a>
    <a href="{{ route('peminjaman-ruang.create') }}">Ajukan Peminjaman</a>
    <a href="{{ route('peminjaman-saya') }}">Peminjaman Saya</a>
</nav>

<main>
    <section class="welcome">
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>Anda login sebagai mahasiswa.</p>
        <p>Selamat menggunakan Sistem Informasi Akademik SIAKAD-KITA.</p>
    </section>

    <h2>Menu Mahasiswa</h2>

    <div class="menu-grid">
        <div class="menu-card">
            <h3>Daftar Ruangan</h3>
            <p>Lihat informasi ruangan yang tersedia.</p>
            <a href="{{ route('ruangan.index') }}">Lihat Ruangan</a>
        </div>

        <div class="menu-card">
            <h3>Ajukan Peminjaman</h3>
            <p>Ajukan permohonan peminjaman ruangan.</p>
            <a href="{{ route('peminjaman-ruang.create') }}">Buat Pengajuan</a>
        </div>

        <div class="menu-card">
            <h3>Peminjaman Saya</h3>
            <p>Lihat daftar dan status pengajuan peminjaman Anda.</p>
            <a href="{{ route('peminjaman-saya') }}">Lihat Pengajuan</a>
        </div>
    </div>

    <br>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</main>

<footer>
    SIAKAD-KITA &copy; {{ date('Y') }}
</footer>

</body>
</html>
