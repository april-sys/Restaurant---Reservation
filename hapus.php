<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php?error=ID menu tidak ditemukan");
    exit;
}

$id = intval($_GET['id']);

// Cari data menu
$query = mysqli_query($conn, "SELECT * FROM menu WHERE id = $id");
if (mysqli_num_rows($query) == 0) {
    header("Location: index.php?error=Menu tidak ditemukan");
    exit;
}

$menu = mysqli_fetch_assoc($query);

// Hapus file gambar kalau ada
if ($menu['img'] && file_exists("uploads/" . $menu['img'])) {
    unlink("uploads/" . $menu['img']);
}

// Hapus data menu
$delete = mysqli_query($conn, "DELETE FROM menu WHERE id = $id");

if ($delete) {
    header("Location: index.php?success=Menu berhasil dihapus");
    exit;
} else {
    header("Location: index.php?error=Gagal menghapus menu");
    exit;
}
?>
