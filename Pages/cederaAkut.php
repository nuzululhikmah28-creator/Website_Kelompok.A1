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
                <h1 class="hero-title">Cedera Akut Trauma</h1>
                <p class="hero-desc">Pahami Fraktur, Dislokasi, Sprain, dan Strain agar dapat mengenali cedera akibat benturan atau aktivitas fisik sejak dini. Pelajari gejala, penanganan, pencegahan, serta uji pemahaman melalui kuis interaktif.</p>
            </div>
            <div class="hero-badge-box" aria-hidden="true">
                <div class="badge-icon">🩹</div>
                <strong>4 Kondisi · 4 Kuis · Skor & Poin XP</strong>
            </div>
        </div>
        <div class="how-strip">
    <div class="how-card">
        <div class="how-num">1</div>
        <div>
            <strong>Buka Materi</strong>
            <p>Pilih jenis cedera untuk melihat informasi lengkap.</p>
        </div>
    </div>

    <div class="how-card">
        <div class="how-num">2</div>
        <div>
            <strong>Pelajari Materi</strong>
            <p>Kenali pengertian, gejala, penanganan, dan pencegahan.</p>
        </div>
    </div>

    <div class="how-card">
        <div class="how-num">3</div>
        <div>
            <strong>Kerjakan Kuis</strong>
            <p>Uji pemahaman melalui soal interaktif dan dapatkan skor.</p>
        </div>
    </div>

    <div class="how-card">
        <div class="how-num">4</div>
        <div>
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
        <div class="level-badge" id="level-badge">🩹 Pemula</div>
    </div>

    <!-- MAIN CONTENT -->
    <section class="content-grid">
        <div class="condition-list">

            <!-- ═══ KONDISI 1: FRAKTUR ═══ -->
<details class="condition-card" open>
    <summary>
        <div class="cond-num">01</div>
        <div>
            <div class="cond-title">Fraktur</div>
            <span class="cond-sub">Patah atau retaknya tulang akibat benturan, jatuh, atau tekanan berlebih</span>
        </div>
        <div class="expand-icon">+</div>
    </summary>
    <div class="condition-body">

                    <!-- Anatomy Illustration -->
<div class="anatomy-wrap">
    <div class="anatomy-title">📍 Lokasi Fraktur pada Tulang</div>

    <svg viewBox="0 0 340 180" xmlns="http://www.w3.org/2000/svg" style="max-height:160px">

        <!-- Tulang atas -->
        <rect x="70" y="75" width="90" height="30" rx="15"
              fill="#f8f8f8" stroke="#999" stroke-width="2"/>

        <!-- Tulang bawah -->
        <rect x="180" y="75" width="90" height="30" rx="15"
              fill="#f8f8f8" stroke="#999" stroke-width="2"/>

        <!-- Retakan -->
        <path d="M160 75 L175 88 L162 100 L178 112"
              stroke="#e84545"
              stroke-width="4"
              fill="none"/>

        <!-- Lingkaran sorot -->
        <circle cx="170" cy="90" r="28"
                fill="rgba(232,69,69,0.15)"
                stroke="#e84545"
                stroke-width="2"
                stroke-dasharray="4,3"/>

        <!-- Label -->
        <text x="205" y="85"
              font-size="10"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Area Fraktur
        </text>

        <line x1="200" y1="88"
              x2="185" y2="90"
              stroke="#e84545"
              stroke-width="1.5"/>

    </svg>
</div>

                    <div class="learn-grid">
    <section class="learn-panel">
        <p class="panel-label">📖 Pengertian</p>
        <p>Fraktur adalah kondisi <strong>terputusnya atau retaknya tulang</strong> akibat benturan keras, kecelakaan, jatuh, atau tekanan yang melebihi kekuatan tulang. Fraktur dapat terjadi pada berbagai bagian tubuh dan memerlukan penanganan yang tepat agar tulang dapat menyatu kembali dengan baik.</p>
    </section>

    <section class="learn-panel fact-panel">
        <p class="panel-label">💡 Fakta Penting</p>
        <p>Tidak semua fraktur terlihat jelas dari luar. Beberapa kasus hanya menimbulkan nyeri dan pembengkakan, tetapi tetap membutuhkan pemeriksaan medis untuk mencegah komplikasi.</p>
    </section>
