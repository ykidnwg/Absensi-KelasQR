<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - Hadiriin</title>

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

        .logout-form {
            margin-top: 15px;
            width: 100%;
        }

        .logout-button {
            display: block;
            width: 100%;
            padding: 15px;
            border: 1px solid #B7D3F5;
            border-radius: 10px;
            background: #FFFFFF;
            color: #4A90E2;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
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
            margin-bottom: 35px;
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
            padding: 32px;
            margin-bottom: 28px;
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
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: #FFFFFF;
            border: 1px solid #E1EAF5;
            border-radius: 16px;
            padding: 25px;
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
            color: #243B53;
            margin-bottom: 15px;
        }

        .class-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .class-card {
            background: #FFFFFF;
            border: 1px solid #D5E5FA;
            border-left: 4px solid #4A90E2;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
            transition: 0.2s;
        }

        .class-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(74, 144, 226, 0.09);
        }

        .class-card h4 {
            color: #367BC5;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .class-card p {
            color: #718096;
            font-size: 13px;
            line-height: 1.9;
        }

        .empty {
            background: #FFFFFF;
            border: 1px dashed #B7D3F5;
            border-radius: 14px;
            padding: 25px;
            color: #718096;
            font-size: 14px;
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

            .logout-form {
                margin-top: 10px;
            }

            .logout-button {
                width: auto;
                padding: 10px 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats,
            .class-list {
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

        <div class="menu-title">MENU DOSEN</div>

        <nav class="menu">
            <a href="{{ route('dosen.dashboard') }}" class="active">
                ▦ Dashboard
            </a>

            <a href="{{ route('dosen.qr.index') }}">
                ▣ Absensi Scan QR
            </a>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-button">
                    ⇥ Logout
                </button>
            </form>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Dosen</h1>
                <p>Kelola kelas dan pantau aktivitas kehadiran mahasiswa.</p>
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
            </div>
        </header>

        <section class="welcome">
            <h2>Halo, {{ auth()->user()->name }}!</h2>
            <p>
                Selamat datang di Dashboard Dosen Hadiriin.
                Pantau kelas yang kamu ampu dan aktivitas absensi
                mahasiswa melalui satu tempat.
            </p>
        </section>

        <section class="stats">
            <div class="card">
                <div class="icon">▤</div>
                <div class="label">Kelas yang Diampu</div>
                <div class="number">{{ $daftarKelas->count() }}</div>
            </div>

            <div class="card">
                <div class="icon">♙</div>
                <div class="label">Total Mahasiswa</div>
                <div class="number">{{ $jumlahMahasiswa }}</div>
            </div>

            <div class="card">
                <div class="icon">◉</div>
                <div class="label">Sesi Absensi Aktif</div>
                <div class="number">{{ $jumlahSesiAktif }}</div>
            </div>
        </section>

        <section class="section">
            <h3>Daftar Kelas yang Diampu</h3>

            @if($daftarKelas->isEmpty())
                <div class="empty">
                    Belum ada kelas yang ditugaskan kepada akun dosen ini.
                </div>
            @else
                <div class="class-list">
                    @foreach($daftarKelas as $kelas)
                        <div class="class-card">
                            <h4>{{ $kelas->nama_kelas }}</h4>
                            <p>
                                Kode Mata Kuliah:
                                {{ $kelas->kode_mata_kuliah ?? '-' }}
                            </p>
                            <p>
                                Jumlah Mahasiswa:
                                {{ $kelas->mahasiswa_count ?? $kelas->mahasiswa()->count() }}
                            </p>
                            <p>
                                Sesi Absensi Aktif:
                                {{ $kelas->sesiAbsensi->count() }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

</body>
</html>