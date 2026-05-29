<?php
session_start();
include 'koneksi.php';

if(isset($_POST['skor']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $hari_ini = date('Y-m-d');

    // Update tanggal terakhir main di database
    $query = "UPDATE users SET last_kuis_date = '$hari_ini' WHERE id = '$user_id'";
    mysqli_query($conn, $query);

    echo "<script>alert('Terima kasih! Kuis hari ini selesai.'); window.location='index.php';</script>";
} else {
    header("Location: index.php");
}
?>