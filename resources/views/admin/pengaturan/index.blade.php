
<!DOCTYPE html>

<html lang="id"> <head>     <meta charset="UTF-8">     <meta name="viewport" content="width=device-width, initial-scale=1.0">     <title>Pengaturan - Hadiriin</title>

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
        color: #52677D;
        text-decoration: none;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 8px;
        font-size: 14px;
        transition: .2s;
    }

    .menu a.active,
    .menu a:hover {
        background: #D1E5FF;
        color: #2875C7;
    }

    .main {
        margin-left: 250px;
        padding: 35px;
    }

    .topbar {
        margin-bottom: 30px;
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

    .settings-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .panel {
        background: #FFFFFF;
        border: 1px solid #E1EAF5;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(36, 59, 83, .04);
    }

    .panel h2 {
        font-size: 18px;
        margin-bottom: 8px;
        color: #243B53;
    }

    .panel .description {
        color: #718096;
        font-size: 13px;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        font-size: 13px;
        color: #52677D;
        margin-bottom: 9px;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 13px 14px;
        background: #F8FBFF;
        border: 1px solid #D5E5FA;
        border-radius: 9px;
        color: #243B53;
        outline: none;
        font-size: 13px;
    }

    input:focus {
        border-color: #4A90E2;
        box-shadow: 0 0 0 3px rgba(74, 144, 226, .12);
    }

    button {
        border: none;
        padding: 13px 20px;
        border-radius: 9px;
        background: #4A90E2;
        color: white;
        font-weight: 700;
        cursor: pointer;
        font-size: 13px;
        transition: .2s;
    }

    button:hover {
        background: #347BCB;
    }

    .message {
        background: #E7F8EE;
        border: 1px solid #B8E8CA;
        color: #16834A;
        padding: 14px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .error {
        color: #DC5151;
        font-size: 12px;
        margin-top: 7px;
    }

    .logout {
        margin-top: 30px;
        border-top: 1px solid #D5E5FA;
        padding-top: 20px;
    }

    .logout button {
        width: 100%;
        background: #DCEBFC;
        color: #2875C7;
    }

    .logout button:hover {
        background: #C9DFF9;
    }

    @media(max-width: 900px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 650px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .brand {
            margin-bottom: 20px;
        }

        .main {
            margin-left: 0;
            padding: 20px;
        }

        .topbar h1 {
            font-size: 23px;
        }
    }
</style>

</head>

<body>

<aside class="sidebar">     <div class="brand">Hadir<span>iin.</span></div>

<div class="menu-title">MENU UTAMA</div>

<nav class="menu">
    <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
    <a href="{{ route('admin.dosen.index') }}">♙ Data Dosen</a>
    <a href="{{ route('admin.mahasiswa.index') }}">♙ Data Mahasiswa</a>
    <a href="{{ route('admin.kelas.index') }}">▤ Data Kelas</a>
    <a href="{{ route('admin.rekap-absensi') }}">▣ Rekap Absensi</a>
    <a href="{{ route('admin.pengaturan') }}" class="active">⚙ Pengaturan</a>
</nav>

<div class="logout">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar dari Akun ↗</button>
    </form>
</div>

</aside>

<main class="main">

<header class="topbar">
    <h1>Pengaturan Admin</h1>
    <p>Kelola informasi akun dan keamanan sistem Hadiriin.</p>
</header>

@if(session('status'))
    <div class="message">{{ session('status') }}</div>
@endif

<div class="settings-grid">

    <section class="panel">
        <h2>Informasi Profil</h2>
        <p class="description">
            Perbarui nama dan alamat email akun administrator.
        </p>

        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Simpan Profil</button>
        </form>
    </section>

    <section class="panel">
        <h2>Keamanan Akun</h2>
        <p class="description">
            Ganti kata sandi secara berkala untuk menjaga keamanan akun.
        </p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kata Sandi Saat Ini</label>
                <input
                    type="password"
                    name="current_password"
                    required
                >
                @error('current_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kata Sandi Baru</label>
                <input
                    type="password"
                    name="password"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Kata Sandi Baru</label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                >
            </div>

            <button type="submit">Perbarui Kata Sandi</button>
        </form>
    </section>

</div>

</main>

</body>
</html>
