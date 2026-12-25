```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Hadiriin</title>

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

        .logout {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: 1px solid #B7D3F5;
            border-radius: 10px;
            background: #FFFFFF;
            color: #4A90E2;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .logout:hover {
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
            max-width: 650px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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

        .icon {
            color: #4A90E2;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .label {
            color: #718096;
            font-size: 13px;
        }

        .number {
            color: #243B53;
            font-size: 32px;
            font-weight: 800;
            margin-top: 18px;
        }

        .section {
            margin-top: 35px;
        }

        .section h3 {
            font-size: 18px;
            color: #243B53;
            margin-bottom: 15px;
        }

        .info {
            background: #FFFFFF;
            border: 1px solid #E1EAF5;
            border-radius: 14px;
            padding: 22px;
            color: #64748B;
            font-size: 14px;
            line-height: 2.2;
            box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
        }

        .info strong {
            color: #243B53 !important;
        }

        .session-card {
            background: #FFFFFF;
            border: 1px solid #D5E5FA;
            border-left: 4px solid #4A90E2;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
        }

        .session-card h4 {
            color: #367BC5;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .session-card p {
            color: #718096;
            font-size: 13px;
            line-height: 1.9;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 12px;
            border-radius: 20px;
            background: #E0F2FE;
            color: #2473B8;
            font-size: 11px;
            font-weight: 600;
        }

        .empty {
            background: #FFFFFF;
            border: 1px dashed #B7D3F5;
            border-radius: 14px;
            padding: 22px;
            color: #718096;
            font-size: 14px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: 1fr;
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

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                flex-wrap: wrap;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Hadir<span>iin.</span></div>

        <div class="menu-title">MENU MAHASISWA</div>

        <nav class="menu">
            <a href="{{ route('mahasiswa.dashboard') }}" class="active">
                ▦ Dashboard
            </a>
            <a href="{{ route('mahasiswa.qr.index') }}">▣ Scan QR Absensi</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Keluar dari Akun</button>
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Mahasiswa</h1>
                <p>Pantau informasi kelas dan aktivitas kehadiranmu.</p>
            </div>

            <div class="profile">
                Mahasiswa
            </div>
        </header>

        <section class="welcome">
            <h2>Halo, {{ auth()->user()->name }}!</h2>
            <p>
                Selamat datang di Hadiriin.
                Pantau kehadiran perkuliahan dan sesi absensi
                kelas kamu melalui dashboard ini.
            </p>
        </section>

        <section class="stats">
            <div class="card">
                <div class="icon">♙</div>
                <div class="label">Identitas Mahasiswa</div>
                <div class="number" style="font-size: 23px;">
                    {{ $mhs->nim }}
                </div>
            </div>

            <div class="card">
                <div class="icon">◉</div>
                <div class="label">Total Kehadiran</div>
                <div class="number">{{ $jumlahKehadiran }}</div>
            </div>
        </section>

        <section class="section">
            <h3>Informasi Akademik</h3>

            <div class="info">
                <strong>Nama:</strong>
                {{ auth()->user()->name }}
                <br>

                <strong>NIM:</strong>
                {{ $mhs->nim }}
                <br>

                <strong>Kelas:</strong>
                {{ $mhs->kelas?->nama_kelas ?? '-' }}
            </div>
        </section>

        <section class="section">
            <h3>Sesi Absensi Aktif</h3>

            @forelse($sesiAktif as $sesi)
                <div class="session-card" style="margin-bottom: 15px;">
                    <h4>{{ $sesi->judul }}</h4>
                    <p>
                        Mulai:
                        {{ \Carbon\Carbon::parse($sesi->mulai_at)->format('d M Y, H:i') }}
                    </p>
                    <p>
                        Berakhir:
                        {{ \Carbon\Carbon::parse($sesi->berakhir_at)->format('d M Y, H:i') }}
                    </p>
                    <span class="status">Sesi sedang aktif</span>
                </div>
            @empty
                <div class="empty">
                    Belum ada sesi absensi aktif untuk kelas kamu.
                </div>
            @endforelse
        </section>

    </main>

</body>
</html>
```