</div>

<div class="tab-box" data-tabs>
    <div class="tab-buttons" role="tablist">
        <button class="tab-btn active" data-tab="symptoms">
            <span class="tab-icon">🔴</span>Kenali Gejala
        </button>

        <button class="tab-btn" data-tab="handling">
            <span class="tab-icon">🔵</span>Penanganan
        </button>

        <button class="tab-btn" data-tab="prevention">
            <span class="tab-icon">🟢</span>Pencegahan
        </button>
    </div>

    <div class="tab-panel active" data-panel="symptoms">
        <ul class="ilist">
            <li>Nyeri hebat pada area tulang yang cedera</li>
            <li>Pembengkakan dan memar di sekitar lokasi patah tulang</li>
            <li>Bentuk anggota tubuh tampak tidak normal atau berubah</li>
            <li>Sulit atau tidak mampu menggerakkan bagian tubuh yang cedera</li>
            <li>Pada fraktur terbuka, tulang dapat terlihat menembus kulit</li>
        </ul>
    </div>

    <div class="tab-panel" data-panel="handling">
        <ul class="ilist">
            <li>Hentikan aktivitas dan jangan menggerakkan bagian yang cedera</li>
            <li>Gunakan bidai atau penyangga untuk menjaga posisi tulang tetap stabil</li>
            <li>Kompres dingin untuk membantu mengurangi nyeri dan bengkak</li>
            <li>Segera cari pertolongan medis untuk pemeriksaan dan penanganan lebih lanjut</li>
            <li>Ikuti anjuran dokter, termasuk pemasangan gips atau tindakan operasi jika diperlukan</li>
        </ul>
    </div>

    <div class="tab-panel" data-panel="prevention">
        <ul class="ilist">
            <li>Gunakan alat pelindung saat berolahraga atau bekerja berisiko tinggi</li>
            <li>Konsumsi makanan kaya kalsium dan vitamin D</li>
            <li>Lakukan olahraga untuk menjaga kekuatan tulang dan otot</li>
            <li>Berhati-hati saat berjalan di area licin atau berbahaya</li>
            <li>Jaga kesehatan tulang sejak dini untuk mengurangi risiko patah tulang</li>
        </ul>
    </div>
</div>

                    <!-- KUIS MCQ -->
<div class="quiz-block" data-quiz="fraktur1">
    <div class="quiz-header">
        <span class="quiz-icon">🧠</span>
        <span class="quiz-title">Kuis Pilihan Ganda — Fraktur</span>
    </div>

    <p class="quiz-q">
        Jika seseorang mengalami dugaan patah tulang setelah terjatuh, tindakan pertama yang paling tepat adalah...
    </p>

    <div class="quiz-options">
        <button class="quiz-option" data-correct="false" data-quiz="fraktur1">
            <span class="opt-marker">A</span>Memijat area yang terasa nyeri
        </button>

        <button class="quiz-option" data-correct="true" data-quiz="fraktur1">
            <span class="opt-marker">B</span>Menjaga bagian yang cedera tetap stabil dan mencari bantuan medis
        </button>

        <button class="quiz-option" data-correct="false" data-quiz="fraktur1">
            <span class="opt-marker">C</span>Memaksa menggerakkan anggota tubuh yang cedera
        </button>

        <button class="quiz-option" data-correct="false" data-quiz="fraktur1">
            <span class="opt-marker">D</span>Melanjutkan aktivitas seperti biasa jika nyeri berkurang
        </button>
    </div>

    <div class="quiz-feedback" id="fb-fraktur1"></div>
</div>

<a class="article-link" href="https://www.alodokter.com/patah-tulang" target="_blank" rel="noopener noreferrer">
    📚 Baca artikel rujukan lengkap
