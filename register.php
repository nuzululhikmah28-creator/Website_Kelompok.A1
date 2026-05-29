<?php
include 'koneksi.php';
if(isset($_POST['daftar'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['pass']; // Sebaiknya gunakan password_hash jika sudah mahir
    
    // Cek apakah email sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$pass')");
        if($query){
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Member - GerakSehat</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f4c81; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-radius: 20px; width: 380px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        h2 { color: #0f4c81; margin-bottom: 10px; }
        p.sub { color: #666; font-size: 14px; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0f4c81; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; margin-top: 10px; }
        button:hover { background: #102a43; }
        .footer-link { margin-top: 20px; font-size: 14px; color: #666; }
        .footer-link a { color: #0f4c81; text-decoration: none; font-weight: bold; }
        .logo { width: 100px; height: 100px; object-fit: cover; margin-bottom: 10px;}
    </style>
</head>
<body>
    
    <div class="box">

        <img src="Assets/images/ORTOPEDIC.jpg" class="logo">

        <h2>Gabung GerakSehat</h2>
        <p class="sub">Daftar untuk akses kuis dan kalkulator kesehatan.</p>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Alamat Email" required>
            <input type="password" name="pass" placeholder="Buat Password" required>
            <button name="daftar">Buat Akun Sekarang</button>
        </form>
        <div class="footer-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</body>
</html>