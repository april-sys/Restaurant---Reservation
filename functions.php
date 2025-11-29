<?php
// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi database
$host     = "localhost";   // ganti sesuai setting
$user     = "root";        // ganti sesuai setting
$password = "";            // ganti sesuai setting
$db       = "db_kasir"; // ganti sesuai nama database lo

// Koneksi ke MySQL
$conn = mysqli_connect($host, $user, $password, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* --------------------------
   Fungsi-fungsi umum
---------------------------*/

// Escape string biar aman dari SQL Injection
function esc($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

// Fungsi ambil semua data query
function query($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi ambil 1 baris saja
function queryOne($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Fungsi cek login (contoh)
function cekLogin() {
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }
}
