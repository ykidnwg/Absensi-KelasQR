<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Absensi - Hadiriin</title>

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
            gap: 28px;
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

        .page-heading {
            margin-bottom: 25px;
        }

        h1 {
            color: #243B53;
            font-size: 27px;
            margin-bottom: 10px;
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
            padding: 25px;
            margin: 20px 0;
            box-shadow: 0 5px 18px rgba(36, 59, 83, 0.04);
        }

        .panel h2 {
            color: #243B53;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .success {
            color: #16834A;
            background: #E8F8EF;
            border-color: #B9E9CC;
        }

        .error {
            color: #C0394B;
            background: #FFF0F1;
            border-color: #F5C6CB;
        }

        .scanner-area {
            text-align: center;
            padding: 10px 0 20px;
        }

        #reader {
            max-width: 450px;
            width: 100%;
            margin: 0 auto 18px;
            overflow: hidden;
            border-radius: 12px;
        }

        #reader video {
            border-radius: 12px;
        }

        #scan-status {
            margin: 15px 0;
            min-height: 22px;
        }

        button {
            padding: 13px 19px;
            border-radius: 9px;
            border: none;
            margin: 6px 4px;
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

        #stop {
            background: #E5F0FF;
            color: #367BC5;
            border: 1px solid #C9DFF8;
        }

        #stop:hover {
            background: #D5E8FF;
        }

        .manual-form {
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid #E8EEF6;
            text-align: left;
        }

        .manual-form label {
            display: block;
            color: #243B53;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 14px;
            border-radius: 9px;
            border: 1px solid #D5E2F0;
            margin: 8px 0 12px;
            background: #F8FAFD;
            color: #243B53;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #4A90E2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.12);
        }

        .submit-button {
            width: 100%;
            margin: 5px 0 0;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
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

            button {
                padding: 12px 14px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <strong>Hadir<span style="color:#4A90E2;">iin.</span></strong>

        <a href="{{ route('mahasiswa.dashboard') }}">
            Dashboard Mahasiswa
        </a>

        <a href="{{ route('mahasiswa.qr.index') }}">
            Scan QR Absensi
        </a>
    </nav>

    <main>

        <div class="page-heading">
            <h1>Scan QR Absensi</h1>
            <p class="muted">
                Arahkan kamera ke QR yang ditampilkan dosen.
                Izinkan akses kamera ketika diminta.
            </p>
        </div>

        @if(session('success'))
            <div class="panel success">
                {{ session('success') }}
            </div>
        @endif

        @foreach($errors->all() as $e)
            <div class="panel error">
                {{ $e }}
            </div>
        @endforeach

        <div class="panel">

            <h2>Scan QR Code</h2>

            <div class="scanner-area">

                <div id="reader"></div>

                <p id="scan-status" class="muted">
                    Tekan tombol untuk mengaktifkan kamera.
                </p>

                <button type="button" id="start">
                    Mulai Scan Kamera
                </button>

                <button type="button" id="stop">
                    Hentikan Kamera
                </button>

            </div>

            <form
                id="scan-form"
                class="manual-form"
                method="POST"
                action="{{ route('mahasiswa.attendance.scan') }}"
            >
                @csrf

                <label>
                    Atau masukkan kode QR secara manual

                    <input
                        name="qr"
                        id="qr-input"
                        required
                        placeholder="Masukkan kode QR di sini"
                    >
                </label>

                <button type="submit" class="submit-button">
                    Kirim Absensi
                </button>
            </form>

        </div>

        <div class="panel">

            <h2>Riwayat Kehadiran</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Sesi</th>
                            <th>Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $a)
                            <tr>
                                <td>{{ $a->sesiAbsensi?->judul }}</td>
                                <td>{{ $a->waktu_absen?->format('d M Y H:i') }}</td>
                                <td>{{ $a->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    Belum ada absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        let scanner = null;
        let submitting = false;

        const status = document.getElementById('scan-status');

        document.getElementById('start').onclick = async () => {
            if (scanner) return;

            if (typeof Html5Qrcode === 'undefined') {
                status.textContent = 'Library scanner gagal dimuat. Periksa internet.';
                return;
            }

            try {
                scanner = new Html5Qrcode('reader');

                await scanner.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: {
                            width: 230,
                            height: 230
                        }
                    },
                    value => {
                        if (submitting) return;

                        submitting = true;

                        document.getElementById('qr-input').value = value;

                        status.textContent = 'QR terbaca. Mengirim absensi...';

                        scanner.stop()
                            .catch(() => {})
                            .finally(() => {
                                document.getElementById('scan-form').submit();
                            });
                    },
                    () => {}
                );

                status.textContent = 'Kamera aktif. Arahkan ke QR dosen.';

            } catch (e) {
                status.textContent = 'Tidak dapat mengakses kamera: ' + e;
                scanner = null;
            }
        };

        document.getElementById('stop').onclick = async () => {
            if (scanner) {
                try {
                    await scanner.stop();
                    await scanner.clear();
                } catch (e) {}

                scanner = null;
                status.textContent = 'Kamera dihentikan.';
            }
        };
    </script>

</body>
</html>