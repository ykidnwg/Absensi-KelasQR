
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hadiriin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F4F8FF;
            color: #243B53;
        }

        .container {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 100vh;
        }

        .left {
            position: relative;
            overflow: hidden;
            padding: 45px 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(135deg, #DCEEFF, #B9DCFF);
        }

        .left::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 2px solid rgba(74, 144, 226, .18);
            border-radius: 50%;
            top: 25%;
            left: 15%;
            box-shadow:
                0 0 0 45px rgba(74, 144, 226, .06),
                0 0 0 90px rgba(74, 144, 226, .04);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #4A90E2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
            color: white;
            box-shadow: 0 6px 18px rgba(74, 144, 226, .25);
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            color: #243B53;
        }

        .brand-name span {
            color: #4A90E2;
        }

        .hero {
            position: relative;
            z-index: 1;
            max-width: 590px;
            margin-top: 30px;
        }

        .tagline {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .65);
            color: #3478C8;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 28px;
        }

        .hero h1 {
            font-size: clamp(38px, 4.2vw, 65px);
            line-height: 1.13;
            letter-spacing: -2px;
            margin-bottom: 27px;
            color: #243B53;
        }

        .hero h1 span {
            color: #347FCF;
        }

        .hero p {
            color: #526B84;
            font-size: 15px;
            line-height: 1.8;
            max-width: 470px;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 34px;
        }

        .feature {
            padding: 13px 15px;
            border: 1px solid rgba(74, 144, 226, .15);
            background: rgba(255, 255, 255, .65);
            border-radius: 13px;
            font-size: 12px;
            color: #3478C8;
            font-weight: 600;
        }

        .copyright {
            position: relative;
            z-index: 1;
            color: #71869B;
            font-size: 12px;
        }

        .right {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px;
            background: #F4F8FF;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
            background: #FFFFFF;
            padding: 42px;
            border-radius: 24px;
            box-shadow: 0 12px 45px rgba(54, 105, 160, .09);
        }

        .welcome {
            color: #4A90E2;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .login-box h2 {
            font-size: 34px;
            margin-bottom: 15px;
            letter-spacing: -1px;
            color: #243B53;
        }

        .login-description {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #334E68;
        }

        input, select {
            width: 100%;
            height: 54px;
            padding: 0 16px;
            border: 1px solid #D9E5F2;
            border-radius: 12px;
            background: #F8FBFF;
            color: #243B53;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input::placeholder {
            color: #9AABBC;
        }

        input:focus, select:focus {
            border-color: #4A90E2;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, .12);
        }

        select option {
            background: #FFFFFF;
            color: #243B53;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 100px;
        }

        .show-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #347FCF;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .error {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #FFF0F0;
            color: #D64545;
            font-size: 13px;
        }

        .submit-btn {
            width: 100%;
            height: 56px;
            margin-top: 7px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #5AA1ED, #347FCF);
            color: white;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 7px 20px rgba(74, 144, 226, .2);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(74, 144, 226, .3);
        }

        .submit-btn span {
            margin-left: 10px;
            font-size: 18px;
        }

        .login-footer {
            margin-top: 27px;
            text-align: center;
            color: #8A9BAD;
            font-size: 12px;
            line-height: 1.9;
        }

        .login-footer strong {
            color: #4A90E2;
        }

        @media (max-width: 850px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left {
                min-height: 420px;
                padding: 30px;
            }

            .hero {
                margin: 65px 0 40px;
            }

            .right {
                padding: 45px 25px;
            }
        }

        @media (max-width: 480px) {
            .left {
                min-height: 390px;
                padding: 25px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .login-box {
                padding: 28px 22px;
            }

            .login-box h2 {
                font-size: 29px;
            }

            .right {
                padding: 35px 18px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <section class="left">

        <div class="brand">
            <div class="brand-icon">H</div>
            <div class="brand-name">hadiriin<span>.</span></div>
        </div>

        <div class="hero">
            <div class="tagline">● SMART ATTENDANCE SYSTEM</div>

            <h1>
                Kehadiran jadi<br>
                <span>lebih simpel.</span>
            </h1>

            <p>
                Satu tempat untuk mengelola kehadiran, memantau
                aktivitas, dan membuat administrasi kampus lebih praktis.
            </p>

            <div class="features">
                <div class="feature">QR Code Attendance</div>
                <div class="feature">Real-time Monitoring</div>
                <div class="feature">Digital Recap</div>
            </div>
        </div>

        <div class="copyright">
            © 2026 Hadiriin. Made for a smarter campus.
        </div>

    </section>

    <section class="right">

        <div class="login-box">

            <div class="welcome">WELCOME BACK!</div>

            <h2>Login ke Hadiriin</h2>

            <p class="login-description">
                Masuk ke akunmu untuk melanjutkan aktivitas kehadiran.
            </p>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="role">Masuk sebagai</label>
                    <select name="role" id="role" required>
                        <option value="mahasiswa" {{ old('role', 'mahasiswa') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="identitas">Email atau NIM</label>
                    <input
                        type="text"
                        id="identitas"
                        name="identitas"
                        value="{{ old('identitas') }}"
                        placeholder="Masukkan email atau NIM"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                            id="showBtn"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Masuk ke Hadiriin <span>→</span>
                </button>
            </form>

            <div class="login-footer">
                <strong>✦</strong> Sistem absensi digital kampus<br>
                Akses akun hanya untuk pengguna terdaftar.
            </div>

        </div>

    </section>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.getElementById('showBtn');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'Sembunyikan';
        } else {
            password.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
