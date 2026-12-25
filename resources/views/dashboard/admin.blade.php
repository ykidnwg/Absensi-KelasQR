
<!DOCTYPE html>

<html lang="id"> <head>     <meta charset="UTF-8">     <meta name="viewport" content="width=device-width, initial-scale=1.0">     <title>Dashboard Admin - Hadiriin</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background: #F4F8FF;
        color: #243B53;
        min-height: 100vh;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: #E5F0FF;
        border-right: 1px solid #D5E5FA;
        padding: 30px 20px;
    }

    .brand {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 55px;
        color: #243B53;
    }

    .brand span {
        color: #4A90E2;
    }

    .menu-title {
        color: #718096;
        font-size: 11px;
        margin-bottom: 15px;
        letter-spacing: 2px;
    }

    .menu a {
        display: block;
        color: #64748B;
        text-decoration: none;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 8px;
        font-size: 14px;
        transition: 0.2s;
    }

    .menu a.active,
    .menu a:hover {
        background: #4A90E2;
        color: #FFFFFF;
    }

    .main {
        margin-left: 250px;
        padding: 35px;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 40px;
    }

    .topbar h1 {
        font-size: 27px;
        color: #243B53;
    }

    .topbar p {
        color: #718096;
        font-size: 13px;
        margin-top: 8px;
    }

    .profile {
        background: #DCEEFF;
        padding: 12px 18px;
        border-radius: 12px;
        color: #367BC5;
        font-size: 13px;
        font-weight: 600;
    }

    .welcome {
        background: linear-gradient(120deg, #4A90E2, #78B5F5);
        border: 1px solid #79B5F0;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 30px;
        color: #FFFFFF;
        box-shadow: 0 8px 22px rgba(74, 144, 226, 0.12);
    }

    .welcome h2 {
        font-size: 23px;
        margin-bottom: 10px;
    }

    .welcome p {
        color: #EDF6FF;
        font-size: 14px;
        line-height: 1.8;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .card {
        background: #FFFFFF;
        border: 1px solid #E1EAF5;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(74, 144, 226, 0.09);
    }

    .card .label {
        color: #718096;
        font-size: 13px;
    }

    .card .number {
        color: #243B53;
        font-size: 32px;
        font-weight: 800;
        margin-top: 20px;
    }

    .card .icon {
        color: #4A90E2;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .section {
        margin-top: 35px;
    }

    .section h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #243B53;
    }

    .info {
        background: #FFFFFF;
        border: 1px solid #E1EAF5;
        border-radius: 14px;
        padding: 22px;
        color: #64748B;
        font-size: 14px;
        line-height: 1.8;
        box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
    }

    @media(max-width: 1000px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 650px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            padding: 22px 18px;
        }

        .brand {
            margin-bottom: 20px;
        }

        .menu a {
            display: inline-block;
            padding: 10px;
            margin-right: 4px;
        }

        .main {
            margin-left: 0;
            padding: 20px;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .topbar {
            flex-wrap: wrap;
        }
    }
</style>

</head>

<body>

<aside class="sidebar">
    <div class="brand">Hadir<span>iin.</span></div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}" class="active">▦ Dashboard</a>
        <a href="{{ route('admin.dosen.index') }}">♙ Data Dosen</a>
        <a href="{{ route('admin.mahasiswa.index') }}">♙ Data Mahasiswa</a>
        <a href="{{ route('admin.kelas.index') }}">▤ Data Kelas</a>
        <a href="{{ route('admin.rekap-absensi') }}">▣ Rekap Absensi</a>
        <a href="{{ route('admin.pengaturan') }}">⚙ Pengaturan</a>
    </nav>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di sistem manajemen Hadiriin.</p>
        </div>

        <div class="profile">
            Administrator
        </div>
    </header>

    <section class="welcome">
        <h2>Halo, Admin!</h2>
        <p>
            Pantau aktivitas perkuliahan dan kelola
            sistem kehadiran kampus melalui satu tempat.
        </p>
    </section>

    <section class="stats">

        <div class="card">
            <div class="icon">♙</div>
            <div class="label">Total Dosen</div>
            <div class="number">{{ $jumlahDosen }}</div>
        </div>

        <div class="card">
            <div class="icon">♧</div>
            <div class="label">Total Mahasiswa</div>
            <div class="number">{{ $jumlahMahasiswa }}</div>
        </div>

        <div class="card">
            <div class="icon">▤</div>
            <div class="label">Total Kelas</div>
            <div class="number">{{ $jumlahKelas }}</div>
        </div>

        <div class="card">
            <div class="icon">◉</div>
            <div class="label">Sesi Absensi Aktif</div>
            <div class="number">{{ $jumlahSesiAktif }}</div>
        </div>

    </section>

    <section class="section">
        <h3>Informasi Sistem</h3>

        <div class="info">
            Sistem Hadiriin digunakan untuk mengelola
            data dosen, mahasiswa, kelas, dan aktivitas
            absensi menggunakan teknologi QR Code.

            <br><br>

            Pastikan data akademik selalu diperbarui
            agar proses absensi berjalan dengan baik.
        </div>
    </section>

</main>

</body> </html>