</a>
</details>

            <!-- ═══ KONDISI 2: DISLOKASI ═══ -->
<details class="condition-card">
    <summary>
        <div class="cond-num">02</div>
        <div>
            <div class="cond-title">Dislokasi</div>
            <span class="cond-sub">Pergeseran tulang pada sendi sehingga posisi sendi tidak normal</span>
        </div>
        <div class="expand-icon">+</div>
    </summary>
    <div class="condition-body">

                    <!-- Anatomy Illustration -->
<div class="anatomy-wrap">
    <div class="anatomy-title">📍 Lokasi Umum Dislokasi</div>

    <svg viewBox="0 0 340 170" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">

        <!-- Kepala -->
        <circle cx="170" cy="25" r="18"
                fill="#fde8d8"
                stroke="#c9896d"
                stroke-width="1.5"/>

        <!-- Badan -->
        <rect x="155" y="45" width="30" height="55" rx="10"
              fill="#fde8d8"
              stroke="#c9896d"
              stroke-width="1.5"/>

        <!-- Tangan kiri -->
        <line x1="155" y1="55" x2="120" y2="85"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Bahu dislokasi -->
        <circle cx="150" cy="55" r="10"
                fill="rgba(232,69,69,0.3)"
                stroke="#e84545"
                stroke-width="2"/>

        <text x="90" y="55"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Bahu
        </text>

        <!-- Siku -->
        <circle cx="120" cy="85" r="8"
                fill="rgba(232,69,69,0.25)"
                stroke="#e84545"
                stroke-width="1.5"/>

        <text x="80" y="90"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Siku
        </text>

        <!-- Tangan kanan -->
        <line x1="185" y1="55" x2="220" y2="85"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Kaki -->
        <line x1="165" y1="100" x2="150" y2="145"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <line x1="175" y1="100" x2="190" y2="145"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Lutut -->
        <circle cx="150" cy="145" r="8"
                fill="rgba(232,69,69,0.25)"
                stroke="#e84545"
                stroke-width="1.5"/>

        <text x="160" y="148"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Lutut
        </text>

        <!-- Keterangan -->
        <text x="205" y="35"
              font-size="10"
              fill="#1a6bb5"
              font-weight="bold"
              font-family="sans-serif">
              Sendi yang sering mengalami dislokasi
        </text>

    </svg>
</div>

                    <div class="learn-grid">
    <section class="learn-panel">
        <p class="panel-label">📖 Pengertian</p>
        <p>Dislokasi adalah kondisi ketika <strong>tulang bergeser dari posisi normalnya pada sendi</strong>. Cedera ini umumnya terjadi akibat benturan keras, jatuh, kecelakaan, atau gerakan sendi yang berlebihan sehingga menyebabkan nyeri dan perubahan bentuk sendi.</p>
    </section>

<section class="learn-panel myth-panel">
    <p class="panel-label">⚠️ Jangan Abaikan</p>
    <p>Jangan mencoba mengembalikan posisi sendi sendiri. Tindakan yang salah dapat menyebabkan <strong>kerusakan saraf, pembuluh darah, atau ligamen</strong> menjadi lebih parah.</p>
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
        <li>Nyeri hebat pada sendi yang mengalami cedera</li>
        <li>Sendi tampak berubah bentuk atau berada pada posisi tidak normal</li>
        <li>Pembengkakan dan memar di sekitar sendi</li>
        <li>Sulit atau tidak mampu menggerakkan sendi</li>
        <li>Kesemutan atau mati rasa pada area sekitar cedera</li>
    </ul>
</div>

<div class="tab-panel" data-panel="handling">
    <ul class="ilist">
        <li>Hentikan aktivitas dan jangan menggerakkan sendi yang cedera</li>
        <li>Gunakan penyangga atau bidai untuk menjaga posisi sendi tetap stabil</li>
        <li>Kompres dingin selama 15–20 menit untuk mengurangi nyeri dan bengkak</li>
        <li>Segera cari pertolongan medis agar sendi dikembalikan ke posisi yang benar</li>
        <li>Lakukan fisioterapi sesuai anjuran tenaga kesehatan setelah cedera membaik</li>
    </ul>
