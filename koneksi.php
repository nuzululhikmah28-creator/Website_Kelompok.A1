<?php
$conn = mysqli_connect("localhost", "root", "", "geraksehat");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>