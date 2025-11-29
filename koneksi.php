<?php
$host = "localhost";    // server
$user = "root";         // default user XAMPP
$pass = "";             // defaultnya kosong
$db   = "db_kasir";     // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
