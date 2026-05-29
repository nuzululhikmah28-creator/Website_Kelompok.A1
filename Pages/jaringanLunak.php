<?php
session_start();
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/GerakSehat/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <title>Masalah Jaringan Lunak & Tendon - GerakSehat</title>
    <style>
        :root {
            --blue: #0f4c81;
            --blue-light: #1a6bba;
            --accent: #00875a;
            --accent2: #f59e0b;
            --soft: #e8f8f0;
            --soft2: #fff8e8;
            --ink: #17324d;
            --muted: #5f7084;
            --line: #dbe7f3;
            --white: #ffffff;
            --danger: #e53e3e;
            --success: #38a169;
            --bg: #f0f7ff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--ink);
        }

        /* ───── NAVBAR ───── */
        .top-navbar {
            position: fixed; top: 0; left: 0; width: 100%;
            min-height: 80px; display: flex; justify-content: space-between;
            align-items: center; background: var(--blue);
            padding: 0 40px 0 72px; z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .navbar-left img { width: min(306px, 58vw); height: 70px; object-fit: contain; display: block; }
        .btn-login {
            color: white; text-decoration: none; font-weight: 700;
            background: rgba(255,255,255,0.18); padding: 12px 22px;
            border-radius: 999px; transition: .3s; white-space: nowrap;
        }
        .btn-login:hover { background: rgba(255,255,255,0.3); }

        #burger-btn {
            position: fixed; top: 24px; left: 22px; z-index: 1001;
            width: 40px; height: 40px; border: 0; border-radius: 10px;
            background: rgba(255,255,255,0.14); color: white; font-size: 24px; cursor: pointer;
        }
        #sidebar {
            height: 100%; width: 0; position: fixed; z-index: 1002; top: 0; left: 0;
            background: var(--blue); overflow-x: hidden; transition: .35s;
            padding-top: 80px; box-shadow: 12px 0 30px rgba(0,0,0,0.18);
        }
        #close-btn { position: absolute; top: 14px; right: 22px; color: white; background: transparent; border: 0; font-size: 32px; cursor: pointer; }
        .sidebar-menu a { display: block; color: white; padding: 15px 30px; text-decoration: none; font-weight: 600; }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.12); }

        /* ───── SHELL ───── */
        .page-shell {
            width: min(1160px, calc(100% - 32px));
            margin: 108px auto 0; padding-bottom: 64px;
        }
        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            margin-bottom: 20px; color: var(--blue); text-decoration: none; font-weight: 800;
            transition: gap .2s;
        }
        .back-link:hover { gap: 14px; }

        /* ───── HERO ───── */
        .hero-panel {
            position: relative; overflow: hidden; border-radius: 24px;
            padding: 40px; background: linear-gradient(135deg, #0f4c81 0%, #1a6bba 60%, #0a9e6e 100%);
            color: white; box-shadow: 0 20px 60px rgba(15,76,129,0.3);
        }
        .hero-panel::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-inner { position: relative; display: grid; grid-template-columns: 1fr 260px; gap: 30px; align-items: center; }
        .hero-eyebrow { font-size: .82rem; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; opacity: .75; margin-bottom: 10px; }
        .hero-title { font-family: 'DM Serif Display', serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; margin-bottom: 14px; }
        .hero-desc { opacity: .85; line-height: 1.75; font-size: 1rem; }
        .hero-badge-box {
            background: rgba(255,255,255,0.12); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2); border-radius: 20px;
            padding: 28px 22px; text-align: center;
        }
        .badge-icon {
            width: 80px; height: 80px; border-radius: 50%;
            background: rgba(255,255,255,0.2); display: grid; place-items: center;
            font-size: 2.2rem; margin: 0 auto 14px; animation: pulse 3s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.08)} }
        .hero-badge-box strong { font-size: 1rem; line-height: 1.5; display: block; }

        /* ───── HOW TO USE STRIP ───── */
        .how-strip {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 22px;
            position: relative;
        }
        .how-card {
            background: rgba(255,255,255,0.12); border-radius: 14px; padding: 16px;
            border: 1px solid rgba(255,255,255,0.18);
            display: flex; align-items: flex-start; gap: 12px;
        }
        .how-num {
            width: 32px; height: 32px; min-width: 32px; border-radius: 50%;
            background: var(--accent2); color: #1a1a1a; font-weight: 900; font-size: .85rem;
            display: grid; place-items: center;
        }
        .how-card p { font-size: .88rem; line-height: 1.5; opacity: .9; }
        .how-card strong { font-size: .9rem; display: block; margin-bottom: 3px; }

        /* ───── SCORE BANNER ───── */
        .score-banner {
            margin-top: 20px; padding: 18px 24px; border-radius: 18px;
            background: white; box-shadow: 0 6px 24px rgba(15,76,129,0.1);
            display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
        }
        .score-item { text-align: center; flex: 1; min-width: 80px; }
        .score-num { font-size: 2rem; font-weight: 900; color: var(--blue); line-height: 1; }
        .score-label { font-size: .78rem; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-top: 4px; }
        .xp-bar-wrap { flex: 3; min-width: 200px; }
        .xp-label { font-size: .82rem; font-weight: 700; color: var(--ink); margin-bottom: 6px; display: flex; justify-content: space-between; }
        .xp-track { height: 14px; background: #e2ecf7; border-radius: 99px; overflow: hidden; }
        .xp-fill {
            height: 100%; width: 0%; background: linear-gradient(90deg, var(--accent) 0%, var(--accent2) 100%);
            border-radius: 99px; transition: width .6s cubic-bezier(.34,1.56,.64,1);
        }
        .level-badge {
            padding: 8px 18px; border-radius: 99px; font-weight: 900; font-size: .9rem;
            background: linear-gradient(135deg, var(--accent2), #f97316);
            color: white; white-space: nowrap;
        }

        /* ───── LAYOUT ───── */
        .content-grid {
            display: grid; grid-template-columns: minmax(0, 1fr) 310px;
            gap: 24px; align-items: start; margin-top: 24px;
        }

        /* ───── CONDITION CARD ───── */
        .condition-list { display: grid; gap: 20px; }
        .condition-card {
            background: white; border-radius: 20px;
            box-shadow: 0 8px 32px rgba(15,76,129,0.08);
            overflow: hidden; border: 1px solid var(--line);
            transition: box-shadow .3s, transform .3s;
        }
        .condition-card:hover { box-shadow: 0 16px 48px rgba(15,76,129,0.14); transform: translateY(-2px); }
        .condition-card summary {
            list-style: none; cursor: pointer;
            display: flex; gap: 16px; align-items: center; padding: 24px;
            transition: background .2s;
        }
        .condition-card summary:hover { background: #f8fbff; }
        .condition-card summary::-webkit-details-marker { display: none; }
        .expand-icon {
            margin-left: auto; width: 36px; height: 36px; border-radius: 50%;
            background: var(--soft); display: grid; place-items: center;
            color: var(--accent); font-size: 1.4rem; font-weight: 900;
            transition: transform .3s, background .2s;
        }
        .condition-card[open] .expand-icon { transform: rotate(45deg); background: var(--accent); color: white; }
        .cond-num {
            width: 50px; height: 50px; min-width: 50px; border-radius: 14px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, var(--soft), #c8f5e4);
            color: var(--accent); font-weight: 900; font-size: 1.1rem;
        }
        .cond-title { color: var(--blue); font-size: 1.2rem; font-weight: 800; }
        .cond-sub { display: block; margin-top: 3px; color: var(--muted); font-size: .88rem; line-height: 1.4; }

        /* ───── BODY INSIDE CARD ───── */
        .condition-body { padding: 0 24px 28px; animation: slideIn .3s ease; }
        @keyframes slideIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }

        /* ───── LEARN GRID ───── */
        .learn-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 14px; margin-bottom: 16px; }
        .learn-panel {
            border-radius: 16px; padding: 18px;
            border: 1px solid var(--line); background: #f8fbff;
        }
        .myth-panel { background: var(--soft); border-color: #b2e4d0; }
        .fact-panel { background: var(--soft2); border-color: #fde68a; }
        .panel-label { color: var(--accent); font-weight: 900; font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 8px; }
        .myth-panel .panel-label { color: #00875a; }
        .fact-panel .panel-label { color: #b45309; }
        .learn-panel p { color: var(--muted); line-height: 1.7; font-size: .93rem; }

        /* ───── TABS ───── */
        .tab-box { border: 1px solid var(--line); border-radius: 16px; overflow: hidden; margin-bottom: 16px; }
        .tab-buttons { display: grid; grid-template-columns: repeat(3, 1fr); background: #eef4fb; padding: 8px; gap: 8px; }
        .tab-btn {
            border: 0; border-radius: 10px; background: transparent; color: var(--blue);
            font-weight: 800; padding: 12px; cursor: pointer; font-family: inherit; font-size: .9rem;
            transition: all .2s; position: relative;
        }
        .tab-btn.active { background: white; color: var(--accent); box-shadow: 0 4px 16px rgba(15,76,129,0.12); }
        .tab-btn .tab-icon { margin-right: 6px; }
        .tab-panel { display: none; padding: 18px; animation: fadeIn .25s ease; }
        .tab-panel.active { display: block; }
        @keyframes fadeIn { from{opacity:0} to{opacity:1} }

        /* ───── INTERACTIVE LIST ───── */
        .ilist { list-style: none; display: grid; gap: 10px; }
        .ilist li {
            position: relative; padding: 13px 13px 13px 46px;
            background: #f5f9ff; border: 1px solid #dce9f7; border-radius: 12px;
            line-height: 1.55; font-size: .93rem;
            transition: background .2s, border-color .2s;
        }
        .ilist li:hover { background: #e8f2ff; border-color: #c2d8f0; }
        .ilist li::before {
            content: attr(data-icon);
            position: absolute; left: 12px; top: 12px;
            width: 22px; height: 22px; border-radius: 50%;
            display: grid; place-items: center;
            background: var(--accent); color: white;
            font-size: .7rem; font-weight: 900;
        }
        /* symptom = red dot, handling = blue, prevention = green */
        .tab-panel[data-panel="symptoms"] .ilist li::before { background: #e53e3e; content: "!"; }
        .tab-panel[data-panel="handling"] .ilist li::before { background: var(--blue); content: "➜"; }
        .tab-panel[data-panel="prevention"] .ilist li::before { background: var(--accent); content: "✓"; }

        /* ───── QUIZ MCQ ───── */
        .quiz-block {
            background: linear-gradient(135deg, #f0f7ff, #e8f8f0);
            border: 2px solid #c2dff5; border-radius: 18px; padding: 22px;
            margin-bottom: 16px;
        }
        .quiz-header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .quiz-icon { font-size: 1.5rem; }
        .quiz-title { font-weight: 900; color: var(--blue); font-size: 1rem; }
        .quiz-q { color: var(--ink); font-weight: 700; line-height: 1.5; margin-bottom: 14px; font-size: .95rem; }
        .quiz-options { display: grid; gap: 10px; }
        .quiz-option {
            padding: 13px 18px; border-radius: 12px; border: 2px solid #dbe7f3;
            background: white; cursor: pointer; font-family: inherit;
            font-size: .9rem; font-weight: 600; text-align: left; color: var(--ink);
            transition: all .2s; display: flex; align-items: center; gap: 12px;
        }
        .quiz-option:hover:not(:disabled) { border-color: var(--blue-light); background: #f0f7ff; transform: translateX(4px); }
        .quiz-option.correct { border-color: var(--success); background: #f0fff4; color: var(--success); }
        .quiz-option.wrong { border-color: var(--danger); background: #fff5f5; color: var(--danger); }
        .quiz-option:disabled { cursor: default; }
        .quiz-option .opt-marker {
            width: 28px; height: 28px; min-width: 28px; border-radius: 50%; border: 2px solid currentColor;
            display: grid; place-items: center; font-size: .8rem; font-weight: 900;
        }
        .quiz-option.correct .opt-marker { background: var(--success); color: white; border-color: var(--success); }
        .quiz-option.wrong .opt-marker { background: var(--danger); color: white; border-color: var(--danger); }
        .quiz-feedback {
            margin-top: 14px; padding: 14px; border-radius: 12px; font-size: .9rem;
            line-height: 1.6; display: none; font-weight: 600;
        }
        .quiz-feedback.show { display: block; }
        .quiz-feedback.ok { background: #f0fff4; border: 1px solid #9ae6b4; color: #22543d; }
        .quiz-feedback.no { background: #fff5f5; border: 1px solid #feb2b2; color: #742a2a; }
        .xp-toast {
            display: inline-block; background: var(--accent2); color: #1a1a1a;
            font-weight: 900; font-size: .82rem; padding: 4px 12px; border-radius: 99px;
            margin-left: 8px; animation: popIn .4s cubic-bezier(.34,1.56,.64,1);
        }
        @keyframes popIn { from{transform:scale(0)} to{transform:scale(1)} }

        /* ───── ARTICLE LINK ───── */
        .article-link {
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none; font-weight: 800; padding: 12px 20px;
            border-radius: 99px; background: var(--accent); color: white;
            transition: background .2s, transform .2s;
        }
        .article-link:hover { background: #006644; transform: translateY(-2px); }

        /* ───── SIDEBAR ───── */
        .side-panel {
            position: sticky; top: 104px; display: grid; gap: 16px;
        }
        .widget-card {
            background: white; border-radius: 20px; padding: 22px;
            border: 1px solid var(--line); box-shadow: 0 8px 32px rgba(15,76,129,0.07);
        }
        .widget-title { font-weight: 900; color: var(--blue); font-size: 1rem; margin-bottom: 4px; }
        .widget-sub { color: var(--muted); font-size: .85rem; line-height: 1.5; margin-bottom: 14px; }
        .progress-track { height: 12px; background: #e2ecf7; border-radius: 99px; overflow: hidden; margin: 12px 0; }
        .progress-fill {
            height: 100%; width: 0%; background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 99px; transition: width .4s ease;
        }
        .progress-text { font-weight: 800; color: var(--ink); font-size: .9rem; }
        .checklist { display: grid; gap: 10px; margin: 14px 0; }
        .checklist label {
            display: flex; align-items: flex-start; gap: 10px;
            cursor: pointer; font-size: .9rem; line-height: 1.5; color: var(--ink);
            padding: 10px 12px; border-radius: 12px; border: 1px solid var(--line);
            transition: background .2s, border-color .2s;
        }
        .checklist label:has(input:checked) { background: var(--soft); border-color: #9ae6b4; }
        .checklist input { margin-top: 2px; accent-color: var(--accent); width: 16px; height: 16px; }
        .btn-reset {
            width: 100%; padding: 11px; border: 2px solid var(--line); border-radius: 12px;
            background: white; color: var(--muted); font-family: inherit; font-weight: 700;
            cursor: pointer; transition: all .2s; font-size: .88rem;
        }
        .btn-reset:hover { border-color: var(--blue); color: var(--blue); }
        .notice-box {
            background: #fff8e8; border: 1px solid #fde68a; border-radius: 14px;
            padding: 14px; color: #92400e; font-size: .85rem; line-height: 1.65;
        }
        .notice-box strong { display: block; margin-bottom: 4px; }

        /* ───── ANATOMY SVG AREA ───── */
        .anatomy-wrap {
            background: linear-gradient(135deg, #f0f7ff, #e8f8f0);
            border-radius: 16px; padding: 20px; text-align: center;
            border: 1px solid var(--line); margin-bottom: 16px;
        }
        .anatomy-wrap svg { max-width: 100%; height: auto; }
        .anatomy-title { font-weight: 900; color: var(--blue); font-size: .85rem; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 12px; }

        /* ───── FOOTER ───── */
        footer { background: var(--blue); color: white; padding: 30px 20px; text-align: center; margin-top: 20px; font-size: .9rem; }
        footer a { color: #a0c4ff; text-decoration: none; margin: 0 10px; }

        /* ───── RESPONSIVE ───── */
        @media (max-width: 1000px) {
            .content-grid { grid-template-columns: 1fr; }
            .side-panel { position: static; }
            .hero-inner { grid-template-columns: 1fr; }
            .hero-badge-box { display: none; }
            .how-strip { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 640px) {
            .top-navbar { padding: 0 16px 0 64px; }
            .learn-grid { grid-template-columns: 1fr; }
            .tab-buttons { grid-template-columns: 1fr; }
            .how-strip { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/GerakSehat/navbar.php'; ?>

<nav class="top-navbar">
    <div class="navbar-left">
        <img src="../Assets/images/logo polije gabung.png" alt="Logo GerakSehat">
    </div>
    <div class="navbar-right">
        <?php if (isset($_SESSION['nama'])): ?>
            <a href="../logout.php" class="btn-login">Logout</a>
        <?php else: ?>
            <a href="../login.php" class="btn-login">Login / Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<button id="burger-btn" type="button" aria-label="Buka menu">&#9776;</button>
<aside id="sidebar" aria-label="Menu samping">
    <button id="close-btn" type="button" aria-label="Tutup menu">&times;</button>
    <div class="sidebar-menu">
        <a href="../index.php">Beranda</a>
        <a href="../index.php#penyakit">Informasi Penyakit</a>
        <a href="../index.php#skrining">Kalkulator Kesehatan</a>
        <a href="../index.php#kuis">Kuis Kesehatan</a>
        <a href="../index.php#ulasan">Ulasan</a>
    </div>
</aside>

<main class="page-shell">
    <a href="../index.php#informasi" class="back-link">&#8592; Kembali ke Beranda</a>

    <!-- HERO -->
    <section class="hero-panel">
        <div class="hero-inner">
            <div>
                <p class="hero-eyebrow">🩺 Pusat Edukasi GerakSehat</p>
                <h1 class="hero-title">Masalah Jaringan Lunak &amp; Tendon</h1>
                <p class="hero-desc">Pahami CTS, Tendinitis, dan Bursitis agar aktivitas harian tetap nyaman. Belajar lewat tab interaktif, kuis pilihan ganda, dan pantau progresmu hari ini.</p>
            </div>
            <div class="hero-badge-box" aria-hidden="true">
                <div class="badge-icon">🤲</div>
                <strong>3 Kondisi · 3 Kuis · Skor & Poin XP</strong>
            </div>
        </div>
        <div class="how-strip">
            <div class="how-card">
                <div class="how-num">1</div>
                <div><strong>Buka Kartu</strong><p>Klik kondisi untuk membuka materi lengkap.</p></div>
            </div>
            <div class="how-card">
                <div class="how-num">2</div>
                <div><strong>Ganti Tab</strong><p>Kenali gejala, cara tangani, dan cegah.</p></div>
            </div>
            <div class="how-card">
                <div class="how-num">3</div>
                <div><strong>Jawab Kuis</strong><p>Pilih jawaban, dapat feedback &amp; XP langsung.</p></div>
            </div>
            <div class="how-card">
                <div class="how-num">4</div>
                <div><strong>Cek Harian</strong><p>Tandai kebiasaan sehat di sidebar kanan.</p></div>
            </div>
        </div>
    </section>

    <!-- SCORE BANNER -->
    <div class="score-banner" id="score-banner">
        <div class="score-item">
            <div class="score-num" id="score-val">0</div>
            <div class="score-label">Skor Kuis</div>
        </div>
        <div class="score-item">
            <div class="score-num" id="xp-val">0</div>
            <div class="score-label">Total XP</div>
        </div>
        <div class="xp-bar-wrap">
            <div class="xp-label">
                <span>Level <span id="level-name">Pemula</span></span>
                <span id="xp-ratio">0 / 150 XP</span>
            </div>
            <div class="xp-track"><div class="xp-fill" id="xp-fill"></div></div>
        </div>
        <div class="level-badge" id="level-badge">🌱 Pemula</div>
    </div>

    <!-- MAIN CONTENT -->
    <section class="content-grid">
        <div class="condition-list">

            <!-- ═══ KONDISI 1: CTS ═══ -->
            <details class="condition-card" open>
                <summary>
                    <div class="cond-num">01</div>
                    <div>
                        <div class="cond-title">Carpal Tunnel Syndrome (CTS)</div>
                        <span class="cond-sub">Kesemutan dan kebas di tangan akibat saraf median tertekan</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <!-- Anatomy Illustration -->
                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Lokasi CTS pada Tangan</div>
                        <svg viewBox="0 0 340 180" xmlns="http://www.w3.org/2000/svg" style="max-height:160px">
                            <!-- Palm outline -->
                            <ellipse cx="170" cy="130" rx="70" ry="45" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Fingers -->
                            <rect x="110" y="68" width="22" height="60" rx="11" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <rect x="137" y="58" width="22" height="70" rx="11" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <rect x="164" y="55" width="22" height="73" rx="11" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <rect x="191" y="60" width="22" height="68" rx="11" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Thumb -->
                            <ellipse cx="93" cy="105" rx="15" ry="28" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5" transform="rotate(-20 93 105)"/>
                            <!-- Wrist -->
                            <rect x="130" y="160" width="80" height="28" rx="8" fill="#f5d0be" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Carpal tunnel highlight -->
                            <ellipse cx="170" cy="165" rx="28" ry="10" fill="rgba(229,62,62,0.25)" stroke="#e53e3e" stroke-width="2" stroke-dasharray="4,3"/>
                            <!-- Nerve line -->
                            <path d="M170 75 Q168 120 170 155" stroke="#3182ce" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <!-- Labels -->
                            <text x="208" y="162" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Terowongan</text>
                            <text x="208" y="172" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Karpal</text>
                            <text x="100" y="72" font-size="9" fill="#3182ce" font-weight="bold" font-family="sans-serif">Saraf</text>
                            <text x="100" y="82" font-size="9" fill="#3182ce" font-weight="bold" font-family="sans-serif">Median</text>
                            <line x1="122" y1="78" x2="166" y2="80" stroke="#3182ce" stroke-width="1" stroke-dasharray="3,2"/>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>CTS terjadi ketika <strong>saraf median</strong> di pergelangan tangan tertekan di dalam terowongan karpal yang sempit. Sering dialami orang yang banyak mengetik, menggenggam, atau melakukan gerakan tangan berulang.</p>
                        </section>
                        <section class="learn-panel fact-panel">
                            <p class="panel-label">💡 Fakta Penting</p>
                            <p>CTS bukan sekadar pegal biasa. Kebas yang berulang menandakan <strong>saraf perlu segera diperhatikan</strong> sebelum bertambah parah.</p>
                        </section>
                    </div>

                    <div class="tab-box" data-tabs>
                        <div class="tab-buttons" role="tablist">
                            <button class="tab-btn active" data-tab="symptoms"><span class="tab-icon">🔴</span>Kenali Gejala</button>
                            <button class="tab-btn" data-tab="handling"><span class="tab-icon">🔵</span>Penanganan</button>
                            <button class="tab-btn" data-tab="prevention"><span class="tab-icon">🟢</span>Pencegahan</button>
                        </div>
                        <div class="tab-panel active" data-panel="symptoms">
                            <ul class="ilist">
                                <li>Kesemutan pada ibu jari, telunjuk, dan jari tengah — sering muncul saat mengetik atau memegang ponsel</li>
                                <li>Tangan terasa <strong>kebas atau nyeri</strong>, terutama tengah malam atau saat bangun tidur</li>
                                <li>Genggaman melemah — mudah menjatuhkan benda, kesulitan membuka tutup botol</li>
                                <li>Nyeri yang bisa menjalar hingga ke lengan bahkan bahu</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Istirahatkan tangan dari gerakan berulang selama <strong>1–2 minggu</strong> dan evaluasi hasilnya</li>
                                <li>Gunakan <strong>wrist splint</strong> (penyangga pergelangan) saat tidur bila dianjurkan dokter</li>
                                <li>Lakukan peregangan pergelangan secara lembut — 3 set, 30 detik, 3× sehari</li>
                                <li>Segera konsultasi dokter bila kebas menetap, genggaman melemah signifikan, atau ada atrofi otot</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Atur posisi keyboard dan mouse secara ergonomis — pergelangan sejajar atau sedikit lebih tinggi dari siku</li>
                                <li>Jaga pergelangan tetap <strong>lurus</strong> saat mengetik, hindari menekuk ke atas atau ke bawah</li>
                                <li>Ambil jeda setiap <strong>30 menit</strong>, lakukan gerakan lingkar pergelangan 10× searah dan berlawanan jarum jam</li>
                                <li>Kurangi tekanan langsung pada pergelangan (hindari bersandar di tepi meja saat bekerja)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- KUIS MCQ -->
                    <div class="quiz-block" data-quiz="cts1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — CTS</span>
                        </div>
                        <p class="quiz-q">Saat bekerja dengan komputer, posisi pergelangan yang paling aman untuk mencegah CTS adalah…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="cts1">
                                <span class="opt-marker">A</span>Ditekuk ke atas agar lebih nyaman digunakan
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="cts1">
                                <span class="opt-marker">B</span>Tetap lurus dan sejajar dengan lengan bawah
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="cts1">
                                <span class="opt-marker">C</span>Ditekuk ke bawah agar jari lebih rileks
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="cts1">
                                <span class="opt-marker">D</span>Posisi tidak berpengaruh selama tidak nyeri
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-cts1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/carpal-tunnel-syndrome" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 2: TENDINITIS ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">02</div>
                    <div>
                        <div class="cond-title">Tendinitis</div>
                        <span class="cond-sub">Peradangan tendon akibat beban berulang atau gerakan berlebih</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Lokasi Umum Tendinitis</div>
                        <svg viewBox="0 0 340 170" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">
                            <!-- Body silhouette simplified -->
                            <ellipse cx="170" cy="30" rx="22" ry="22" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <rect x="152" y="50" width="36" height="60" rx="10" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Shoulder highlight -->
                            <circle cx="142" cy="55" r="10" fill="rgba(229,62,62,0.3)" stroke="#e53e3e" stroke-width="2"/>
                            <text x="100" y="54" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Bahu</text>
                            <!-- Elbow -->
                            <line x1="152" y1="55" x2="128" y2="90" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="126" cy="93" r="8" fill="rgba(229,62,62,0.3)" stroke="#e53e3e" stroke-width="2"/>
                            <text x="90" y="97" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Siku</text>
                            <!-- Lower arm -->
                            <line x1="126" y1="100" x2="118" y2="130" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                            <!-- Knee -->
                            <line x1="155" y1="108" x2="155" y2="145" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="155" cy="147" r="9" fill="rgba(229,62,62,0.3)" stroke="#e53e3e" stroke-width="2"/>
                            <text x="165" y="150" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Lutut</text>
                            <!-- Heel -->
                            <line x1="155" y1="155" x2="156" y2="170" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                            <ellipse cx="156" cy="170" rx="12" ry="7" fill="rgba(229,62,62,0.3)" stroke="#e53e3e" stroke-width="2"/>
                            <text x="170" y="172" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Tumit (Achilles)</text>
                            <!-- Wrist right -->
                            <line x1="188" y1="55" x2="210" y2="90" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="212" cy="93" r="8" fill="rgba(229,62,62,0.25)" stroke="#e53e3e" stroke-width="1.5" stroke-dasharray="3,2"/>
                            <line x1="212" y1="100" x2="218" y2="130" stroke="#c9896d" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Tendinitis adalah <strong>iritasi atau peradangan</strong> pada tendon — jaringan penghubung otot ke tulang. Keluhan sering muncul di bahu, siku, pergelangan, lutut, atau tumit (tendon Achilles).</p>
                        </section>
                        <section class="learn-panel myth-panel">
                            <p class="panel-label">⚠️ Jangan Abaikan</p>
                            <p>Memaksa latihan saat tendon nyeri <strong>memperlambat pemulihan</strong>. Beban harus diturunkan, lalu dinaikkan secara bertahap.</p>
                        </section>
                    </div>

                    <div class="tab-box" data-tabs>
                        <div class="tab-buttons" role="tablist">
                            <button class="tab-btn active" data-tab="symptoms"><span class="tab-icon">🔴</span>Kenali Gejala</button>
                            <button class="tab-btn" data-tab="handling"><span class="tab-icon">🔵</span>Penanganan</button>
                            <button class="tab-btn" data-tab="prevention"><span class="tab-icon">🟢</span>Pencegahan</button>
                        </div>
                        <div class="tab-panel active" data-panel="symptoms">
                            <ul class="ilist">
                                <li>Nyeri tajam atau rasa terbakar saat area bergerak atau ditekan</li>
                                <li>Bengkak ringan, terasa hangat, atau kemerahan di sekitar tendon</li>
                                <li>Gerakan menjadi kaku, terbatas, dan terasa "berderit"</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li><strong>RICE</strong>: Rest (istirahat), Ice (kompres dingin 15–20 mnt, 3×/hari), Compression (balut elastis), Elevation (angkat bagian yang nyeri)</li>
                                <li>Kurangi atau hentikan sementara aktivitas yang memicu nyeri</li>
                                <li>Latihan penguatan bertahap (eccentric exercise) bersama fisioterapis</li>
                                <li>Gunakan obat anti-inflamasi atau krim topikal hanya sesuai saran tenaga kesehatan</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Lakukan <strong>pemanasan 10 menit</strong> sebelum olahraga — fokus pada area rawan (bahu, lutut, tumit)</li>
                                <li>Naikkan intensitas latihan secara bertahap — tidak lebih dari <strong>10% per minggu</strong></li>
                                <li>Perbaiki teknik gerakan — postur yang salah adalah penyebab utama tendinitis</li>
                                <li>Berikan waktu pemulihan yang cukup, terutama setelah latihan berat</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="ten1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Tendinitis</span>
                        </div>
                        <p class="quiz-q">Dalam metode RICE untuk penanganan awal tendinitis, huruf "I" berarti…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="ten1">
                                <span class="opt-marker">A</span>Injection — suntikan obat anti nyeri
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ten1">
                                <span class="opt-marker">B</span>Immobilization — memasang gips total
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="ten1">
                                <span class="opt-marker">C</span>Ice — kompres dingin untuk meredakan bengkak & nyeri
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ten1">
                                <span class="opt-marker">D</span>Intensity — meningkatkan intensitas latihan
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-ten1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/tendinitis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 3: BURSITIS ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">03</div>
                    <div>
                        <div class="cond-title">Bursitis</div>
                        <span class="cond-sub">Peradangan kantung cairan sendi yang menjadi bantalan tulang</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p><strong>Bursa</strong> adalah kantung berisi cairan yang berfungsi sebagai bantalan antara tulang, otot, dan tendon. Bursitis terjadi ketika bursa meradang — paling umum di bahu, siku, pinggul, dan lutut.</p>
                        </section>
                        <section class="learn-panel fact-panel">
                            <p class="panel-label">💡 Fakta Penting</p>
                            <p>Bursitis sering dikira keseleo biasa. Kuncinya: nyeri bursitis biasanya <strong>lebih dalam</strong> dan memburuk dengan tekanan langsung pada sendi.</p>
                        </section>
                    </div>

                    <div class="tab-box" data-tabs>
                        <div class="tab-buttons" role="tablist">
                            <button class="tab-btn active" data-tab="symptoms"><span class="tab-icon">🔴</span>Kenali Gejala</button>
                            <button class="tab-btn" data-tab="handling"><span class="tab-icon">🔵</span>Penanganan</button>
                            <button class="tab-btn" data-tab="prevention"><span class="tab-icon">🟢</span>Pencegahan</button>
                        </div>
                        <div class="tab-panel active" data-panel="symptoms">
                            <ul class="ilist">
                                <li>Nyeri mendalam di sendi — bahu, siku, pinggul, atau lutut saat digerakkan atau ditekan</li>
                                <li>Area sendi terasa bengkak, hangat, dan lembut saat disentuh</li>
                                <li>Rentang gerak sendi berkurang, terasa "berat" untuk diangkat</li>
                                <li>Nyeri memburuk setelah aktivitas dan membaik saat istirahat</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Istirahatkan sendi yang nyeri minimal <strong>2–3 hari</strong>, hindari gerakan berulang</li>
                                <li>Kompres dingin 15 menit, 3–4 kali sehari, selama 2–3 hari pertama</li>
                                <li>Fisioterapi untuk meningkatkan fleksibilitas dan kekuatan otot sekitar sendi</li>
                                <li>Pada kasus berat, dokter dapat merekomendasikan injeksi kortikosteroid atau aspirasi cairan</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Hindari posisi berlutut atau bersandar siku terlalu lama — gunakan bantalan pelindung</li>
                                <li>Perkuat otot di sekitar sendi rawan dengan latihan rutin dan terstruktur</li>
                                <li>Jaga berat badan ideal untuk mengurangi tekanan pada sendi pinggul dan lutut</li>
                                <li>Ubah kebiasaan kerja: rotasi tugas, istirahat micro setiap 30 menit</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="bur1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Bursitis</span>
                        </div>
                        <p class="quiz-q">Apa fungsi utama "bursa" dalam sistem muskuloskeletal?</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="bur1">
                                <span class="opt-marker">A</span>Menghubungkan tulang satu dengan tulang lainnya (fungsi ligamen)
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="bur1">
                                <span class="opt-marker">B</span>Menghasilkan sel darah merah untuk tubuh
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="bur1">
                                <span class="opt-marker">C</span>Bantalan berisi cairan untuk mengurangi gesekan antara tulang, otot, dan tendon
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="bur1">
                                <span class="opt-marker">D</span>Menyimpan kalsium cadangan untuk tulang
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-bur1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/bursitis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

        </div><!-- /condition-list -->

        <!-- ───── SIDEBAR ───── -->
        <aside class="side-panel">
            <!-- Daily Check -->
            <div class="widget-card">
                <div class="widget-title">✅ Cek Kebiasaan Sehat Hari Ini</div>
                <div class="widget-sub">Tandai yang sudah kamu lakukan. Progress otomatis terupdate!</div>
                <div class="progress-track"><div class="progress-fill" id="progress-fill"></div></div>
                <p class="progress-text" id="progress-text">0 dari 5 selesai</p>
                <div class="checklist">
                    <label><input type="checkbox" class="daily-check"> 💧 Minum air cukup (6–8 gelas) dan makan bergizi</label>
                    <label><input type="checkbox" class="daily-check"> 🤸 Peregangan atau gerak ringan ≥10 menit</label>
                    <label><input type="checkbox" class="daily-check"> 🖥️ Posisi ergonomis saat bekerja/belajar</label>
                    <label><input type="checkbox" class="daily-check"> ⏱️ Jeda setiap 30 menit dari posisi statis</label>
                    <label><input type="checkbox" class="daily-check"> 📝 Catat keluhan yang menetap atau memburuk</label>
                </div>
                <button type="button" class="btn-reset" id="reset-checks">🔄 Reset Ceklist</button>
            </div>

            <!-- Tip of the day -->
            <div class="widget-card">
                <div class="widget-title">💡 Tips Hari Ini</div>
                <div id="tip-text" style="color:var(--muted);font-size:.88rem;line-height:1.7;margin-top:8px;"></div>
                <button type="button" class="btn-reset" id="next-tip" style="margin-top:12px;">Tip berikutnya →</button>
            </div>

            <!-- Warning -->
            <div class="notice-box">
                <strong>⚕️ Penting diketahui</strong>
                Informasi ini bersifat edukatif dan <strong>tidak menggantikan diagnosis dokter</strong>. Segera periksa bila nyeri berat, bengkak, demam, mati rasa, kelemahan, atau keluhan tidak membaik dalam 3–5 hari.
            </div>
        </aside>
    </section>
</main>

<footer>
    <p>&copy; 2026 GerakSehat — Dikembangkan Kelompok 1</p>
    <div style="margin-top:6px">
    </div>
</footer>

<script>
// ── Sidebar toggle ──
const sidebar = document.getElementById('sidebar');
document.getElementById('burger-btn').addEventListener('click', () => sidebar.style.width = '260px');
document.getElementById('close-btn').addEventListener('click', () => sidebar.style.width = '0');

// ── Tab system ──
document.querySelectorAll('[data-tabs]').forEach(box => {
    const btns = box.querySelectorAll('.tab-btn');
    const panels = box.querySelectorAll('.tab-panel');
    btns.forEach(btn => btn.addEventListener('click', () => {
        btns.forEach(b => b.classList.toggle('active', b === btn));
        panels.forEach(p => p.classList.toggle('active', p.dataset.panel === btn.dataset.tab));
    }));
});

// ── XP / Scoring system ──
let totalXP = 0, quizScore = 0, quizzesAnswered = {};
const levels = [
    { name: 'Pemula', emoji: '🌱', min: 0 },
    { name: 'Pelajar', emoji: '📖', min: 50 },
    { name: 'Sigap', emoji: '⚡', min: 100 },
    { name: 'Ahli', emoji: '🏅', min: 200 },
];
const XP_PER_CORRECT = 50, XP_PER_WRONG = 10;
const LEVEL_CAP = 300;

function updateXPDisplay() {
    document.getElementById('xp-val').textContent = totalXP;
    document.getElementById('score-val').textContent = quizScore;
    const pct = Math.min((totalXP / LEVEL_CAP) * 100, 100);
    document.getElementById('xp-fill').style.width = pct + '%';
    document.getElementById('xp-ratio').textContent = totalXP + ' / ' + LEVEL_CAP + ' XP';
    let lv = levels[0];
    for (const l of levels) { if (totalXP >= l.min) lv = l; }
    document.getElementById('level-name').textContent = lv.name;
    document.getElementById('level-badge').textContent = lv.emoji + ' ' + lv.name;
}

// ── Quiz MCQ ──
document.querySelectorAll('.quiz-option').forEach(btn => {
    btn.addEventListener('click', function() {
        const quizId = this.dataset.quiz;
        if (quizzesAnswered[quizId]) return;
        quizzesAnswered[quizId] = true;

        const allOpts = document.querySelectorAll(`.quiz-option[data-quiz="${quizId}"]`);
        const fb = document.getElementById('fb-' + quizId);
        const isCorrect = this.dataset.correct === 'true';

        allOpts.forEach(o => {
            o.disabled = true;
            if (o.dataset.correct === 'true') o.classList.add('correct');
        });
        if (!isCorrect) this.classList.add('wrong');

        if (isCorrect) {
            quizScore++;
            totalXP += XP_PER_CORRECT;
            fb.className = 'quiz-feedback show ok';
            fb.innerHTML = '✅ <strong>Benar!</strong> Jawaban tepat. Kamu mendapat <span class="xp-toast">+' + XP_PER_CORRECT + ' XP</span>';
        } else {
            totalXP += XP_PER_WRONG;
            fb.className = 'quiz-feedback show no';
            const correctText = Array.from(allOpts).find(o => o.dataset.correct === 'true').textContent.trim();
            fb.innerHTML = '❌ <strong>Belum tepat.</strong> Jawaban yang benar: <em>' + correctText + '</em> <span class="xp-toast">+' + XP_PER_WRONG + ' XP</span>';
        }
        updateXPDisplay();
    });
});

// ── Daily checklist ──
const checks = document.querySelectorAll('.daily-check');
const fill = document.getElementById('progress-fill');
const ptext = document.getElementById('progress-text');

function updateProgress() {
    const done = [...checks].filter(c => c.checked).length;
    fill.style.width = ((done / checks.length) * 100) + '%';
    ptext.textContent = done + ' dari ' + checks.length + ' selesai';
}
checks.forEach(c => c.addEventListener('change', updateProgress));
document.getElementById('reset-checks').addEventListener('click', () => {
    checks.forEach(c => c.checked = false);
    updateProgress();
});

// ── Tips rotator ──
const tips = [
    "🖥️ Saat mengetik, posisikan siku di sudut 90° dan pergelangan lurus — tidak menekuk ke atas atau ke bawah.",
    "⏱️ Setiap 30 menit, berdiri, gerakkan pergelangan dan bahu selama 1–2 menit sebelum kembali bekerja.",
    "💧 Hidrasi yang baik membantu cairan sendi tetap optimal. Target 6–8 gelas air putih per hari.",
    "🤲 Peregangan sederhana: angkat tangan, tekuk jari-jari ke telapak, tahan 5 detik, ulangi 10×.",
    "🧊 Nyeri tendon akut? Kompres es (bungkus kain) 15 menit, 3× sehari, selama 2 hari pertama.",
    "🏃 Pemanasan sebelum olahraga bukan opsional — itu perlindungan untuk tendon dan sendi Anda.",
    "📐 Layar komputer idealnya sejajar mata atau sedikit di bawah, dan berjarak 50–70 cm dari wajah.",
];
let tipIdx = 0;
function showTip() { document.getElementById('tip-text').textContent = tips[tipIdx]; }
document.getElementById('next-tip').addEventListener('click', () => { tipIdx = (tipIdx + 1) % tips.length; showTip(); });
showTip();

updateXPDisplay();
</script>
<script src="/GerakSehat/script.js"></script>
</body>
</html>