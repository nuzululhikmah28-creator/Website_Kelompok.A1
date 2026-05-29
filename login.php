<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $e = mysqli_real_escape_string($conn, $_POST['email']);
    $p = mysqli_real_escape_string($conn, $_POST['pass']);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$e' AND password='$p'");

    if(mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_assoc($q);
        $_SESSION['nama'] = $d['nama'];
        $_SESSION['user_id'] = $d['id'];

        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - GerakSehat</title>
    <style>
        body { font-family: sans-serif; background: #0f4c81; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-radius: 20px; width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #0f4c81; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .logo { width: 100px; height: 100px; object-fit: cover; margin-bottom: 10px;}
        .close-btn{position:fixed;top:15px;right:20px;font-size:40px;text-decoration:none;color:#0f4c81;font-weight:bold;z-index:9999;transition:0.3s;}
        .close-btn:hover{color:#5aa8ff;transform:scale(1.1);}
    #close-login-btn{position:fixed !important;top:15px !important;right:20px !important;width:45px;height:45px;display:flex !important;justify-content:center;align-items:center;
background:white;color:#0f4c81;border-radius:50%;font-size:28px;font-weight:bold;text-decoration:none;z-index:999999 !important;box-shadow:0 5px 15px rgba(0,0,0,0.2);transition:0.3s;}

#close-login-btn:hover{
    transform:scale(1.1);
    background:#0f4c81;
    color:white;
}
    </style>
</head>
<body>
    <a href="index.php" id="close-login-btn">✕</a>

    <div class="box">
    
    <img src="Assets/images/ORTOPEDIC.jpg" class="logo">

    <h2>Login GerakSehat</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="pass" placeholder="Password" required>
        <button name="login">Masuk</button>
    </form>

    <p>Baru? <a href="register.php">Daftar Akun</a></p>
</div>
</body>
</html>