</div>

<div class="tab-panel" data-panel="prevention">
    <ul class="ilist">
        <li>Lakukan pemanasan sebelum berolahraga atau aktivitas berat</li>
        <li>Gunakan alat pelindung saat berolahraga berisiko tinggi</li>
        <li>Latih kekuatan otot dan fleksibilitas sendi secara rutin</li>
        <li>Hindari gerakan ekstrem yang dapat membebani sendi</li>
        <li>Gunakan teknik gerakan yang benar saat berolahraga</li>
    </ul>
</div>

</div>

<div class="quiz-block" data-quiz="dis1">
    <div class="quiz-header">
        <span class="quiz-icon">🧠</span>
        <span class="quiz-title">Kuis Pilihan Ganda — Dislokasi</span>
    </div>

<p class="quiz-q">Saat terjadi dislokasi pada sendi, tindakan yang paling tepat adalah...</p>

<div class="quiz-options">
    <button class="quiz-option" data-correct="false" data-quiz="dis1">
        <span class="opt-marker">A</span>Memijat area yang cedera agar cepat sembuh
    </button>

    <button class="quiz-option" data-correct="true" data-quiz="dis1">
        <span class="opt-marker">B</span>Menjaga sendi tetap stabil dan segera mencari bantuan medis
    </button>

    <button class="quiz-option" data-correct="false" data-quiz="dis1">
        <span class="opt-marker">C</span>Menggerakkan sendi terus-menerus agar tidak kaku
    </button>

    <button class="quiz-option" data-correct="false" data-quiz="dis1">
        <span class="opt-marker">D</span>Mencoba mengembalikan posisi sendi sendiri tanpa bantuan tenaga kesehatan
    </button>
</div>

<div class="quiz-feedback" id="fb-dis1"></div>

</div>

<a class="article-link" href="https://www.alodokter.com/dislokasi" target="_blank" rel="noopener noreferrer">
📚 Baca artikel rujukan lengkap
</a>
</details>

            <!-- ═══ KONDISI 3: SPRAIN ═══ -->
<details class="condition-card">
    <summary>
        <div class="cond-num">03</div>
        <div>
            <div class="cond-title">Sprain (Keseleo)</div>
            <span class="cond-sub">Cedera pada ligamen akibat sendi terpelintir atau bergerak melebihi batas normal</span>
        </div>
        <div class="expand-icon">+</div>
    </summary>
    <div class="condition-body">

                    <!-- Anatomy Illustration -->
<div class="anatomy-wrap">
    <div class="anatomy-title">📍 Lokasi Umum Sprain</div>

    <svg viewBox="0 0 340 170" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">

        <!-- Tulang kaki -->
        <line x1="170" y1="20" x2="170" y2="110"
              stroke="#c9896d"
              stroke-width="8"
              stroke-linecap="round"/>

        <!-- Pergelangan kaki -->
        <circle cx="170" cy="115" r="15"
                fill="rgba(232,69,69,0.3)"
                stroke="#e84545"
                stroke-width="2"/>

        <!-- Telapak kaki -->
        <path d="M170 115 Q210 120 230 135"
              stroke="#c9896d"
              stroke-width="8"
              fill="none"
              stroke-linecap="round"/>

        <!-- Ligamen -->
        <line x1="160" y1="105" x2="185" y2="130"
              stroke="#3182ce"
              stroke-width="3"
              stroke-dasharray="4,2"/>

        <line x1="178" y1="102" x2="200" y2="125"
              stroke="#3182ce"
              stroke-width="3"
              stroke-dasharray="4,2"/>

        <!-- Area cedera -->
        <circle cx="170" cy="115" r="28"
                fill="rgba(232,69,69,0.1)"
                stroke="#e84545"
                stroke-width="2"
                stroke-dasharray="5,3"/>

        <!-- Label -->
        <text x="205" y="105"
              font-size="10"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Ligamen Cedera
        </text>

        <line x1="198" y1="108"
              x2="182" y2="115"
              stroke="#e84545"
              stroke-width="1.5"/>

        <text x="110" y="150"
              font-size="10"
              fill="#1a6bb5"
              font-weight="bold"
              font-family="sans-serif">
              Pergelangan kaki adalah lokasi sprain yang paling sering terjadi
        </text>

    </svg>
