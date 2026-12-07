@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .tarasa-page {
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
        --line: #D9E6F6;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        color: var(--ink);
    }

    .tarasa-page .page-title h3 {
        font-weight: 800;
        letter-spacing: -.04em;
        color: var(--navy);
    }

    /* ---------- HERO ---------- */
    .t-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border-radius: 28px;
        padding: clamp(28px, 4vw, 56px);
        color: #fff;
        background:
            radial-gradient(circle at 85% 8%, rgba(90, 162, 242, .55) 0, transparent 42%),
            radial-gradient(circle at 5% 100%, rgba(47, 128, 232, .45) 0, transparent 45%),
            linear-gradient(155deg, var(--navy) 0%, var(--blue-900) 55%, var(--blue-700) 100%);
        box-shadow: 0 24px 50px rgba(15, 61, 122, .22);
    }

    .t-hero .orbit {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        border: 1px solid rgba(187, 217, 250, .22);
        pointer-events: none;
    }
    .t-hero .o1 { width: 480px; height: 480px; right: -170px; top: -170px; }
    .t-hero .o2 { width: 300px; height: 300px; right: -80px; top: -80px; border-color: rgba(187, 217, 250, .32); }
    .t-hero .o3 { width: 240px; height: 240px; left: -100px; bottom: -100px; background: rgba(90, 162, 242, .12); border: 0; }

    .t-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--blue-100);
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .22);
        margin-bottom: 20px;
    }

    .t-hero h1 {
        font-weight: 800;
        font-size: clamp(34px, 4vw, 52px);
        letter-spacing: -.05em;
        line-height: 1.05;
        color: #fff;
        margin: 0 0 8px;
    }

    .t-hero .t-tagline {
        font-size: 17px;
        font-weight: 600;
        color: var(--blue-200);
        margin: 0 0 22px;
    }

    .t-hero p.t-text {
        font-size: 14.5px;
        line-height: 1.85;
        color: var(--blue-100);
        max-width: 62ch;
        margin: 0 0 16px;
    }
    .t-hero p.t-text strong { color: #fff; }

    .t-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
    .t-tags span {
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        color: #fff;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .24);
    }

    /* kartu kaca di hero */
    .t-glass {
        padding: 28px 24px;
        border-radius: 24px;
        text-align: center;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .22);
        backdrop-filter: blur(14px);
        box-shadow: 0 30px 60px rgba(4, 20, 45, .3);
    }
    .t-glass .t-logo {
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        display: grid;
        place-items: center;
        border-radius: 22px;
        font-size: 34px;
        color: var(--navy);
        background: #fff;
        box-shadow: 0 12px 28px rgba(4, 20, 45, .28);
    }
    .t-glass h4 { font-weight: 800; letter-spacing: -.03em; color: #fff; margin: 0 0 6px; }
    .t-glass p { font-size: 13px; color: var(--blue-200); margin: 0 0 20px; }
    .t-glass .t-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 16px;
        font-size: 13.5px;
        font-weight: 600;
        color: #fff;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .2);
    }
    .t-glass .t-badge i { color: #34D3A5; font-size: 18px; }

    /* ---------- KARTU FITUR ---------- */
    .t-card {
        height: 100%;
        padding: 26px;
        border-radius: 22px;
        background: #fff;
        border: 1px solid var(--line);
        box-shadow: 0 10px 28px rgba(26, 95, 184, .07);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .t-card:hover {
        transform: translateY(-3px);
        border-color: var(--blue-200);
        box-shadow: 0 18px 36px rgba(26, 95, 184, .13);
    }

    .t-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        font-size: 22px;
        margin-bottom: 18px;
        color: #fff;
        background: linear-gradient(135deg, var(--blue-500) 0%, var(--blue-700) 100%);
        box-shadow: 0 10px 20px rgba(26, 95, 184, .26), inset 0 1px 0 rgba(255, 255, 255, .25);
    }

    .t-card h5 { font-weight: 800; letter-spacing: -.02em; color: var(--navy); margin: 0 0 8px; }
    .t-card p { font-size: 13.5px; line-height: 1.75; color: var(--ink-soft); margin: 0; }

    /* ---------- TEKNOLOGI ---------- */
    .t-tech {
        padding: clamp(24px, 3vw, 40px);
        border-radius: 24px;
        background: var(--blue-50);
        border: 1px solid var(--line);
    }
    .t-tech .t-head { text-align: center; margin-bottom: 28px; }
    .t-tech h4 { font-weight: 800; letter-spacing: -.03em; color: var(--navy); margin: 0 0 6px; }
    .t-tech .t-head p { font-size: 13.5px; color: var(--ink-soft); margin: 0; }

    .t-tech-item {
        height: 100%;
        padding: 22px 12px;
        text-align: center;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--line);
    }
    .t-tech-item i { font-size: 30px; color: var(--blue-500); }
    .t-tech-item h6 { font-weight: 800; color: var(--navy); margin: 10px 0 2px; }
    .t-tech-item small { font-size: 12.5px; color: var(--ink-soft); }

    @media (prefers-reduced-motion: reduce) {
        .tarasa-page *, .tarasa-page *::before { transition-duration: .01ms !important; }
    }
