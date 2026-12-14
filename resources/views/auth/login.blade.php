<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f2f4b">
    <title>Login - SIAKAD-KITA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #1f5f94;
            --primary-dark: #0f2f4b;
            --primary-deep: #0a2238;
            --accent: #c8962e;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f4f6f9;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 10% 15%, rgba(31, 95, 148, .10), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(200, 150, 46, .10), transparent 28%),
                var(--background);
        }

        .login-wrapper {
            width: 100%;
            max-width: 980px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 47, 75, .13);
        }

        .login-banner {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 42px;
            color: #fff;
            overflow: hidden;
            background: linear-gradient(145deg, #174a75 0%, #0f2f4b 60%, #0a2238 100%);
        }

        .login-banner::before,
        .login-banner::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
        }

        .login-banner::before {
            width: 340px;
            height: 340px;
            right: -170px;
            top: -100px;
        }

        .login-banner::after {
            width: 260px;
            height: 260px;
            left: -130px;
            bottom: -100px;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #fff;
            font-size: 17px;
            font-weight: 800;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 13px;
            background: rgba(255,255,255,.12);
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .brand-caption {
            margin-top: 4px;
            color: rgba(255,255,255,.68);
            font-size: 11px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .banner-content {
            position: relative;
            z-index: 1;
            margin: 55px 0;
        }

        .banner-label {
            display: inline-block;
            padding: 8px 13px;
            margin-bottom: 20px;
            color: #f5d995;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            border: 1px solid rgba(200,150,46,.4);
            border-radius: 30px;
            background: rgba(200,150,46,.12);
        }

        .banner-content h1 {
            max-width: 390px;
            margin: 0 0 18px;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.2;
            font-weight: 750;
        }

        .banner-content h1 span {
            color: #e5bd65;
        }

        .banner-content p {
            max-width: 360px;
            margin: 0;
            color: rgba(255,255,255,.72);
            font-size: 14px;
            line-height: 1.9;
        }

        .banner-footer {
            position: relative;
            z-index: 1;
            color: rgba(255,255,255,.55);
            font-size: 11px;
            line-height: 1.7;
        }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 48px;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 360px;
        }

        .form-heading {
            margin-bottom: 32px;
        }

        .form-heading .eyebrow {
            margin-bottom: 10px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            margin: 0 0 9px;
            color: var(--primary-dark);
            font-size: 28px;
            font-weight: 750;
        }

        .form-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 43px;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            background: #fff;
            transition: .2s ease;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(31,95,148,.10);
        }

        .form-group input::placeholder {
            color: #a0aaba;
        }

        .password-input {
            padding-right: 48px !important;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            padding: 5px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            border: none;
            background: transparent;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .error-message,
        .success-message {
            padding: 13px 15px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.6;
            border-radius: 9px;
        }

        .error-message {
            color: #991b1b;
            border: 1px solid #fecaca;
            background: #fef2f2;
        }

        .error-message ul {
            margin: 0;
            padding-left: 18px;
        }

        .success-message {
            color: #166534;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
        }

        .login-button {
            width: 100%;
            height: 49px;
            margin-top: 7px;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(100deg, #1f5f94, #174a75);
            box-shadow: 0 7px 16px rgba(31,95,148,.20);
            cursor: pointer;
            transition: .2s ease;
        }

        .login-button:hover {
            transform: translateY(-1px);
            background: linear-gradient(100deg, #174a75, #0f2f4b);
            box-shadow: 0 9px 20px rgba(31,95,148,.27);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .form-note {
            margin-top: 25px;
            padding-top: 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
            border-top: 1px solid #edf0f4;
        }

        .form-note strong {
            color: var(--primary);
        }

        @media (max-width: 760px) {
            body {
                padding: 20px 14px;
            }

            .login-wrapper {
                max-width: 460px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 17px;
            }

            .login-banner {
                min-height: 220px;
                padding: 27px 28px;
            }

            .banner-content {
                margin: 30px 0 15px;
            }

            .banner-content h1 {
                font-size: 27px;
            }

            .banner-content p {
                font-size: 12px;
            }

            .banner-footer {
                display: none;
            }

            .login-panel {
                padding: 38px 28px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 380px) {
            .login-panel {
                padding: 32px 21px;
            }

            .login-banner {
                padding: 24px 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="login-banner">
        <div class="brand">
            <div class="brand-logo">SK</div>
            <div>
                <div class="brand-name">SIAKAD-KITA</div>
                <div class="brand-caption">Sistem Informasi Akademik</div>
            </div>
        </div>

        <div class="banner-content">
            <div class="banner-label">ACADEMIC INFORMATION SYSTEM</div>

            <h1>
                Selamat Datang di
                <span>SIAKAD-KITA</span>
            </h1>

            <p>
                Satu platform untuk mengelola aktivitas akademik,
                perkuliahan, pembayaran, perwalian, dan jadwal
                perkuliahan secara terintegrasi.
            </p>
        </div>

        <div class="banner-footer">
            Sistem Informasi Akademik Terpadu<br>
            SIAKAD-KITA &copy; {{ date('Y') }}
        </div>
    </section>

    <section class="login-panel">
        <div class="login-form-wrapper">

            <div class="form-heading">
                <div class="eyebrow">Portal Akademik</div>
                <h2>Masuk Akun</h2>
                <p>
                    Silakan masukkan email dan password
                    untuk mengakses akun Anda.
                </p>
            </div>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <div class="input-wrapper">
                        <span class="input-icon">&#9993;</span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <span class="input-icon">&#128274;</span>
                        <input
                            id="password"
                            class="password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                        >
                            LIHAT
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Sistem
                    &nbsp; &#8594;
                </button>
            </form>

            <div class="form-note">
                Gunakan akun yang telah terdaftar pada sistem
                <br>
                <strong>SIAKAD-KITA</strong> &mdash; Portal Akademik Terpadu
            </div>

        </div>
    </section>

</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';
        this.textContent = isHidden ? 'SEMBUNYI' : 'LIHAT';
    });
</script>

</body>
</html>
