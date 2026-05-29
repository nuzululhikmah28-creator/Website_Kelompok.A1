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
    <title>Penyakit Metabolik & Degeneratif Tulang - GerakSehat</title>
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
                <h1 class="hero-title">Penyakit Metabolik &amp; Degeneratif</h1>
                <p class="hero-desc">Pahami Osteoporosis, Osteoartritis, dan Gout (Asam Urat) — tiga kondisi tulang dan sendi yang sangat umum namun sering disepelekan. Pelajari cara kenali, tangani, dan cegah melalui tab interaktif dan kuis.</p>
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

            <!-- ═══ KONDISI 1: OSTEOPOROSIS ═══ -->
            <details class="condition-card" open>
                <summary>
                    <div class="cond-num">01</div>
                    <div>
                        <div class="cond-title">Osteoporosis</div>
                        <span class="cond-sub">Penurunan kepadatan tulang sehingga tulang mudah rapuh dan patah</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <!-- Anatomy Illustration -->
                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Perbandingan Tulang Normal vs Osteoporosis</div>
                        <svg viewBox="0 0 340 160" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">
                            <!-- Normal bone cross-section (left) -->
                            <rect x="20" y="30" width="130" height="100" rx="10" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <text x="72" y="22" font-size="9" fill="#4a3fa0" font-weight="bold" font-family="sans-serif" text-anchor="middle">TULANG NORMAL</text>
                            <!-- Dense trabeculae -->
                            <line x1="35" y1="50" x2="135" y2="50" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="35" y1="65" x2="135" y2="65" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="35" y1="80" x2="135" y2="80" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="35" y1="95" x2="135" y2="95" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="35" y1="110" x2="135" y2="110" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="50" y1="35" x2="50" y2="125" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="70" y1="35" x2="70" y2="125" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="90" y1="35" x2="90" y2="125" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="110" y1="35" x2="110" y2="125" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>
                            <line x1="130" y1="35" x2="130" y2="125" stroke="#c9896d" stroke-width="1.5" opacity="0.5"/>

                            <!-- Arrow -->
                            <text x="170" y="85" font-size="20" fill="#4a3fa0" font-family="sans-serif" text-anchor="middle">→</text>

                            <!-- Osteoporosis bone (right) -->
                            <rect x="190" y="30" width="130" height="100" rx="10" fill="#fde8d8" stroke="#e53e3e" stroke-width="2"/>
                            <text x="242" y="22" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif" text-anchor="middle">OSTEOPOROSIS</text>
                            <!-- Sparse trabeculae -->
                            <line x1="205" y1="55" x2="305" y2="55" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <line x1="205" y1="85" x2="305" y2="85" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <line x1="205" y1="110" x2="305" y2="110" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <line x1="225" y1="35" x2="225" y2="125" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <line x1="265" y1="35" x2="265" y2="125" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <line x1="300" y1="35" x2="300" y2="125" stroke="#c9896d" stroke-width="1" opacity="0.35"/>
                            <!-- Large pores -->
                            <circle cx="240" cy="70" r="10" fill="white" opacity="0.8"/>
                            <circle cx="280" cy="100" r="12" fill="white" opacity="0.8"/>
                            <circle cx="215" cy="100" r="8" fill="white" opacity="0.8"/>
                            <text x="242" y="150" font-size="8" fill="#e53e3e" font-family="sans-serif" text-anchor="middle">Rongga lebih besar</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Osteoporosis terjadi ketika <strong>kepadatan dan kualitas tulang berkurang</strong>, membuat tulang berpori dan rapuh. Kondisi ini sering disebut "silent disease" karena tidak bergejala hingga patah tulang terjadi.</p>
                        </section>
                        <section class="learn-panel fact-panel">
                            <p class="panel-label">💡 Fakta Penting</p>
                            <p>Wanita pascamenopause kehilangan kepadatan tulang <strong>2–3% per tahun</strong> karena penurunan estrogen. Ini adalah masa kritis untuk pencegahan.</p>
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
                                <li>Seringkali <strong>tidak ada gejala</strong> sampai terjadi patah tulang — oleh karena itu disebut "silent disease"</li>
                                <li>Nyeri punggung bawah akibat fraktur kompresi vertebra, terutama saat duduk atau berdiri lama</li>
                                <li>Postur membungkuk (kifosis) dan penurunan tinggi badan secara bertahap seiring waktu</li>
                                <li>Tulang mudah patah dengan trauma ringan — pinggul, pergelangan tangan, dan tulang belakang paling sering</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Pemeriksaan <strong>densitometri tulang (DEXA scan)</strong> untuk mengukur kepadatan tulang dan menentukan pengobatan</li>
                                <li>Suplemen kalsium (1.200 mg/hari) dan Vitamin D (800–1.000 IU/hari) sesuai anjuran dokter</li>
                                <li>Obat antiosteoporosis (bisphosphonate, dll.) hanya dengan resep dokter setelah evaluasi komprehensif</li>
                                <li>Latihan beban dan keseimbangan untuk memperkuat tulang dan mencegah jatuh</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Bangun tulang kuat sejak muda dengan asupan <strong>kalsium dan Vitamin D</strong> yang cukup setiap hari</li>
                                <li>Olahraga weight-bearing (jalan kaki, jogging, senam) minimal <strong>30 menit, 5× seminggu</strong></li>
                                <li>Hindari merokok dan konsumsi alkohol berlebihan — keduanya mempercepat kehilangan massa tulang</li>
                                <li>Modifikasi rumah untuk cegah jatuh: singkirkan karpet licin, pasang pegangan di kamar mandi</li>
                            </ul>
                        </div>
                    </div>

                    <!-- KUIS MCQ -->
                    <div class="quiz-block" data-quiz="ost1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Osteoporosis</span>
                        </div>
                        <p class="quiz-q">Osteoporosis disebut "silent disease" karena…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">A</span>Penyakitnya sangat langka sehingga jarang dibicarakan
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="ost1">
                                <span class="opt-marker">B</span>Tidak menunjukkan gejala sampai terjadi patah tulang
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">C</span>Hanya menyerang orang tua sehingga tidak perlu dikhawatirkan sejak muda
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="ost1">
                                <span class="opt-marker">D</span>Tidak ada obatnya sehingga dokter tidak membicarakannya
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-ost1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/osteoporosis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 2: OSTEOARTRITIS ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">02</div>
                    <div>
                        <div class="cond-title">Osteoartritis</div>
                        <span class="cond-sub">Kerusakan tulang rawan sendi akibat penuaan dan tekanan berulang</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Perbandingan Sendi Normal vs Osteoartritis</div>
                        <svg viewBox="0 0 340 160" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">
                            <!-- Normal joint (left) -->
                            <text x="72" y="22" font-size="9" fill="#4a3fa0" font-weight="bold" font-family="sans-serif" text-anchor="middle">SENDI NORMAL</text>
                            <rect x="20" y="28" width="110" height="35" rx="8" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Smooth cartilage -->
                            <rect x="20" y="58" width="110" height="10" rx="3" fill="#a8d8ea" stroke="#5ba3c9" stroke-width="1"/>
                            <!-- Joint space with synovial fluid -->
                            <rect x="20" y="68" width="110" height="12" rx="0" fill="#e8f4f8" stroke="#5ba3c9" stroke-width="0.5"/>
                            <rect x="20" y="80" width="110" height="10" rx="3" fill="#a8d8ea" stroke="#5ba3c9" stroke-width="1"/>
                            <rect x="20" y="90" width="110" height="35" rx="8" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <text x="72" y="150" font-size="8" fill="#5ba3c9" font-family="sans-serif" text-anchor="middle">Tulang rawan tebal & halus</text>

                            <!-- Arrow -->
                            <text x="170" y="85" font-size="20" fill="#4a3fa0" font-family="sans-serif" text-anchor="middle">→</text>

                            <!-- OA joint (right) -->
                            <text x="242" y="22" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif" text-anchor="middle">OSTEOARTRITIS</text>
                            <rect x="190" y="28" width="130" height="35" rx="8" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Thinned, irregular cartilage -->
                            <path d="M190 63 Q220 57 250 62 Q280 57 320 63" stroke="#5ba3c9" stroke-width="2" fill="none"/>
                            <!-- Bone spurs -->
                            <polygon points="190,63 182,55 196,62" fill="#e8c49a" stroke="#c9896d" stroke-width="1"/>
                            <polygon points="320,63 328,55 314,62" fill="#e8c49a" stroke="#c9896d" stroke-width="1"/>
                            <!-- Narrowed joint space -->
                            <rect x="190" y="63" width="130" height="5" rx="0" fill="#fff0c8"/>
                            <path d="M190 68 Q220 72 250 68 Q280 72 320 68" stroke="#5ba3c9" stroke-width="2" fill="none"/>
                            <rect x="190" y="68" width="130" height="35" rx="8" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <text x="290" y="150" font-size="8" fill="#e53e3e" font-family="sans-serif" text-anchor="middle">Rawan tipis + taji tulang</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Osteoartritis adalah <strong>degenerasi tulang rawan sendi</strong> yang menyebabkan tulang bergesekan langsung satu sama lain. Paling sering terjadi di lutut, pinggul, jari, dan tulang belakang — dipengaruhi usia, berat badan, dan riwayat cedera.</p>
                        </section>
                        <section class="learn-panel myth-panel">
                            <p class="panel-label">✅ Mitos vs Fakta</p>
                            <p>Mitos: "Sendi bunyi berarti artritis." Fakta: Bunyi sendi umumnya tidak berbahaya. Yang perlu diwaspadai adalah <strong>nyeri + bengkak + kaku</strong> yang menetap.</p>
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
                                <li>Nyeri sendi yang memburuk setelah aktivitas dan membaik dengan istirahat — terutama di lutut, pinggul, atau jari</li>
                                <li>Kekakuan sendi di pagi hari yang berlangsung <strong>&lt;30 menit</strong> (berbeda dengan artritis reumatoid yang >1 jam)</li>
                                <li>Sendi terasa kasar atau "berderak" (krepitasi) saat digerakkan</li>
                                <li>Pembengkakan sendi ringan, terbentuknya taji tulang (osteofit) yang teraba sebagai benjolan keras</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Kurangi berat badan — setiap <strong>1 kg penurunan BB</strong> mengurangi beban pada lutut sebesar 4 kg</li>
                                <li>Fisioterapi untuk perkuat otot di sekitar sendi dan jaga rentang gerak agar tidak memburuk</li>
                                <li>Obat pereda nyeri (paracetamol, NSAID topikal) sesuai anjuran dokter bila nyeri mengganggu aktivitas</li>
                                <li>Injeksi asam hialuronat atau kortikosteroid intra-sendi untuk kasus sedang-berat; operasi penggantian sendi bila stadium lanjut</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Pertahankan <strong>berat badan ideal</strong> — obesitas adalah faktor risiko terbesar osteoartritis lutut</li>
                                <li>Olahraga low-impact seperti berenang, bersepeda, atau yoga untuk jaga mobilitas tanpa beban berlebih pada sendi</li>
                                <li>Lindungi sendi saat berolahraga — gunakan alas kaki yang tepat dan hindari gerakan repetitif berlebihan</li>
                                <li>Hindari posisi jongkok atau berlutut terlalu lama; selingi dengan istirahat dan peregangan</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="oar1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Osteoartritis</span>
                        </div>
                        <p class="quiz-q">Kekakuan sendi pada osteoartritis di pagi hari biasanya berlangsung…</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="true" data-quiz="oar1">
                                <span class="opt-marker">A</span>Kurang dari 30 menit, lalu membaik setelah bergerak
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="oar1">
                                <span class="opt-marker">B</span>Lebih dari 1 jam dan tidak membaik meski bergerak
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="oar1">
                                <span class="opt-marker">C</span>Sepanjang hari tanpa perubahan sama sekali
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="oar1">
                                <span class="opt-marker">D</span>Tepat 1 jam, kemudian hilang sepenuhnya
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-oar1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/osteoartritis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
                </div>
            </details>

            <!-- ═══ KONDISI 3: GOUT ═══ -->
            <details class="condition-card">
                <summary>
                    <div class="cond-num">03</div>
                    <div>
                        <div class="cond-title">Gout (Asam Urat)</div>
                        <span class="cond-sub">Penumpukan kristal asam urat di sendi yang menyebabkan nyeri mendadak dan parah</span>
                    </div>
                    <div class="expand-icon">+</div>
                </summary>
                <div class="condition-body">

                    <div class="anatomy-wrap">
                        <div class="anatomy-title">📍 Kristal Urat pada Sendi Jempol Kaki (Lokasi Paling Umum)</div>
                        <svg viewBox="0 0 340 160" xmlns="http://www.w3.org/2000/svg" style="max-height:150px">
                            <!-- Foot outline simplified -->
                            <ellipse cx="170" cy="110" rx="90" ry="40" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Big toe -->
                            <ellipse cx="100" cy="88" rx="30" ry="20" fill="#fde8d8" stroke="#c9896d" stroke-width="1.5"/>
                            <!-- Inflammation at big toe joint -->
                            <ellipse cx="128" cy="93" rx="18" ry="14" fill="rgba(229,62,62,0.35)" stroke="#e53e3e" stroke-width="2.5"/>
                            <!-- Uric acid crystals (sharp needles) -->
                            <line x1="125" y1="88" x2="135" y2="78" stroke="#4a3fa0" stroke-width="1.5" stroke-linecap="round"/>
                            <line x1="130" y1="90" x2="142" y2="82" stroke="#4a3fa0" stroke-width="1.5" stroke-linecap="round"/>
                            <line x1="127" y1="95" x2="140" y2="100" stroke="#4a3fa0" stroke-width="1.5" stroke-linecap="round"/>
                            <line x1="122" y1="97" x2="112" y2="105" stroke="#4a3fa0" stroke-width="1.5" stroke-linecap="round"/>
                            <!-- Labels -->
                            <text x="155" y="76" font-size="9" fill="#4a3fa0" font-weight="bold" font-family="sans-serif">Kristal urat</text>
                            <text x="155" y="86" font-size="9" fill="#4a3fa0" font-family="sans-serif">(jarum tajam)</text>
                            <line x1="153" y1="80" x2="142" y2="83" stroke="#4a3fa0" stroke-width="1" stroke-dasharray="3,2"/>
                            <text x="165" y="108" font-size="9" fill="#e53e3e" font-weight="bold" font-family="sans-serif">Radang & nyeri</text>
                            <text x="75" y="130" font-size="9" fill="#c9896d" font-weight="bold" font-family="sans-serif">Ibu jari kaki (MTP joint)</text>
                        </svg>
                    </div>

                    <div class="learn-grid">
                        <section class="learn-panel">
                            <p class="panel-label">📖 Pengertian</p>
                            <p>Gout terjadi ketika kadar <strong>asam urat dalam darah terlalu tinggi</strong> (hiperurisemia) hingga membentuk kristal berbentuk jarum yang menumpuk di sendi. Serangan biasanya mendadak, sangat nyeri, dan terjadi di malam hari.</p>
                        </section>
                        <section class="learn-panel purple-panel">
                            <p class="panel-label">💡 Perlu Tahu</p>
                            <p>Asam urat tinggi <strong>tidak selalu bergejala</strong>. Namun bila tidak dikontrol, kristal bisa menumpuk di ginjal dan membentuk batu ginjal selain merusak sendi.</p>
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
                                <li>Nyeri sendi mendadak dan sangat parah, sering di ibu jari kaki — muncul tiba-tiba di malam hari</li>
                                <li>Sendi yang terserang terasa sangat <strong>panas, merah, bengkak</strong>, dan bahkan sentuhan lembaran seprai pun terasa menyiksa</li>
                                <li>Serangan biasanya memuncak dalam 12–24 jam, lalu mereda dalam beberapa hari hingga minggu</li>
                                <li>Pada gout kronis: terbentuk <strong>tophi</strong> (benjolan keras putih di bawah kulit) di sekitar sendi, telinga, atau jari</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="handling">
                            <ul class="ilist">
                                <li>Saat serangan akut: istirahatkan sendi, kompres es (bungkus kain) 20 menit beberapa kali sehari</li>
                                <li>Obat NSAID (ibuprofen, naproxen) atau kolkisin untuk meredakan serangan akut — sesuai resep dokter</li>
                                <li>Obat penurun asam urat (allopurinol, febuxostat) untuk pencegahan jangka panjang pada kasus berulang</li>
                                <li>Minum air putih <strong>2–3 liter per hari</strong> untuk membantu pengeluaran asam urat melalui ginjal</li>
                            </ul>
                        </div>
                        <div class="tab-panel" data-panel="prevention">
                            <ul class="ilist">
                                <li>Batasi makanan tinggi purin: jeroan, seafood (udang, kepiting, cumi), daging merah, dan kaldu kental</li>
                                <li>Hindari minuman beralkohol, terutama <strong>bir</strong>, dan minuman manis berpemanis fruktosa tinggi</li>
                                <li>Jaga berat badan ideal — obesitas meningkatkan produksi asam urat dan menurunkan ekskresinya</li>
                                <li>Periksa kadar asam urat secara rutin terutama jika ada riwayat keluarga atau pernah serangan sebelumnya</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quiz-block" data-quiz="gut1">
                        <div class="quiz-header">
                            <span class="quiz-icon">🧠</span>
                            <span class="quiz-title">Kuis Pilihan Ganda — Gout</span>
                        </div>
                        <p class="quiz-q">Makanan manakah yang PALING perlu dibatasi oleh penderita gout untuk mencegah serangan?</p>
                        <div class="quiz-options">
                            <button class="quiz-option" data-correct="false" data-quiz="gut1">
                                <span class="opt-marker">A</span>Nasi putih dan roti tawar
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="gut1">
                                <span class="opt-marker">B</span>Sayur brokoli dan bayam rebus
                            </button>
                            <button class="quiz-option" data-correct="true" data-quiz="gut1">
                                <span class="opt-marker">C</span>Jeroan, seafood, dan daging merah (tinggi purin)
                            </button>
                            <button class="quiz-option" data-correct="false" data-quiz="gut1">
                                <span class="opt-marker">D</span>Buah-buahan segar seperti apel dan pear
                            </button>
                        </div>
                        <div class="quiz-feedback" id="fb-gut1"></div>
                    </div>

                    <a class="article-link" href="https://www.alodokter.com/gout-arthritis" target="_blank" rel="noopener noreferrer">📚 Baca artikel rujukan lengkap</a>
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
                    <label><input type="checkbox" class="daily-check"> 💧 Minum 2–3 liter air putih untuk bantu keluarkan asam urat</label>
                    <label><input type="checkbox" class="daily-check"> 🥗 Batasi makanan tinggi purin dan gula fruktosa hari ini</label>
                    <label><input type="checkbox" class="daily-check"> 🚶 Olahraga ringan 30 menit (jalan kaki atau berenang)</label>
                    <label><input type="checkbox" class="daily-check"> ☀️ Berjemur pagi 10–15 menit untuk sintesis Vitamin D</label>
                    <label><input type="checkbox" class="daily-check"> ⚖️ Menjaga berat badan dan menghindari makanan berlemak tinggi</label>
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
                Informasi ini bersifat edukatif dan <strong>tidak menggantikan diagnosis dokter</strong>. Nyeri sendi yang intens, berulang, atau disertai pembengkakan perlu dievaluasi tenaga medis untuk penanganan yang tepat.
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
    "💧 Minum 2–3 liter air putih sehari adalah cara paling mudah untuk membantu ginjal membuang asam urat berlebih.",
    "🥛 Produk susu rendah lemak seperti susu skim dan yogurt terbukti menurunkan kadar asam urat — konsumsi setiap hari.",
    "🏊 Berenang dan bersepeda adalah olahraga terbaik untuk penderita osteoartritis karena minim beban pada sendi.",
    "⚖️ Setiap 1 kg penurunan berat badan mengurangi 4 kg tekanan pada lutut — mulai dari perubahan kecil di meja makan.",
    "☀️ 10–15 menit sinar matahari pagi membantu sintesis Vitamin D yang esensial untuk penyerapan kalsium tulang.",
    "🚭 Merokok dan alkohol mempercepat kehilangan massa tulang — dua kebiasaan ini paling merusak kesehatan tulang.",
    "📊 Pemeriksaan densitometri tulang (DEXA scan) dianjurkan untuk wanita ab usia 65 tahun atau lebih muda dengan faktor risiko.",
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