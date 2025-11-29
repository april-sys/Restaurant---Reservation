<?php
// Koneksi ke database localhost
$host = "localhost";
$user = "root"; // default user XAMPP
$pass = "";     // default password XAMPP kosong
$db   = "db_kasir"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses register
if (isset($_POST['nama']) && isset($_POST['username']) && isset($_POST['password'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek username sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah dipakai!";
    } else {
        $query = mysqli_query($conn, "INSERT INTO admin (nama, username, password) VALUES ('$nama', '$username', MD5('$password'))");
        if ($query) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        /* Video background */
        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        /* Card register melayang */
        .register-card {
            background: rgba(255, 192, 203, 0.3);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(3px);
            padding: 2rem;
            max-width: 420px;
            margin: auto;
            animation: float 4s ease-in-out infinite;
        }
        /* Animasi melayang */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .btn-soft {
    background-color: #f8a5c2; /* soft pink */
    color: white;
    border-radius: 10px;
    transition: 0.3s;
}
.btn-soft:hover {
    background-color: #f78fb3; /* pink sedikit lebih tua pas hover */
}

.btn-outline-soft {
    border: 1px solid #f8a5c2;
    color: #f8a5c2;
    border-radius: 10px;
    transition: 0.3s;
}
.btn-outline-soft:hover {
    background-color: #f8a5c2;
    color: white;
}
        .form-control {
            border-radius: 10px;
        }
        label {
            font-weight: bold;
            color: #fff;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        h3 {
            font-weight: 600;
            color: #fff;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>

    <!-- Video Background -->
    <video autoplay muted loop class="bg-video">
        <source src="video_bread.mp4" type="video/mp4">
    </video>

    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="register-card">
            <h3 class="text-center mb-4">Selamat Bergabung</h3>
            <?php if (isset($error)) { ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php } ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Buat username">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Buat password">
                </div>
                <button type="submit" class="btn btn-soft w-100 mb-2">Register</button>
                <a href="login.php" class="btn btn-outline-soft w-100">Kembali ke Login</a>
            </form>
        </div>
    </div>

    <style>
    /* Ikon status video */
    .video-status {
        position: fixed;
        top: 20px;
        right: 20px;
        background: rgba(0,0,0,0.6);
        color: white;
        font-size: 24px;
        padding: 8px 14px;
        border-radius: 8px;
        display: none; /* awalnya ngilang */
        z-index: 10;
        font-family: Arial, sans-serif;
        animation: fadeIn 0.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<!-- Ikon status -->
<div class="video-status" id="videoStatus">⏸</div>

<script>
    // Ambil elemen video & ikon status
    const bgVideo = document.querySelector('.bg-video');
    const videoStatus = document.getElementById('videoStatus');

    let spacePressCount = 0;
    let spaceTimer;
    let hideIconTimer;

    document.addEventListener('keydown', function(event) {
        if (event.code === 'Space') {
            event.preventDefault(); 
            spacePressCount++;

            clearTimeout(spaceTimer);
            spaceTimer = setTimeout(() => {
                if (spacePressCount >= 2) {
                    if (bgVideo.paused) {
                        bgVideo.play();
                        showVideoStatus("▶️"); // ikon play
                    } else {
                        bgVideo.pause();
                        showVideoStatus("⏸"); // ikon pause
                    }
                }
                spacePressCount = 0;
            }, 400);
        }
    });

    function showVideoStatus(icon) {
        videoStatus.textContent = icon;
        videoStatus.style.display = "block";

        // Hapus timer sebelumnya biar gak bentrok
        clearTimeout(hideIconTimer);
        hideIconTimer = setTimeout(() => {
            videoStatus.style.display = "none";
        }, 2000); // hilang setelah 2 detik
    }
</script>

</body>
</html>