</style>

<div class="page-heading tarasa-page">

    {{-- HEADER --}}
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>About Us</h3>
                <p class="text-subtitle text-muted">
                    Mengenal lebih dekat TARASA
                </p>
            </div>
        </div>
    </div>

    {{-- HERO --}}
    <section class="section">
        <div class="t-hero">
            <span class="orbit o1"></span>
            <span class="orbit o2"></span>
            <span class="orbit o3"></span>

            <div class="row align-items-center">

                {{-- KIRI --}}
                <div class="col-lg-7">

                    <span class="t-pill">
                        <i class="bi bi-info-circle"></i>
                        Tentang TARASA
                    </span>

                    <h1>TARASA</h1>
                    <p class="t-tagline">Tarub Akses Nasabah</p>

                    <p class="t-text">
                        TARASA merupakan sistem informasi berbasis website
                        yang dikembangkan untuk membantu
                        <strong>BUMDesma Tarub LKD</strong> dalam melakukan
                        pengelolaan data nasabah secara lebih terstruktur,
                        efektif, dan mudah diakses.
                    </p>

                    <p class="t-text">
                        Melalui TARASA, proses pengelolaan data nasabah
                        dapat dilakukan secara terpusat, mulai dari
                        pencatatan, pencarian, pembaruan, hingga
                        penyajian informasi data nasabah.
                    </p>

                    <div class="t-tags">
                        <span>Laravel</span>
                        <span>MVC</span>
                        <span>MySQL</span>
                        <span>Bootstrap</span>
                    </div>

                </div>

                {{-- KANAN --}}
                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="t-glass">
                        <div class="t-logo"><i class="bi bi-building"></i></div>

                        <h4>BUMDesma Tarub LKD</h4>
                        <p>Sistem Informasi Pengelolaan Data Nasabah</p>

                        <div class="t-badge">
                            <i class="bi bi-shield-check"></i>
                            Pengelolaan Data Terstruktur
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- FITUR / TUJUAN --}}
    <section class="section">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="t-card">
                    <div class="t-icon"><i class="bi bi-database"></i></div>
                    <h5>Pengelolaan Data</h5>
                    <p>
                        Membantu pengelolaan data nasabah agar lebih
                        terstruktur dan mudah dikelola.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="t-card">
                    <div class="t-icon"><i class="bi bi-search"></i></div>
                    <h5>Akses Informasi</h5>
                    <p>
                        Memudahkan pengguna dalam mencari dan melihat
                        informasi data nasabah dengan lebih cepat.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="t-card">
                    <div class="t-icon"><i class="bi bi-diagram-3"></i></div>
                    <h5>Sistem Terintegrasi</h5>
                    <p>
                        Menggunakan konsep MVC untuk memisahkan data,
                        tampilan, dan proses aplikasi.
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- TEKNOLOGI --}}
    <section class="section">
        <div class="t-tech">

            <div class="t-head">
                <h4>Teknologi yang Digunakan</h4>
                <p>Teknologi yang mendukung pengembangan sistem TARASA</p>
            </div>

            <div class="row g-3">

                <div class="col-6 col-md-3">
                    <div class="t-tech-item">
                        <i class="bi bi-code-slash"></i>
                        <h6>Laravel</h6>
                        <small>Framework</small>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="t-tech-item">
                        <i class="bi bi-diagram-3"></i>
                        <h6>MVC</h6>
                        <small>Arsitektur Sistem</small>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="t-tech-item">
                        <i class="bi bi-database"></i>
                        <h6>MySQL</h6>
                        <small>Database</small>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="t-tech-item">
                        <i class="bi bi-bootstrap"></i>
                        <h6>Bootstrap</h6>
                        <small>User Interface</small>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

@endsection
