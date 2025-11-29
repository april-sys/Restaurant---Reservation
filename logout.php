<?php
session_start(); // mulai session
session_destroy(); // hapus semua session
header("Location: login.php"); // arahkan ke login
exit();
?>