</div>

                    <div class="learn-grid">
    <section class="learn-panel">
        <p class="panel-label">📖 Pengertian</p>
        <p>Sprain atau keseleo adalah cedera yang terjadi ketika <strong>ligamen</strong> (jaringan penghubung antar tulang pada sendi) mengalami peregangan berlebihan atau robek. Cedera ini paling sering terjadi pada pergelangan kaki, lutut, dan pergelangan tangan akibat terjatuh atau gerakan yang salah.</p>
    </section>

<section class="learn-panel fact-panel">
    <p class="panel-label">💡 Fakta Penting</p>
    <p>Banyak orang menganggap keseleo sebagai cedera ringan. Padahal, <strong>robekan ligamen yang tidak ditangani dengan baik dapat menyebabkan ketidakstabilan sendi</strong> dan meningkatkan risiko cedera berulang.</p>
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
        <li>Nyeri pada sendi yang cedera, terutama saat digerakkan</li>
        <li>Pembengkakan dan memar di sekitar sendi</li>
        <li>Sendi terasa tidak stabil atau sulit menopang berat badan</li>
        <li>Rentang gerak sendi berkurang</li>
        <li>Terdengar atau terasa bunyi "pop" saat cedera terjadi</li>
    </ul>
</div>

<div class="tab-panel" data-panel="handling">
    <ul class="ilist">
        <li>Terapkan metode <strong>RICE</strong> (Rest, Ice, Compression, Elevation)</li>
        <li>Istirahatkan bagian tubuh yang mengalami keseleo</li>
        <li>Kompres dingin selama 15–20 menit setiap beberapa jam</li>
        <li>Gunakan perban elastis untuk mengurangi pembengkakan</li>
        <li>Periksa ke tenaga kesehatan jika nyeri atau bengkak tidak membaik</li>
    </ul>
</div>

<div class="tab-panel" data-panel="prevention">
    <ul class="ilist">
        <li>Lakukan pemanasan sebelum berolahraga</li>
        <li>Gunakan alas kaki yang sesuai dan nyaman</li>
        <li>Latih kekuatan otot dan keseimbangan tubuh</li>
        <li>Hindari aktivitas berisiko saat tubuh kelelahan</li>
        <li>Gunakan pelindung sendi saat diperlukan</li>
    </ul>
</div>

</div>

<div class="quiz-block" data-quiz="spr1">
    <div class="quiz-header">
        <span class="quiz-icon">🧠</span>
        <span class="quiz-title">Kuis Pilihan Ganda — Sprain</span>
    </div>

<p class="quiz-q">Bagian tubuh yang mengalami cedera pada sprain adalah...</p>

<div class="quiz-options">
    <button class="quiz-option" data-correct="false" data-quiz="spr1">
        <span class="opt-marker">A</span>Otot
    </button>

    <button class="quiz-option" data-correct="true" data-quiz="spr1">
        <span class="opt-marker">B</span>Ligamen
    </button>

    <button class="quiz-option" data-correct="false" data-quiz="spr1">
        <span class="opt-marker">C</span>Tulang
    </button>

    <button class="quiz-option" data-correct="false" data-quiz="spr1">
        <span class="opt-marker">D</span>Bursa
    </button>
</div>

<div class="quiz-feedback" id="fb-spr1"></div>

</div>

<a class="article-link" href="https://www.alodokter.com/keseleo" target="_blank" rel="noopener noreferrer">
📚 Baca artikel rujukan lengkap
</a>
</details>

            <!-- ═══ KONDISI 4: STRAIN ═══ -->
