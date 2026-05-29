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
    <title>Infeksi & Tumor Tulang - GerakSehat</title>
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
                <h1 class="hero-title">Infeksi &amp; Tumor Tulang</h1>
                <p class="hero-desc">Kenali Osteomielitis, Tuberkulosis Tulang, dan Tumor Tulang secara dini. Deteksi lebih awal berarti peluang pemulihan yang lebih baik — pelajari melalui tab interaktif, kuis, dan cek kebiasaan sehatmu.</p>
            </div>
            <div class="hero-badge-box" aria-hidden="true">
                <div class="badge-icon">🦴</div>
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

            <!-- ═══ KONDISI 1: OSTEOMIELITIS ═══ -->
            <details class="condition-card" open>
                <summary>
                    <div class="cond-num">01</div>
                    <div>
                        <div class="cond-title">Osteomielitis</div>
                        <span class="cond-sub">Infeksi bakteri pada tulang yang dapat merusak jaringan tulang secara permanen</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <!-- Anatomy Illustration -->
                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Proses Infeksi pada Tulang (Osteomielitis)</div>
                        <svg viewBox="0 0 340 180" xmlns="http://www.w3.org/2000/svg" style="max-height:160px">
                            <!-- Long bone cross section -->
                            <rect x="100" y="30" width="140" height="120" rx="20" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Medullary canal -->
                            <rect x="130" y="50" width="80" height="80" rx="12" fill="#fff0e8" stroke="#c9896d" stroke-width="1"/>
                            <!-- Periosteum highlight (infection spreading) -->
                            <rect x="96" y="26" width="148" height="128" rx="22" fill="none" stroke="#e53e3e" stroke-width="2.5" stroke-dasharray="5,3"/>
                            <!-- Bacteria dots -->
                            <circle cx="155" cy="80" r="5" fill="rgba(229,62,62,0.7)"/>
                            <circle cx="170" cy="90" r="4" fill="rgba(229,62,62,0.6)"/>
                            <circle cx="185" cy="75" r="5" fill="rgba(229,62,62,0.7)"/>
                            <circle cx="165" cy="105" r="4" fill="rgba(229,62,62,0.5)"/>
                            <circle cx="148" cy="98" r="3" fill="rgba(229,62,62,0.5)"/>
                            <!-- Labels -->
                            <text x="108" y="25" font-size="9" fill="#c0392b" font-weight="bold" font-family="sans-serif">Periosteum</text>
                            <text x="108" y="35" font-size="9" fill="#c0392b" font-family="sans-serif">(terinfeksi)</text>
                            <text x="220" y="90" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Bakteri</text>
                            <text x="220" y="100" font-size="9" fill="#e53e3e" font-family="sans-serif">patogen</text>
                            <line x1="218" y1="88" x2="192" y2="80" stroke="#e53e3e" stroke-width="1" stroke-dasharray="3,2"/>
                            <text x="134" y="168" font-size="9" fill="#c9896d" font-weight="bold" font-family="sans-serif">Rongga Meduler (sumsum)</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Osteomielitis adalah <strong>infeksi pada tulang</strong> yang disebabkan bakteri, paling sering <em>Staphylococcus aureus</em>. Bakteri bisa masuk melalui aliran darah, luka terbuka, atau operasi. Anak-anak dan lansia paling rentan.</p>
                        </section>
                        <section class="learn-panel danger-panel">
                            <p class="panel-label">⚠️ Waspadai</p>
                            <p>Osteomielitis yang tidak ditangani dapat menyebabkan <strong>kematian jaringan tulang (nekrosis)</strong> dan kerusakan permanen. Penanganan dini sangat menentukan prognosis.</p>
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
                                <li>Nyeri tulang yang <strong>intens dan menetap</strong>, biasanya di tulang panjang (lengan, kaki) — sering memburuk saat bergerak</li>
                                <li>Demam tinggi (>38°C), menggigil, dan rasa lelah luar biasa yang tidak kunjung reda</li>
                                <li>Pembengkakan, kemerahan, dan rasa panas pada area tulang yang terinfeksi</li>
                                <li>Pada anak: menolak menggerakkan anggota badan, menangis kesakitan saat disentuh</li>
                                <li>Pada kasus kronis: muncul luka atau saluran nanah (sinus tract) di kulit dekat tulang</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li><strong>Segera ke dokter</strong> — osteomielitis adalah kondisi darurat medis yang membutuhkan konfirmasi via foto rontgen, MRI, atau kultur darah</li>
                                <li>Antibiotik intravena (IV) dosis tinggi selama 4–6 minggu, dilanjutkan antibiotik oral sesuai petunjuk dokter</li>
                                <li>Operasi debridement (pembersihan jaringan mati) bila infeksi tidak respons terhadap antibiotik atau ada abses</li>
                                <li>Imobilisasi bagian yang terinfeksi untuk mencegah penyebaran dan membantu penyembuhan</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Rawat luka terbuka dengan benar — bersihkan segera, tutup dengan perban steril, dan ganti secara rutin</li>
                                <li>Kontrol penyakit kronis seperti <strong>diabetes mellitus</strong> karena kadar gula tinggi melemahkan imun dan sirkulasi</li>
                                <li>Jaga kebersihan diri dan lingkungan untuk mencegah infeksi bakteri secara umum</li>
                                <li>Setelah operasi tulang, ikuti seluruh protokol perawatan pasca bedah dari dokter untuk cegah infeksi</li>
                            </ul>
                        </div>
                    </div>

                    <!-- KUIS MCQ -->
                    <div class="quiz-block" data-quiz="ost1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Osteomielitis</span>
                        </div>
                        <p class="quiz-q">Bakteri paling umum yang menyebabkan osteomielitis adalah…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">A</span>Streptococcus pneumoniae
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="ost1">
                                <span class="opt-marker">B</span>Staphylococcus aureus
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">C</span>Escherichia coli
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">D</span>Mycobacterium leprae
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-ost1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/osteomielitis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 2: TBC TULANG ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">02</div>
                    <div>
                        <div class="cond-title">Tuberkulosis (TBC) Tulang</div>
                        <span class="cond-sub">Infeksi Mycobacterium tuberculosis yang menyerang jaringan tulang dan sendi</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Lokasi Umum TBC Tulang</div>
                        <svg viewBox="0 0 340 180" xmlns="http://www.w3.org/2000/svg" style="max-height:160px">
                            <!-- Spine simplified -->
                            <rect x="155" y="20" width="30" height="140" rx="8" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Vertebrae -->
                            <rect x="152" y="28" width="36" height="16" rx="4" fill="#f5d0be" stroke="#c9896d" stroke-width="1"/>
                            <rect x="152" y="50" width="36" height="16" rx="4" fill="#f5d0be" stroke="#c9896d" stroke-width="1"/>
                            <rect x="152" y="72" width="36" height="16" rx="4" fill="#f5d0be" stroke="#c9896d" stroke-width="1"/>
                            <!-- Infected vertebra -->
                            <rect x="150" y="94" width="40" height="18" rx="4" fill="rgba(229,62,62,0.25)" stroke="#e53e3e" stroke-width="2"/>
                            <rect x="152" y="118" width="36" height="16" rx="4" fill="#f5d0be" stroke="#c9896d" stroke-width="1"/>
                            <rect x="152" y="140" width="36" height="16" rx="4" fill="#f5d0be" stroke="#c9896d" stroke-width="1"/>
                            <!-- Annotation -->
                            <text x="205" y="100" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Vertebra</text>
                            <text x="205" y="110" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">terinfeksi TBC</text>
                            <line x1="204" y1="103" x2="192" y2="103" stroke="#e53e3e" stroke-width="1" stroke-dasharray="3,2"/>
                            <!-- Hip joints -->
                            <ellipse cx="130" cy="170" rx="22" ry="14" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <ellipse cx="210" cy="170" rx="22" ry="14" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <text x="85" y="168" font-size="9" fill="#c9896d" font-weight="bold" font-family="sans-serif">Sendi</text>
                            <text x="85" y="178" font-size="9" fill="#c9896d" font-family="sans-serif">panggul</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>TBC tulang (Pott's disease) adalah bentuk <strong>tuberkulosis ekstra paru</strong> yang menyerang tulang, paling sering tulang belakang. Bakteri <em>Mycobacterium tuberculosis</em> menyebar dari paru-paru melalui aliran darah.</p>
                        </section>
                        <section class="learn-panel fact-panel">
                            <p class="panel-label">💡 Fakta Penting</p>
                            <p>TBC tulang belakang dapat menyebabkan <strong>kelumpuhan</strong> bila tidak ditangani, karena tulang yang kolaps menekan sumsum tulang belakang.</p>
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
                                <li>Nyeri punggung <strong>terus-menerus</strong> yang tidak membaik dengan istirahat, sering memburuk di malam hari</li>
                                <li>Demam ringan persisten, berkeringat di malam hari, berat badan turun tanpa sebab jelas</li>
                                <li>Pembengkakan atau benjolan di sepanjang tulang belakang (abses dingin)</li>
                                <li>Pada kasus lanjut: kelemahan atau mati rasa pada kaki, kesulitan berjalan</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Obat Anti Tuberkulosis (<strong>OAT</strong>) kombinasi minimal 9–12 bulan — TIDAK boleh putus di tengah jalan</li>
                                <li>Imobilisasi tulang belakang dengan korset atau brace khusus selama fase aktif pengobatan</li>
                                <li>Operasi bila terjadi kompresi sumsum tulang belakang, abses besar, atau deformitas progresif</li>
                                <li>Rehabilitasi fisik bertahap setelah fase akut selesai untuk pulihkan kekuatan dan mobilitas</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Vaksinasi <strong>BCG</strong> pada bayi baru lahir untuk mencegah TBC berat termasuk TBC tulang</li>
                                <li>Deteksi dini dan pengobatan tuntas TBC paru untuk mencegah penyebaran ke tulang</li>
                                <li>Hindari kontak dekat dengan penderita TBC aktif tanpa perlindungan; ventilasi rumah yang baik</li>
                                <li>Perkuat imunitas: gizi seimbang, tidur cukup, hindari merokok dan alkohol</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="tbc1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — TBC Tulang</span>
                        </div>
                        <p class="quiz-q">Mengapa pengobatan OAT untuk TBC tulang TIDAK boleh dihentikan di tengah jalan?</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="tbc1">
                                <span class="opt-marker">A</span>Karena obatnya mahal dan sayang dibuang
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="tbc1">
                                <span class="opt-marker">B</span>Karena dokter sudah menetapkan jadwal dan tidak bisa diubah
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="tbc1">
                                <span class="opt-marker">C</span>Karena memicu resistansi bakteri (MDR-TB) sehingga semakin sulit diobati
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="tbc1">
                                <span class="opt-marker">D</span>Karena bakteri TBC hanya mati jika obat diminum tepat 9 bulan persis
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-tbc1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/tuberkulosis-tulang" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 3: TUMOR TULANG ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">03</div>
                    <div>
                        <div class="cond-title">Tumor Tulang</div>
                        <span class="cond-sub">Pertumbuhan sel abnormal pada tulang, dapat bersifat jinak maupun ganas</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Lokasi Umum Tumor Tulang</div>
                        <svg viewBox="0 0 340 180" xmlns="http://www.w3.org/2000/svg" style="max-height:160px">
                            <!-- Femur bone -->
                            <path d="M140 20 Q135 60 130 100 Q128 140 135 170" stroke="#c9896d" stroke-width="18" fill="none" stroke-linecap="round"/>
                            <path d="M140 20 Q135 60 130 100 Q128 140 135 170" stroke="#fde8d8" stroke-width="14" fill="none" stroke-linecap="round"/>
                            <!-- Tumor mass near metaphysis -->
                            <ellipse cx="132" cy="55" rx="22" ry="16" fill="rgba(229,62,62,0.3)" stroke="#e53e3e" stroke-width="2"/>
                            <text x="160" y="52" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Tumor</text>
                            <text x="160" y="62" font-size="9" fill="#e53e3e" font-family="sans-serif">(metafisis)</text>
                            <line x1="158" y1="56" x2="154" y2="56" stroke="#e53e3e" stroke-width="1" stroke-dasharray="3,2"/>
                            <!-- Pelvis outline -->
                            <path d="M185 110 Q200 90 230 95 Q255 100 260 120 Q255 145 230 148 Q200 150 185 130 Z" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Pelvis tumor -->
                            <ellipse cx="220" cy="120" rx="18" ry="12" fill="rgba(229,62,62,0.25)" stroke="#e53e3e" stroke-width="1.5" stroke-dasharray="3,2"/>
                            <text x="240" y="115" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Metastasis</text>
                            <text x="240" y="125" font-size="9" fill="#e53e3e" font-family="sans-serif">pelvis</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Tumor tulang adalah <strong>pertumbuhan sel abnormal</strong> di tulang. Bisa jinak (osteoma, osteokondroma) atau ganas (osteosarkoma, kondrosarkoma). Tumor ganas primer tulang jarang, namun metastasis tulang dari kanker lain cukup umum.</p>
                        </section>
                        <section class="learn-panel danger-panel">
                            <p class="panel-label">⚠️ Penting</p>
                            <p>Nyeri tulang yang <strong>terus-menerus, memburuk di malam hari</strong>, atau disertai benjolan perlu dievaluasi dokter segera — jangan abaikan sebagai "pegal biasa".</p>
                        </section>
                    </div>

                    <div class="tab-box" data-tabs>
                        <div class="tab-buttons" role="tablist">
                            <button class="tab-btn active" data-tab="symptoms"><span class="tab-icon">🔴</span>Kenali Gejala</button>
                            <button class="tab-btn" data-tab="handling"><span class="tab-icon">🔵</span>Penanganan</button>
                            <button class="tab-btn" data-tab="prevention"><span class="tab-icon">🟢</span>Deteksi Dini</button>
                        </div>
                        <div class="tab-panel active" data-panel="symptoms">
                            <ul class="ilist">
                                <li>Nyeri tulang <strong>progresif</strong> — dimulai ringan lalu memburuk, terutama saat malam hari atau aktivitas fisik</li>
                                <li>Benjolan atau pembengkakan yang teraba di area tulang, tidak nyeri tekan di awal</li>
                                <li>Fraktur patologis — tulang patah mendadak tanpa trauma berarti (karena tulang melemah akibat tumor)</li>
                                <li>Penurunan berat badan, kelelahan kronik, dan demam ringan bila tumor bersifat ganas</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Diagnosis pasti melalui <strong>biopsi tulang</strong> — hasil histopatologi menentukan jenis dan rencana pengobatan</li>
                                <li>Tumor jinak: pantau rutin; bila membesar atau simtomatik → operasi eksisi untuk mengangkat massa</li>
                                <li>Tumor ganas: kombinasi <strong>kemoterapi, radioterapi, dan operasi</strong> sesuai stadium dan jenis tumor</li>
                                <li>Penanganan di pusat onkologi terpadu dengan tim multidisiplin (dokter bedah, onkolog, radioterapis)</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Tidak ada pencegahan pasti untuk tumor primer tulang, namun <strong>deteksi dini sangat menentukan keberhasilan pengobatan</strong></li>
                                <li>Periksakan segera ke dokter bila ada nyeri tulang persisten >2 minggu tanpa sebab jelas</li>
                                <li>Kendalikan faktor risiko kanker umum: hindari paparan radiasi berlebihan dan zat karsinogen</li>
                                <li>Lakukan pemeriksaan berkala bila ada riwayat kanker dalam keluarga atau riwayat penyakit tulang sebelumnya</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="tum1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Tumor Tulang</span>
                        </div>
                        <p class="quiz-q">Pemeriksaan definitif untuk memastikan jenis tumor tulang (jinak atau ganas) adalah…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="tum1">
                                <span class="opt-marker">A</span>Foto rontgen saja sudah cukup untuk diagnosis pasti
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="tum1">
                                <span class="opt-marker">B</span>Pemeriksaan darah lengkap (Complete Blood Count)
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="tum1">
                                <span class="opt-marker">C</span>Biopsi tulang dengan pemeriksaan histopatologi
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="tum1">
                                <span class="opt-marker">D</span>CT Scan tanpa kontras
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-tum1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/tumor-tulang" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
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
                    <label><input type="checkbox" class="daily-check"> 💧 Minum air cukup (6–8 gelas) dan konsumsi kalsium yang cukup</label>
                    <label><input type="checkbox" class="daily-check"> 🌞 Berjemur 10–15 menit pagi hari untuk sintesis Vitamin D</label>
                    <label><input type="checkbox" class="daily-check"> 🤸 Olahraga ringan penanggung beban (jalan kaki, senam)</label>
                    <label><input type="checkbox" class="daily-check"> 🚭 Tidak merokok dan batasi alkohol demi kesehatan tulang</label>
                    <label><input type="checkbox" class="daily-check"> 📝 Waspadai perubahan tubuh yang tidak biasa dan catat gejalanya</label>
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
                Informasi ini bersifat edukatif dan <strong>tidak menggantikan diagnosis dokter</strong>. Nyeri tulang persisten, demam tidak jelas, atau benjolan baru perlu segera dievaluasi tenaga medis.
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
    "🦴 Konsumsi kalsium 1.000–1.200 mg per hari melalui susu, keju, tahu, atau tempe untuk menjaga kepadatan tulang.",
    "🌞 Paparan sinar matahari pagi 10–15 menit membantu produksi Vitamin D yang esensial untuk penyerapan kalsium.",
    "🚶 Olahraga weight-bearing seperti jalan kaki 30 menit sehari terbukti meningkatkan densitas tulang.",
    "🩺 Luka terbuka yang tidak bersih dapat menjadi pintu masuk bakteri ke tulang — rawat dengan segera.",
    "🚭 Merokok menurunkan densitas tulang dan memperburuk sirkulasi darah ke jaringan tulang.",
    "💊 Penderita TBC paru yang tidak tuntas berobat berisiko bakteri menyebar ke tulang — selesaikan terapi OAT.",
    "📋 Nyeri tulang yang tidak kunjung reda >2 minggu, terutama saat malam, perlu dievaluasi dokter segera.",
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