<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once $_SERVER['DOCUMENT_ROOT'] . '/GerakSehat/koneksi.php';
?>

<nav class="top-navbar">
    <div class="navbar-left">
        <a href="/GerakSehat/index.php">
            <img src="/GerakSehat/Assets/images/logo polije gabung.png" alt="Logo">
        </a>
    </div>

    <div class="navbar-right">
        <?php if(isset($_SESSION['nama'])): ?>
            <div class="profile-dropdown">
                <a href="/GerakSehat/pengaturan.php" class="user-profile">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['nama']); ?></span>
                    <?php 
                    $user_nama = $_SESSION['nama'];
                    $q = mysqli_query($conn, "SELECT foto FROM users WHERE nama = '$user_nama'");
                    $d = mysqli_fetch_assoc($q);
                    $path = (!empty($d['foto']) && file_exists($_SERVER['DOCUMENT_ROOT']."/GerakSehat/uploads/".$d['foto'])) 
                            ? "/GerakSehat/uploads/".$d['foto'] 
                            : "https://ui-avatars.com/api/?name=".urlencode($user_nama)."&background=0f4c81&color=fff";
                    ?>
                    <img src="<?= $path ?>" class="profile-img">
                </a>
                <div class="dropdown-content">
                    <a href="/GerakSehat/logout.php" class="btn-logout">Keluar</a>
                </div>
            </div>
        <?php else: ?>
            <a href="/GerakSehat/login.php" class="btn-login">Login / Daftar</a>
        <?php endif; ?>
    </div>
    <button id="burger-btn">☰</button>
</nav>

<div id="sidebar">
    <a href="javascript:void(0)" id="close-btn">&times;</a>
    <div class="sidebar-menu">
        <a href="/GerakSehat/index.php#beranda">Beranda</a>
        <a href="/GerakSehat/index.php#penyakit">Informasi Penyakit</a>
        <a href="/GerakSehat/index.php#skrining">Kalkulator</a>
        <a href="/GerakSehat/index.php#kuis">Kuis</a>
    </div>
</div>