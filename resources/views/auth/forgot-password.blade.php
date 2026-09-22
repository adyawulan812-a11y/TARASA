<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Kata Sandi - TARASA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="{{ asset('backend/vendors/bootstrap-icons/bootstrap-icons.css') }}">

    <style>
        :root {
            --navy-900: #151F38;
            --navy-800: #1B2A4A;
            --navy-700: #26375F;
            --gold-500: #C9A227;
            --gold-400: #DDBB4E;
            --bg: #F6F7FB;
            --white: #FFFFFF;
            --slate-700: #3C4257;
            --slate-500: #6B7189;
            --slate-400: #9AA0B4;
            --border: #E3E6EF;
            --danger-bg: #FDECEC;
            --danger-text: #B3261E;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--slate-700);
        }

        #auth {
            min-height: 100vh;
            display: flex;
        }

        .auth-left {
            flex: 0 0 44%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
            background: var(--white);
        }

        .auth-form-wrap {
            width: 100%;
            max-width: 360px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
        }

        .brand-mark img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            display: block;
        }

        .brand-name {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 19px;
            color: var(--navy-900);
        }

        .auth-title {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 30px;
            color: var(--navy-900);
            margin: 0 0 8px;
        }

        .auth-subtitle {
            font-size: 14.5px;
            line-height: 1.6;
            color: var(--slate-500);
            margin: 0 0 28px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--slate-700);
            margin-bottom: 6px;
        }

        .field-input-wrap {
            position: relative;
        }

        .field input {
            width: 100%;
            height: 46px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 0 14px 0 40px;
            font-size: 14.5px;
            font-family: inherit;
            color: var(--navy-900);
            background: var(--bg);
        }

        .field input:focus {
            outline: none;
            border-color: var(--navy-700);
            background: var(--white);
        }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            font-size: 15px;
            pointer-events: none;
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background: var(--navy-900);
            color: var(--white);
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: var(--navy-700);
        }

        .back-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 20px;
            font-size: 13.5px;
            color: var(--slate-500);
            text-decoration: none;
        }

        .back-login:hover {
            color: var(--navy-800);
        }

        .auth-right {
            flex: 1;
            position: relative;
            background: var(--navy-900);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 64px;
            overflow: hidden;
        }

        .right-top {
            font-size: 13px;
            color: var(--gold-400);
            font-weight: 500;
        }

        .right-quote {
            max-width: 420px;
        }

        .right-quote p {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            line-height: 1.4;
            color: var(--white);
            margin: 0 0 14px;
        }

        .right-quote span {
            font-size: 13.5px;
            color: #AEB6CC;
        }

        .pattern {
            position: absolute;
            right: -40px;
            bottom: -20px;
            opacity: .9;
        }

        @media (max-width: 900px) {
            .auth-right {
                display: none;
            }

            .auth-left {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<div id="auth">

    <div class="auth-left">

        <div class="auth-form-wrap">

            <div class="brand">

                <div class="brand-mark">
                    <img
                        src="{{ asset('assets/img/LOGO.jfif') }}"
                        alt="Logo TARASA"
                    >
                </div>

                <div class="brand-name">
                    TARASA
                </div>

            </div>


            <h1 class="auth-title">
                Ganti kata sandi
            </h1>

            <p class="auth-subtitle">
                Masukkan email akun Anda, kemudian buat kata sandi baru
                untuk mengakses sistem TARASA.
            </p>


            @if($errors->any())

                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>

            @endif


            <form
                action="{{ route('password.update') }}"
                method="POST"
            >

                @csrf


                {{-- EMAIL --}}
                <div class="field">

                    <label for="email">
                        Email
                    </label>

                    <div class="field-input-wrap">

                        <span class="field-icon">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email akun"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >

                    </div>

                </div>


                {{-- PASSWORD BARU --}}
                <div class="field">

                    <label for="password">
                        Kata Sandi Baru
                    </label>

                    <div class="field-input-wrap">

                        <span class="field-icon">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                    </div>

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div class="field">

                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <div class="field-input-wrap">

                        <span class="field-icon">
                            <i class="bi bi-shield-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi baru"
                            required
                        >

                    </div>

                </div>


                <button
                    type="submit"
                    class="btn-submit"
                >
                    <i class="bi bi-check2-circle"></i>
                    Simpan Kata Sandi Baru
                </button>

            </form>


            <a
                href="{{ route('login') }}"
                class="back-login"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali ke halaman login
            </a>

        </div>

    </div>


    <div class="auth-right">

        <div class="right-top">
            Sistem TARASA
        </div>

        <svg
            class="pattern"
            width="420"
            height="300"
            viewBox="0 0 420 300"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >

            <rect x="40" y="180" width="30" height="90" rx="4" fill="#26375F"/>
            <rect x="90" y="140" width="30" height="130" rx="4" fill="#26375F"/>
            <rect x="140" y="100" width="30" height="170" rx="4" fill="#2E4270"/>
            <rect x="190" y="60" width="30" height="210" rx="4" fill="#C9A227" opacity="0.85"/>
            <rect x="240" y="120" width="30" height="150" rx="4" fill="#26375F"/>
            <rect x="290" y="90" width="30" height="180" rx="4" fill="#2E4270"/>
            <rect x="340" y="150" width="30" height="120" rx="4" fill="#26375F"/>

            <path
                d="M40 175 L105 135 L155 95 L205 55 L255 115 L305 85 L355 145"
                stroke="#DDBB4E"
                stroke-width="2.5"
                fill="none"
                stroke-linecap="round"
                stroke-linejoin="round"
            />

            <circle
                cx="205"
                cy="55"
                r="5"
                fill="#DDBB4E"
            />

        </svg>


        <div class="right-quote">

            <p>
                Kelola akses akun dengan aman
                melalui sistem TARASA.
            </p>

            <span>
                Gunakan kata sandi yang mudah diingat namun tetap aman.
            </span>

        </div>

    </div>

</div>

</body>

</html>