<details class="condition-card">
    <summary>
        <div class="cond-num">04</div>
        <div>
            <div class="cond-title">Strain</div>
            <span class="cond-sub">Cedera pada otot atau tendon akibat peregangan atau penggunaan berlebihan</span>
        </div>
        <div class="expand-icon">+</div>
    </summary>
    <div class="condition-body">

        </div>
        
                <!-- Anatomy Illustration -->
<div class="anatomy-wrap">
    <div class="anatomy-title">📍 Lokasi Umum Strain</div>

    <svg viewBox="0 0 340 170" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">

        <!-- Kepala -->
        <circle cx="170" cy="25" r="18"
                fill="#fde8d8"
                stroke="#c9896d"
                stroke-width="1.5"/>

        <!-- Badan -->
        <rect x="155" y="45" width="30" height="55" rx="10"
              fill="#fde8d8"
              stroke="#c9896d"
              stroke-width="1.5"/>

        <!-- Tangan -->
        <line x1="155" y1="55" x2="125" y2="90"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <line x1="185" y1="55" x2="215" y2="90"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Punggung bawah -->
        <ellipse cx="170" cy="90" rx="14" ry="10"
                 fill="rgba(232,69,69,0.3)"
                 stroke="#e84545"
                 stroke-width="2"/>

        <text x="190" y="92"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Punggung
        </text>

        <!-- Kaki kiri -->
        <line x1="165" y1="100" x2="145" y2="145"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Hamstring -->
        <ellipse cx="150" cy="120" rx="10" ry="8"
                 fill="rgba(232,69,69,0.3)"
                 stroke="#e84545"
                 stroke-width="2"/>

        <text x="105" y="122"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Hamstring
        </text>

        <!-- Betis -->
        <ellipse cx="145" cy="145" rx="9" ry="7"
                 fill="rgba(232,69,69,0.25)"
                 stroke="#e84545"
                 stroke-width="1.5"/>

        <text x="100" y="148"
              font-size="9"
              fill="#e84545"
              font-weight="bold"
              font-family="sans-serif">
              Betis
        </text>

        <!-- Kaki kanan -->
        <line x1="175" y1="100" x2="195" y2="145"
              stroke="#c9896d"
              stroke-width="4"
              stroke-linecap="round"/>

        <!-- Keterangan -->
        <text x="205" y="35"
              font-size="10"
              fill="#1a6bb5"
              font-weight="bold"
              font-family="sans-serif">
              Otot yang sering mengalami strain
        </text>

    </svg>
</div>
                  <div class="learn-grid">
    <section class="learn-panel">
        <p class="panel-label">📖 Pengertian</p>
        <p><strong>Strain</strong> adalah cedera yang terjadi pada otot atau tendon akibat peregangan berlebihan atau robekan. Kondisi ini sering terjadi saat berolahraga, mengangkat beban berat, atau melakukan gerakan mendadak.</p>
    </section>

    <section class="learn-panel fact-panel">
        <p class="panel-label">💡 Fakta Penting</p>
        <p>Strain paling sering terjadi pada <strong>otot punggung bawah, paha belakang (hamstring), dan betis</strong>. Cedera ringan dapat sembuh dalam beberapa minggu, tetapi robekan berat memerlukan penanganan medis.</p>
    </section>
</div>

