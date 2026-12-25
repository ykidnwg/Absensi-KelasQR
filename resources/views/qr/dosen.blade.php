<!DOCTYPE html>

<html lang="id"> <head>     <meta charset="utf-8">     <meta name="viewport" content="width=device-width, initial-scale=1">     <title>QR Absensi - Hadiriin\</title>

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

    nav {
        background: #FFFFFF;
        padding: 18px 6%;
        display: flex;
        gap: 25px;
        align-items: center;
        flex-wrap: wrap;
        border-bottom: 1px solid #E1EAF5;
        box-shadow: 0 3px 12px rgba(36, 59, 83, 0.04);
    }

    nav strong {
        font-size: 23px;
        font-weight: 800;
        color: #243B53;
        margin-right: 15px;
    }

    nav strong span {
        color: #4A90E2;
    }

    nav a {
        color: #64748B;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    nav a:hover {
        color: #4A90E2;
    }

    main {
        max-width: 1050px;
        margin: 35px auto;
        padding: 0 22px;
    }

    h1 {
        color: #243B53;
        font-size: 27px;
        margin-bottom: 10px;
    }

    h2 {
        color: #243B53;
        font-size: 19px;
        margin-bottom: 22px;
    }

    .muted {
        color: #718096;
        font-size: 13px;
        line-height: 1.8;
    }

    .panel {
        background: #FFFFFF;
        border: 1px solid #E1EAF5;
        border-radius: 16px;
        padding: 26px;
        margin: 22px 0;
        box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
    }

    .panel form {
        display: grid;
        gap: 17px;
    }

    label {
        display: block;
        color: #243B53;
        font-size: 13px;
        font-weight: 600;
    }

    input,
    select {
        display: block;
        width: 100%;
        padding: 14px;
        border-radius: 9px;
        border: 1px solid #D5E2F0;
        margin-top: 9px;
        background: #F8FAFD;
        color: #243B53;
        font-size: 13px;
        outline: none;
    }

    input:focus,
    select:focus {
        border-color: #4A90E2;
        box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.12);
    }

    button {
        padding: 14px 20px;
        border-radius: 9px;
        border: none;
        background: #4A90E2;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background: #347BCB;
        transform: translateY(-1px);
    }

    button:disabled {
        background: #A8BDD5;
        cursor: not-allowed;
        transform: none;
    }

    .success {
        color: #16834A;
        background: #E8F8EF;
        border: 1px solid #B9E9CC;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .error {
        color: #C0394B;
        background: #FFF0F1;
        border: 1px solid #F5C6CB;
        border-radius: 9px;
        padding: 12px;
        margin-top: 12px;
        font-size: 13px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 550px;
    }

    th {
        background: #EAF3FF;
        color: #367BC5;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        padding: 15px;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #E8EEF6;
        color: #64748B;
        font-size: 13px;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tbody tr:hover {
        background: #F8FBFF;
    }

    td a {
        color: #367BC5;
        text-decoration: none;
        font-weight: 600;
    }

    td a:hover {
        color: #1D5FA8;
        text-decoration: underline;
    }

    @media(max-width: 600px) {
        nav {
            gap: 15px;
            padding: 17px 20px;
        }

        nav strong {
            width: 100%;
            margin-bottom: 5px;
        }

        main {
            margin: 25px auto;
            padding: 0 15px;
        }

        h1 {
            font-size: 23px;
        }

        .panel {
            padding: 18px;
        }
    }
</style>

</head>

<body>

<nav>
    <strong>Hadir<span>iin.</span></strong>

    <a href="{{ route('dosen.dashboard') }}">
        Dashboard Dosen
    </a>

    <a href="{{ route('dosen.qr.index') }}">
        Absensi Scan QR
    </a>
</nav>

<main>

    <h1>Absensi Scan QR</h1>
    <p class="muted">
        Buat sesi absensi untuk kelas yang Anda ampu.
    </p>

    @if(session('success'))
        <div class="success" style="margin-top:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel">

        <h2>Buat Sesi Absensi</h2>

        <form method="POST" action="{{ route('dosen.qr.buat') }}">
            @csrf

            <label>
                Kelas

                <select name="kelas_id" required>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Judul

                <input
                    name="judul"
                    placeholder="Pertemuan 1"
                    required
                    maxlength="150"
                >
            </label>

            <label>
                Durasi (menit)

                <input
                    type="number"
                    name="durasi"
                    value="60"
                    min="5"
                    max="240"
                    required
                >
            </label>

            <button type="submit" @if($kelas->isEmpty()) disabled @endif>
                Buat & Tampilkan QR
            </button>
        </form>

        @if($kelas->isEmpty())
            <p class="error">
                Belum ada kelas yang ditugaskan.
            </p>
        @endif

        @foreach($errors->all() as $e)
            <p class="error">{{ $e }}</p>
        @endforeach

    </div>

    <div class="panel">

        <h2>Daftar Sesi Absensi</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sesi as $s)
                        <tr>
                            <td>{{ $s->judul }}</td>

                            <td>{{ $s->kelas?->nama_kelas }}</td>

                            <td>
                                {{ $s->status }} /
                                {{ $s->berakhir_at->isPast() ? 'waktu habis' : 'terjadwal' }}
                            </td>

                            <td>
                                <a href="{{ route('dosen.qr.tampil', $s) }}">
                                    Lihat QR
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                Belum ada sesi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</main>

</body> </html>
