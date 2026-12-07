<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Kata Sandi - TARASA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('backend/vendors/bootstrap-icons/bootstrap-icons.css') }}">

    <style>
        :root {
            --navy: #0A2A52;
            --blue-900: #0F3D7A;
            --blue-700: #1A5FB8;
            --blue-500: #2F80E8;
            --blue-400: #5AA2F2;
            --blue-200: #BBD9FA;
            --blue-100: #E3F0FF;
            --blue-50: #F3F8FF;
            --ink: #12233D;
            --ink-soft: #4F6381;
            --muted: #8093AD;
            --line: #D9E6F6;
            --ok: #12A37F;
            --danger-bg: #FFF1F0;
            --danger-text: #B42318;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--ink);
            background: var(--blue-50);
            -webkit-font-smoothing: antialiased;
        }

        #auth { min-height: 100vh; display: flex; background: #fff; }

        /* ---------- KIRI: FORM ---------- */
        .auth-left {
            flex: 0 0 46%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px clamp(24px, 5vw, 80px);
            background:
                radial-gradient(circle at 0% 0%, var(--blue-100) 0, transparent 38%),
                #fff;
        }

        .auth-form-wrap { width: 100%; max-width: 400px; }

        .brand { display: flex; align-items: center; gap: 14px; margin-bottom: 40px; }

        .brand-mark {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 10px 28px rgba(26, 95, 184, .14);
            overflow: hidden;
        }
        .brand-mark img { width: 44px; height: 44px; object-fit: contain; display: block; }

        .brand-name {
            font-weight: 800;
            font-size: 24px;
            letter-spacing: -.04em;
            color: var(--navy);
        }

        .auth-title {
            font-weight: 800;
            font-size: clamp(30px, 3vw, 38px);
            letter-spacing: -.045em;
            line-height: 1.12;
            color: var(--navy);
            margin: 0 0 12px;
        }

        .auth-subtitle {
            font-size: 14px;
            line-height: 1.75;
            color: var(--ink-soft);
            margin: 0 0 28px;
            max-width: 38ch;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .alert-danger { background: var(--danger-bg); color: var(--danger-text); border: 1px solid #FAD4D0; }

        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #2A3F5F;
            margin-bottom: 8px;
        }

        .field-input-wrap { position: relative; }

        .field input {
            width: 100%;
            height: 54px;
            border: 1.5px solid var(--line);
            border-radius: 15px;
            padding: 0 48px 0 48px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink);
            background: var(--blue-50);
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .field input::placeholder { color: #9FB0C7; }
        .field input:hover { border-color: var(--blue-200); }
        .field input:focus {
            outline: none;
            border-color: var(--blue-500);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(47, 128, 232, .16);
        }

        .field-icon {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--blue-400);
            font-size: 17px;
            pointer-events: none;
            transition: color .2s ease;
        }
        .field-input-wrap:focus-within .field-icon { color: var(--blue-500); }

        .toggle-eye {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 11px;
            background: transparent;
            color: var(--muted);
            font-size: 17px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background .2s ease, color .2s ease;
        }
        .toggle-eye:hover { background: var(--blue-100); color: var(--blue-700); }
        .toggle-eye:focus-visible { outline: 2px solid var(--blue-500); outline-offset: 1px; }

        /* Indikator kekuatan */
        .strength { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .strength-bars { display: flex; gap: 5px; flex: 1; }
        .strength-bars i {
            height: 5px;
            flex: 1;
            border-radius: 5px;
            background: var(--blue-100);
            transition: background .25s ease;
        }
        .strength-label { font-size: 12px; font-weight: 600; color: var(--muted); min-width: 52px; text-align: right; }
        .strength[data-level="1"] i:nth-child(-n+1) { background: #E5484D; }
        .strength[data-level="2"] i:nth-child(-n+2) { background: #F5A524; }
        .strength[data-level="3"] i:nth-child(-n+3) { background: var(--blue-500); }
        .strength[data-level="4"] i:nth-child(-n+4) { background: var(--ok); }

        .btn-submit {
            width: 100%;
            min-height: 56px;
            border: 0;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--blue-500) 0%, var(--blue-700) 100%);
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            box-shadow: 0 14px 28px rgba(26, 95, 184, .3), inset 0 1px 0 rgba(255, 255, 255, .25);
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }
        .btn-submit:hover { transform: translateY(-2px); filter: brightness(1.06); box-shadow: 0 18px 32px rgba(26, 95, 184, .34), inset 0 1px 0 rgba(255, 255, 255, .25); }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:focus-visible { outline: 3px solid var(--blue-200); outline-offset: 2px; }

        .back-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-soft);
            text-decoration: none;
            transition: color .2s ease;
        }
        .back-login:hover { color: var(--blue-700); }

        /* ---------- KANAN: PANEL BIRU ---------- */
        .auth-right {
            flex: 1;
            min-width: 0;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(34px, 4.5vw, 64px);
            margin: 12px 12px 12px 0;
            border-radius: 32px;
            overflow: hidden;
            isolation: isolate;
            color: #fff;
            background:
                radial-gradient(circle at 85% 8%, rgba(90, 162, 242, .55) 0, transparent 42%),
                radial-gradient(circle at 5% 100%, rgba(47, 128, 232, .45) 0, transparent 45%),
                linear-gradient(155deg, var(--navy) 0%, var(--blue-900) 55%, var(--blue-700) 100%);
        }

        /* cincin orbit */
        .orbit {
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            border: 1px solid rgba(187, 217, 250, .22);
            pointer-events: none;
        }
        .orbit.o1 { width: 520px; height: 520px; right: -190px; top: -170px; }
        .orbit.o2 { width: 340px; height: 340px; right: -100px; top: -80px; border-color: rgba(187, 217, 250, .32); }
        .orbit.o3 { width: 260px; height: 260px; left: -110px; bottom: -90px; background: rgba(90, 162, 242, .12); border: 0; }

        .right-top { display: flex; align-items: center; gap: 12px; }
        .right-top .dot {
            width: 38px; height: 38px; border-radius: 12px;
            display: grid; place-items: center;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .22);
            backdrop-filter: blur(6px);
            font-size: 17px;
        }
        .right-top span { font-size: 14px; font-weight: 600; color: var(--blue-100); }

        /* kartu syarat kata sandi */
        .rules-card {
            align-self: flex-start;
            width: min(100%, 400px);
            margin: 36px 0;
            padding: 24px;
            border-radius: 24px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .22);
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 60px rgba(4, 20, 45, .3);
        }
        .rules-card h2 { margin: 0 0 4px; font-size: 16px; font-weight: 700; }
        .rules-card > p { margin: 0 0 18px; font-size: 12.5px; color: var(--blue-200); line-height: 1.6; }

        .rules { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px; }
        .rules li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: var(--blue-200);
            transition: color .25s ease;
        }
        .rules li .tick {
            width: 24px; height: 24px; flex-shrink: 0;
            border-radius: 50%;
            display: grid; place-items: center;
            font-size: 13px;
            border: 1.5px solid rgba(187, 217, 250, .45);
            color: transparent;
            transition: background .25s ease, border-color .25s ease, color .25s ease, transform .25s ease;
        }
        .rules li.ok { color: #fff; }
        .rules li.ok .tick { background: #34D3A5; border-color: #34D3A5; color: var(--navy); transform: scale(1.08); }

        .right-quote { max-width: 460px; }
        .right-quote p {
            font-weight: 800;
            font-size: clamp(26px, 2.7vw, 38px);
            line-height: 1.18;
            letter-spacing: -.045em;
            margin: 0 0 14px;
        }
        .right-quote span { display: block; max-width: 380px; font-size: 13.5px; line-height: 1.8; color: var(--blue-200); }

        /* ---------- RESPONSIF ---------- */
        @media (min-width: 1400px) {
            .auth-left { flex-basis: 44%; }
        }
        @media (max-width: 900px) {
            .auth-right { display: none; }
            .auth-left { flex: 1; padding: 40px 26px; }
            .auth-form-wrap { max-width: 430px; }
        }
        @media (max-width: 480px) {
            .auth-left { padding: 30px 22px; }
            .brand { margin-bottom: 34px; }
            .brand-mark { width: 54px; height: 54px; border-radius: 16px; }
            .brand-mark img { width: 40px; height: 40px; }
            .auth-title { font-size: 29px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>

<body>

<div id="auth">

    {{-- ========== KIRI: FORM ========== --}}
    <div class="auth-left">
        <div class="auth-form-wrap">

            <div class="brand">
                <div class="brand-mark">
                    <img src="{{ asset('assets/img/LOGO.jfif') }}" alt="Logo TARASA">
                </div>
                <div class="brand-name">TARASA</div>
            </div>

            <h1 class="auth-title">Buat kata sandi baru</h1>

            <p class="auth-subtitle">
                Masukkan email akun Anda, lalu tentukan kata sandi baru untuk masuk ke TARASA.
            </p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                {{-- EMAIL --}}
                <div class="field">
                    <label for="email">Email</label>
                    <div class="field-input-wrap">
                        <span class="field-icon"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                {{-- PASSWORD BARU --}}
                <div class="field">
                    <label for="password">Kata sandi baru</label>
                    <div class="field-input-wrap">
                        <span class="field-icon"><i class="bi bi-lock"></i></span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="toggle-eye" data-target="password" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <div class="strength" id="strength" data-level="0" aria-live="polite">
                        <div class="strength-bars"><i></i><i></i><i></i><i></i></div>
                        <span class="strength-label" id="strengthLabel">&nbsp;</span>
                    </div>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <div class="field-input-wrap">
                        <span class="field-icon"><i class="bi bi-shield-lock"></i></span>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ketik ulang kata sandi baru"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="toggle-eye" data-target="password_confirmation" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-check2-circle"></i>
                    Simpan kata sandi
                </button>
            </form>

            <a href="{{ route('login') }}" class="back-login">
                <i class="bi bi-arrow-left"></i>
                Kembali ke halaman login
            </a>

        </div>
    </div>

    {{-- ========== KANAN: PANEL BIRU ========== --}}
    <div class="auth-right">

        <span class="orbit o1"></span>
        <span class="orbit o2"></span>
        <span class="orbit o3"></span>

        <div class="right-top">
            <div class="dot"><i class="bi bi-shield-check"></i></div>
            <span>Sistem TARASA</span>
        </div>

        <div class="rules-card">
            <h2>Syarat kata sandi</h2>
            <p>Centang akan menyala otomatis saat Anda mengetik.</p>

            <ul class="rules">
                <li data-rule="length"><span class="tick"><i class="bi bi-check-lg"></i></span>Minimal 8 karakter</li>
                <li data-rule="case"><span class="tick"><i class="bi bi-check-lg"></i></span>Ada huruf besar dan huruf kecil</li>
                <li data-rule="number"><span class="tick"><i class="bi bi-check-lg"></i></span>Ada angka atau simbol</li>
                <li data-rule="match"><span class="tick"><i class="bi bi-check-lg"></i></span>Kedua kolom kata sandi sama</li>
            </ul>
        </div>

        <div class="right-quote">
            <p>Akun aman, data nasabah tetap terlindungi.</p>
            <span>Pilih kata sandi yang mudah Anda ingat, tetapi sulit ditebak orang lain.</span>
        </div>

    </div>

</div>

<script>
(function () {
    var pw = document.getElementById('password');
    var cf = document.getElementById('password_confirmation');
    var strength = document.getElementById('strength');
    var label = document.getElementById('strengthLabel');
    var names = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'];

    function setRule(name, ok) {
        var el = document.querySelector('[data-rule="' + name + '"]');
        if (el) el.classList.toggle('ok', ok);
    }

    function check() {
        var v = pw.value;
        var rLength = v.length >= 8;
        var rCase = /[a-z]/.test(v) && /[A-Z]/.test(v);
        var rNum = /[0-9]/.test(v) || /[^A-Za-z0-9]/.test(v);
        var rMatch = v.length > 0 && v === cf.value;

        setRule('length', rLength);
        setRule('case', rCase);
        setRule('number', rNum);
        setRule('match', rMatch);

        var level = v.length === 0 ? 0 : Math.max(1, [rLength, rCase, rNum, v.length >= 12].filter(Boolean).length);
        strength.setAttribute('data-level', level);
        label.textContent = names[level] || '\u00A0';
    }

    pw.addEventListener('input', check);
    cf.addEventListener('input', check);

    document.querySelectorAll('.toggle-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    check();
})();
</script>

</body>

</html>