<div class="tab-box" data-tabs>
    <div class="tab-buttons" role="tablist">
        <button class="tab-btn active" data-tab="symptoms">
            <span class="tab-icon">🔴</span>Kenali Gejala
        </button>

        <button class="tab-btn" data-tab="handling">
            <span class="tab-icon">🔵</span>Penanganan
        </button>

        <button class="tab-btn" data-tab="prevention">
            <span class="tab-icon">🟢</span>Pencegahan
        </button>
    </div>

    <div class="tab-panel active" data-panel="symptoms">
        <ul class="ilist">
            <li>Nyeri mendadak pada otot saat bergerak</li>
            <li>Bengkak atau memar pada area yang cedera</li>
            <li>Otot terasa lemah dan sulit digunakan</li>
            <li>Kaku atau sulit menggerakkan bagian tubuh yang terkena</li>
            <li>Kejang otot atau spasme pada area cedera</li>
        </ul>
    </div>

    <div class="tab-panel" data-panel="handling">
        <ul class="ilist">
            <li>Terapkan metode <strong>RICE</strong> (Rest, Ice, Compression, Elevation)</li>
            <li>Istirahatkan otot yang cedera dan hindari aktivitas berat</li>
            <li>Kompres dingin selama 15–20 menit setiap beberapa jam pada 48 jam pertama</li>
            <li>Gunakan perban elastis bila diperlukan untuk mengurangi pembengkakan</li>
            <li>Konsultasikan ke dokter jika nyeri berat atau tidak membaik</li>
        </ul>
    </div>

    <div class="tab-panel" data-panel="prevention">
        <ul class="ilist">
            <li>Lakukan pemanasan sebelum berolahraga</li>
            <li>Tingkatkan intensitas latihan secara bertahap</li>
            <li>Lakukan peregangan secara rutin</li>
            <li>Gunakan teknik olahraga yang benar</li>
            <li>Jaga kebugaran dan kekuatan otot</li>
        </ul>
    </div>
</div>

<div class="quiz-block" data-quiz="strain1">
    <div class="quiz-header">
        <span class="quiz-icon">🧠</span>
        <span class="quiz-title">Kuis Pilihan Ganda — Strain</span>
    </div>

    <p class="quiz-q">
        Strain merupakan cedera yang terjadi pada...
    </p>

    <div class="quiz-options">
        <button class="quiz-option" data-correct="false" data-quiz="strain1">
            <span class="opt-marker">A</span>Tulang dan sendi
        </button>

        <button class="quiz-option" data-correct="true" data-quiz="strain1">
            <span class="opt-marker">B</span>Otot atau tendon
        </button>

        <button class="quiz-option" data-correct="false" data-quiz="strain1">
            <span class="opt-marker">C</span>Ligamen dan tulang rawan
        </button>

        <button class="quiz-option" data-correct="false" data-quiz="strain1">
            <span class="opt-marker">D</span>Saraf dan pembuluh darah
        </button>
    </div>

    <div class="quiz-feedback" id="fb-strain1"></div>
</div>

<a class="article-link"
   href="https://www.alodokter.com/strain"
   target="_blank"
   rel="noopener noreferrer">
   📚 Baca artikel rujukan lengkap
</a>
</details>

        <!-- ───── SIDEBAR ───── -->
        <aside class="side-panel">
            <!-- Daily Check -->
            <div class="widget-card">
    <div class="widget-title">🚑 Cek Penanganan Cedera Akut Hari Ini</div>
    <div class="widget-sub">Tandai langkah yang sudah dilakukan saat terjadi cedera atau pencegahan trauma.</div>

    <div class="progress-track">
        <div class="progress-fill" id="progress-fill"></div>
    </div>

    <p class="progress-text" id="progress-text">0 dari 5 selesai</p>

    <div class="checklist">

        <label>
            <input type="checkbox" class="daily-check">
            🛑 Menghentikan aktivitas saat nyeri atau cedera terjadi
        </label>

        <label>
            <input type="checkbox" class="daily-check">
            ❄️ Melakukan kompres dingin pada area cedera (24–48 jam pertama)
        </label>

        <label>
            <input type="checkbox" class="daily-check">
            🧷 Mengistirahatkan bagian tubuh yang cedera (rest)
        </label>

        <label>
            <input type="checkbox" class="daily-check">
            📦 Melakukan pembalutan ringan atau kompresi jika diperlukan
        </label>

        <label>
            <input type="checkbox" class="daily-check">
            📍 Mengangkat bagian cedera lebih tinggi dari jantung (elevasi)
        </label>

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