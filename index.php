<?php
session_start();
include 'koneksi.php';

$sudah_main = false;

if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $hari_ini = date('Y-m-d');
    $query = "SELECT last_kuis_date FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    if($result && mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
        $sudah_main = ($data['last_kuis_date'] == $hari_ini);
    }
}

if (isset($_POST['kirim']) && isset($_SESSION['nama'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    if (!empty($pesan)) {
        mysqli_query($conn, "INSERT INTO ulasan (nama, pesan, rating) VALUES ('$nama', '$pesan', '$rating')");
        header("Location: index.php#ulasan");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GerakSehat — Ortopedi Modern</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GerakSehat/style.css">
    <style>
        :root {
            --navy: #08112b;
            --navy-mid: #0f1f45;
            --teal: #00c9a7;
            --teal-light: #00e5bf;
            --blue: #2563eb;
            --blue-light: #3b82f6;
            --white: #f0f4ff;
            --gray: #8896b3;
            --card-bg: #111d3a;
            --card-border: rgba(0,201,167,0.15);
            --radius: 20px;
            --transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ── HERO ─────────────────────────────────────────── */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            padding: 120px 20px 80px;
        }

        .hero-canvas {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(201, 70, 0, 0.12);
            border: 1px solid rgba(0,201,167,0.3);
            border-radius: 100px;
            padding: 8px 20px;
            font-size: 13px;
            color: var(--teal);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.8s var(--transition) both;
        }

        .hero-badge::before {
            content: '';
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--teal);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.4); }
        }

        .hero-logo-img {
            width: 110px;
            height: 110px;
            border-radius: 28px;
            object-fit: cover;
            border: 3px solid rgba(0,201,167,0.3);
            box-shadow: 0 0 60px rgba(0,201,167,0.2);
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.8s 0.1s var(--transition) both;
        }

        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(3rem, 9vw, 7rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.8s 0.2s var(--transition) both;
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--teal), var(--blue-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            color: var(--gray);
            max-width: 520px;
            margin: 20px auto 40px;
            font-weight: 300;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.8s 0.3s var(--transition) both;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.8s 0.4s var(--transition) both;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--teal), #00a890);
            color: var(--navy);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 32px;
            border-radius: 100px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.02em;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(0,201,167,0.35);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.06);
            color: var(--white);
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 15px;
            padding: 14px 32px;
            border-radius: 100px;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.12);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.25);
        }

        /* ── STATS STRIP ──────────────────────────────────── */
        .stats-strip {
            background: var(--navy-mid);
            border-top: 1px solid rgba(255,255,255,0.06);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 32px 40px;
        }

        .stats-strip-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-around;
            gap: 24px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--teal);
            line-height: 1;
        }

        .stat-label {
            font-size: 13px;
            color: var(--gray);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── SECTION ──────────────────────────────────────── */
        .section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 100px 24px;
        }

        .section-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 16px;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
        }

        .section-sub {
            color: var(--gray);
            font-size: 1.05rem;
            max-width: 520px;
            margin-bottom: 56px;
            font-weight: 300;
        }

        /* ── PENYAKIT GRID ────────────────────────────────── */
        .disease-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .disease-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 32px;
            position: relative;
            overflow: hidden;
            transition: all var(--transition);
            cursor: default;
            opacity: 0;
            transform: translateY(30px);
        }

        .disease-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .disease-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--teal), var(--blue-light));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform var(--transition);
        }

        .disease-card:hover::before { transform: scaleX(1); }

        .disease-card:hover {
            border-color: rgba(0,201,167,0.35);
            transform: translateY(-6px);
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
        }

        .disease-num {
            font-family: 'Syne', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: rgba(0,201,167,0.1);
            line-height: 1;
            margin-bottom: 12px;
        }

        .disease-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--white);
        }

        .disease-card p {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .disease-card p strong {
            color: rgba(0,201,167,0.9);
            font-weight: 500;
        }

        .link-arrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--teal);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: gap 0.2s ease;
        }

        .link-arrow:hover { gap: 14px; }
        .link-arrow svg { flex-shrink: 0; }

        /* ── SKRINING ─────────────────────────────────────── */
        .skrining-wrap {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            overflow: hidden;
        }

        .locked-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: rgba(37,99,235,0.15);
            border-bottom: 1px solid rgba(37,99,235,0.25);
            padding: 20px 32px;
            flex-wrap: wrap;
        }

        .locked-banner p {
            color: var(--white);
            font-size: 15px;
        }

        .locked-banner p span { color: var(--gray); font-size: 13px; display: block; }

        .skrining-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1px;
            background: rgba(255,255,255,0.05);
        }

        .skrining-item {
            background: var(--card-bg);
            padding: 36px 28px;
            transition: background var(--transition);
            position: relative;
        }

        .skrining-item:hover { background: #162040; }

        .skrining-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            background: rgba(0,201,167,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .skrining-item h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .skrining-item p {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .btn-skrining {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,201,167,0.12);
            color: var(--teal);
            border: 1px solid rgba(0,201,167,0.25);
            border-radius: 100px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-skrining:hover {
            background: var(--teal);
            color: var(--navy);
            border-color: var(--teal);
        }

        /* ── KUIS ─────────────────────────────────────────── */
        .kuis-box {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 48px;
            text-align: center;
        }

        .kuis-start-icon {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal), var(--blue));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
        }

        #soalTeks {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--white);
        }

        .kuis-options {
            display: grid;
            gap: 12px;
            max-width: 500px;
            margin: 0 auto 24px;
        }

        .kuis-option-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--white);
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
        }

        .kuis-option-btn:hover {
            background: rgba(0,201,167,0.12);
            border-color: var(--teal);
            color: var(--teal);
        }

        .kuis-option-btn.correct {
            background: rgba(0,201,167,0.2);
            border-color: var(--teal);
            color: var(--teal);
        }

        .kuis-option-btn.wrong {
            background: rgba(239,68,68,0.15);
            border-color: #ef4444;
            color: #ef4444;
        }

        .kuis-progress {
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-bottom: 28px;
        }

        .kuis-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            transition: all 0.3s;
        }

        .kuis-dot.active { background: var(--teal); width: 24px; border-radius: 4px; }
        .kuis-dot.done { background: rgba(0,201,167,0.5); }

        .alert-done {
            background: rgba(0,201,167,0.1);
            border: 1px solid rgba(0,201,167,0.25);
            border-radius: 16px;
            padding: 28px;
            text-align: center;
            color: var(--teal);
            font-size: 1rem;
        }

        /* ── ULASAN ───────────────────────────────────────── */
        .ulasan-form-wrap {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 36px;
            margin-bottom: 40px;
        }

        .ulasan-form-wrap label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .ulasan-form-wrap select,
        .ulasan-form-wrap textarea {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            padding: 12px 16px;
            margin-bottom: 16px;
            transition: border-color 0.25s;
        }

        .ulasan-form-wrap select:focus,
        .ulasan-form-wrap textarea:focus {
            outline: none;
            border-color: var(--teal);
        }

        .ulasan-form-wrap textarea { resize: vertical; min-height: 110px; }

        .ulasan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .ulasan-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 28px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            transform: translateY(24px);
        }

        .ulasan-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .ulasan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }

        .ulasan-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .ulasan-avatar {
            width: 48px; height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(0,201,167,0.3);
        }

        .ulasan-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            color: var(--teal);
        }

        .ulasan-rating { font-size: 14px; }

        .ulasan-text {
            color: var(--gray);
            font-size: 14px;
            font-style: italic;
            line-height: 1.7;
        }

        /* ── MODAL ────────────────────────────────────────── */
        #modal-skrining {
            background: #0d1c3a;
            border: 1px solid rgba(0,201,167,0.2);
            border-radius: 24px;
            padding: 0;
            width: 90%;
            max-width: 820px;
            max-height: 90vh;
            box-shadow: 0 40px 100px rgba(0,0,0,0.7);
            /* Tengah layar */
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            margin: 0;
        }

        #modal-skrining::backdrop {
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(6px);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .modal-header span {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1rem;
        }

        .modal-close {
            background: rgba(255,255,255,0.08);
            border: none;
            width: 36px; height: 36px;
            border-radius: 50%;
            font-size: 20px;
            color: var(--white);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }

        .modal-close:hover { background: rgba(255,255,255,0.15); }

        /* ── FOOTER ───────────────────────────────────────── */
        footer {
            background: var(--navy-mid);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 40px 24px;
            text-align: center;
        }

        footer .footer-logo {
            font-family: 'Syne', sans-serif;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--teal);
            margin-bottom: 8px;
        }

        footer p { color: var(--gray); font-size: 14px; }

        /* ── ANIMATIONS ───────────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .transition-card { transition: opacity 0.6s ease, transform 0.6s ease; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Modal Skrining -->
<dialog id="modal-skrining">
    <div class="modal-header">
        <span>🩺 Kalkulator Skrining</span>
        <button class="modal-close" onclick="document.getElementById('modal-skrining').close()">✕</button>
    </div>
    <iframe id="iframe-kalkulator" style="width:100%; height:72vh; border:none; display:block;"></iframe>
</dialog>

<!-- ░░ HERO ░░ -->
<header id="beranda" class="hero">
    <canvas class="hero-canvas" id="heroCanvas"></canvas>

    <div class="hero-badge">
        <span></span> Layanan Kesehatan Ortopedi Digital
    </div>

    <img src="Assets/images/ORTOPEDIC.jpg" alt="GerakSehat" class="hero-logo-img">

    <h1>Gerak<span>Sehat</span></h1>

    <p>Solusi Ortopedi Modern untuk Tulang dan Sendi yang Lebih Kuat.</p>

    <div class="hero-actions">
        <a href="#penyakit" class="btn-primary">
            Mulai Eksplorasi
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        <a href="#skrining" class="btn-ghost">Skrining Sekarang</a>
    </div>
</header>

<!-- Stats Strip -->
<div class="stats-strip">
    <div class="stats-strip-inner">
        <div class="stat-item">
            <div class="stat-num" data-target="5">0</div>
            <div class="stat-label">Kategori Penyakit</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-target="4">0</div>
            <div class="stat-label">Kalkulator Skrining</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-target="10">0</div>
            <div class="stat-label">Soal Kuis Kesehatan</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-target="100" data-suffix="%">0</div>
            <div class="stat-label">Gratis untuk Semua</div>
        </div>
    </div>
</div>

<!-- ░░ PENYAKIT ░░ -->
<div class="section" id="penyakit">
    <div class="section-tag">📋 Edukasi Kesehatan</div>
    <h2 class="section-title">Informasi Penyakit Ortopedi</h2>
    <p class="section-sub">Pelajari berbagai kondisi ortopedi yang umum terjadi dan cara penanganannya.</p>

    <div class="disease-grid">
        <div class="disease-card">
            <div class="disease-num">01</div>
            <h3>Gangguan Sendi & Tulang Belakang</h3>
            <p>Edukasi kondisi kronis seperti <strong>Osteoartritis</strong>, <strong>HNP</strong>, dan <strong>Skoliosis</strong>.</p>
            <a href="Pages/gangguanSendi.php" class="link-arrow" target="_blank">
                Pelajari Selengkapnya
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="disease-card">
            <div class="disease-num">02</div>
            <h3>Cedera Akut (Trauma)</h3>
            <p>Penanganan cepat untuk <strong>Fraktur</strong>, <strong>Dislokasi</strong>, dan <strong>Sprain & Strain</strong>.</p>
            <a href="Pages/cederaAkut.php" class="link-arrow" target="_blank">
                Pelajari Selengkapnya
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="disease-card">
            <div class="disease-num">03</div>
            <h3>Masalah Jaringan Lunak & Tendon</h3>
            <p>Gangguan saraf dan otot seperti <strong>CTS</strong> dan <strong>Tendinitis</strong>.</p>
            <a href="Pages/jaringanLunak.php" class="link-arrow" target="_blank">
                Pelajari Selengkapnya
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="disease-card">
            <div class="disease-num">04</div>
            <h3>Penyakit Metabolik & Degeneratif</h3>
            <p>Memahami <strong>Osteoporosis</strong> dan gangguan pertumbuhan tulang seperti <strong>Rakitis</strong>.</p>
            <a href="Pages/metabolikDegeneratif.php" class="link-arrow" target="_blank">
                Pelajari Selengkapnya
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="disease-card">
            <div class="disease-num">05</div>
            <h3>Infeksi & Tumor</h3>
            <p>Waspadai <strong>Osteomielitis</strong> dan <strong>Sarkoma Ewing</strong>.</p>
            <a href="Pages/infeksiTumor.php" class="link-arrow" target="_blank">
                Pelajari Selengkapnya
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</div>

<!-- ░░ SKRINING ░░ -->
<div style="background: linear-gradient(180deg, var(--navy) 0%, #0a1830 100%); padding: 1px 0;">
<div class="section" id="skrining">
    <div class="section-tag">🔬 Deteksi Dini</div>
    <h2 class="section-title">Kalkulator Skrining Kesehatan</h2>
    <p class="section-sub">Deteksi awal kondisi ortopedi Anda dengan kalkulator berbasis gejala.</p>

    <div class="skrining-wrap">
        <?php if(!isset($_SESSION['nama'])): ?>
        <div class="locked-banner">
            <div>
                <p>🔒 Fitur ini khusus untuk member terdaftar.</p>
                <p><span>Login untuk mengakses seluruh kalkulator skrining.</span></p>
            </div>
            <a href="login.php" class="btn-primary">Login Sekarang</a>
        </div>
        <?php endif; ?>

        <div class="skrining-grid <?= !isset($_SESSION['nama']) ? 'locked' : '' ?>">
            <div class="skrining-item">
                <div class="skrining-icon">🦴</div>
                <h3>Sendi & Tulang</h3>
                <p>Skrining nyeri sendi, kaku, dan gangguan tulang belakang.</p>
                <button class="btn-skrining" onclick="bukaKalkulator('kalkulator/kalkulator.Sendi.php')">
                    Mulai Skrining →
                </button>
            </div>

            <div class="skrining-item">
                <div class="skrining-icon">⚡</div>
                <h3>Cedera Akut</h3>
                <p>Deteksi awal cedera akibat jatuh, benturan, atau aktivitas berat.</p>
                <button class="btn-skrining" onclick="bukaKalkulator('kalkulator/Kalkulator.Cedera.php')">
                    Mulai Skrining →
                </button>
            </div>

            <div class="skrining-item">
                <div class="skrining-icon">💪</div>
                <h3>Jaringan Lunak</h3>
                <p>Skrining gangguan tendon, otot, dan saraf ringan.</p>
                <button class="btn-skrining" onclick="bukaKalkulator('kalkulator/kalkulator.Jaringan.php')">
                    Mulai Skrining →
                </button>
            </div>

            <div class="skrining-item">
                <div class="skrining-icon">🧬</div>
                <h3>Metabolik</h3>
                <p>Deteksi awal osteoporosis dan gangguan metabolik tulang.</p>
                <button class="btn-skrining" onclick="bukaKalkulator('kalkulator/kalkulatorMetabolik.php')">
                    Mulai Skrining →
                </button>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ░░ KUIS ░░ -->
<div class="section" id="kuis">
    <div class="section-tag">🎯 Uji Pengetahuan</div>
    <h2 class="section-title">Kuis Kesehatan Harian</h2>
    <p class="section-sub">Uji pengetahuan ortopedi Anda. Tersedia setiap hari!</p>

    <div class="kuis-box">
        <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="kuis-start-icon">🔒</div>
            <p id="soalTeks">Login untuk mulai bermain kuis!</p>
            <a href="login.php" class="btn-primary" style="display:inline-flex; margin:0 auto;">Login untuk Kuis</a>

        <?php elseif(isset($sudah_main) && $sudah_main): ?>
            <div class="alert-done">
                <div style="font-size:3rem; margin-bottom:12px;">✅</div>
                <strong>Hebat! Kuis hari ini sudah selesai.</strong>
                <p style="margin-top:8px; color:var(--gray);">Kembali besok untuk soal baru 😊</p>
            </div>

        <?php else: ?>
            <div id="gameArea">
                <div id="kuis-progress" class="kuis-progress"></div>
                <div id="kuis-container" style="text-align: center;">
                    <div class="kuis-start-icon">🧠</div>
                    <p id="soalTeks">Siap menguji pengetahuan ortopedi Anda?</p>
                    <div id="opsiArea">
                        <button onclick="mulaiKuis()" class="btn-primary" style="display:inline-flex; margin:0 auto;">
                            Mulai Kuis Sekarang 🚀
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ░░ ULASAN ░░ -->
<div style="background: #0a1830;">
<div class="section" id="ulasan">
    <div class="section-tag">💬 Komunitas</div>
    <h2 class="section-title">Ulasan Pengguna</h2>
    <p class="section-sub">Apa kata mereka tentang GerakSehat?</p>

    <?php if(isset($_SESSION['nama'])): ?>
    <div class="ulasan-form-wrap">
        <form method="POST" action="">
            <input type="hidden" name="nama" value="<?= htmlspecialchars($_SESSION['nama']); ?>">
            <label for="rating">Rating Anda</label>
            <select name="rating" id="rating">
                <option value="5">⭐⭐⭐⭐⭐ — Sangat Puas</option>
                <option value="4">⭐⭐⭐⭐ — Puas</option>
                <option value="3">⭐⭐⭐ — Cukup</option>
                <option value="2">⭐⭐ — Kurang</option>
                <option value="1">⭐ — Tidak Puas</option>
            </select>
            <label for="pesan">Ulasan</label>
            <textarea name="pesan" id="pesan" required placeholder="Ceritakan pengalaman Anda menggunakan GerakSehat..."></textarea>
            <button type="submit" name="kirim" class="btn-primary">Kirim Ulasan ✉️</button>
        </form>
    </div>
    <?php else: ?>
    <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 32px; text-align: center; margin-bottom: 40px;">
        <p style="color: var(--gray);">
            <a href="login.php" style="color: var(--teal); font-weight: 700; text-decoration: none;">Login</a>
            untuk memberikan ulasan Anda.
        </p>
    </div>
    <?php endif; ?>

    <div class="ulasan-grid">
        <?php
        $query = mysqli_query($conn, "
            SELECT ulasan.*, users.foto 
            FROM ulasan 
            JOIN users ON ulasan.nama = users.nama 
            ORDER BY ulasan.id DESC 
            LIMIT 6
        ");
        while($data = mysqli_fetch_array($query)):
        ?>
        <div class="ulasan-card">
            <div class="ulasan-header">
                <img class="ulasan-avatar"
                     src="uploads/<?= htmlspecialchars($data['foto']); ?>"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($data['nama']) ?>&background=00c9a7&color=08112b';"
                     alt="<?= htmlspecialchars($data['nama']); ?>">
                <div>
                    <div class="ulasan-name"><?= htmlspecialchars($data['nama']); ?></div>
                    <div class="ulasan-rating"><?= str_repeat('⭐', $data['rating']); ?></div>
                </div>
            </div>
            <p class="ulasan-text">"<?= htmlspecialchars($data['pesan']); ?>"</p>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</div>

<footer>
    <div class="footer-logo">GerakSehat</div>
    <p>&copy; 2026 GerakSehat — Dikembangkan oleh Kelompok 1</p>
</footer>

<script src="script.js"></script>
<script>
/* ── HERO CANVAS ─────────────────────────────── */
(function(){
    const canvas = document.getElementById('heroCanvas');
    if(!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, dots = [];

    function resize(){
        W = canvas.width = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }

    function initDots(){
        dots = [];
        for(let i = 0; i < 80; i++){
            dots.push({
                x: Math.random() * W,
                y: Math.random() * H,
                r: Math.random() * 2 + 0.5,
                vx: (Math.random() - 0.5) * 0.4,
                vy: (Math.random() - 0.5) * 0.4,
                opacity: Math.random() * 0.5 + 0.1
            });
        }
    }

    function draw(){
        ctx.clearRect(0, 0, W, H);
        dots.forEach(d => {
            d.x += d.vx; d.y += d.vy;
            if(d.x < 0 || d.x > W) d.vx *= -1;
            if(d.y < 0 || d.y > H) d.vy *= -1;
            ctx.beginPath();
            ctx.arc(d.x, d.y, d.r, 0, Math.PI*2);
            ctx.fillStyle = `rgba(0,201,167,${d.opacity})`;
            ctx.fill();
        });
        // Draw connections
        for(let i = 0; i < dots.length; i++){
            for(let j = i+1; j < dots.length; j++){
                const dx = dots[i].x - dots[j].x;
                const dy = dots[i].y - dots[j].y;
                const dist = Math.sqrt(dx*dx + dy*dy);
                if(dist < 120){
                    ctx.beginPath();
                    ctx.moveTo(dots[i].x, dots[i].y);
                    ctx.lineTo(dots[j].x, dots[j].y);
                    ctx.strokeStyle = `rgba(0,201,167,${0.08 * (1 - dist/120)})`;
                    ctx.lineWidth = 0.8;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(draw);
    }

    resize(); initDots(); draw();
    window.addEventListener('resize', () => { resize(); initDots(); });
})();

/* ── COUNTER ANIMATION ───────────────────────── */
function animateCounter(el){
    const target = parseInt(el.dataset.target);
    const suffix = el.dataset.suffix || '';
    let start = 0;
    const duration = 1500;
    const step = timestamp => {
        if(!start) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target) + suffix;
        if(progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}

const counterObs = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if(e.isIntersecting){ animateCounter(e.target); counterObs.unobserve(e.target); }
    });
}, { threshold: 0.5 });
document.querySelectorAll('.stat-num[data-target]').forEach(el => counterObs.observe(el));

/* ── SCROLL REVEAL ───────────────────────────── */
const revealObs = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
        if(e.isIntersecting){
            setTimeout(() => e.target.classList.add('visible'), i * 80);
            revealObs.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.disease-card, .ulasan-card').forEach(el => revealObs.observe(el));

/* ── KALKULATOR MODAL ────────────────────────── */
function bukaKalkulator(url){
    document.getElementById('iframe-kalkulator').src = url;
    document.getElementById('modal-skrining').showModal();
}
</script>
</body>
</html>