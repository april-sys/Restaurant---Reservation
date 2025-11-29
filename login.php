<?php
session_start();
$error = "";

// Koneksi ke MySQL
$conn = mysqli_connect("localhost", "root", "", "db_kasir");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jika form login disubmit
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Debug: cek input
    // echo "Username: $username, Password: $password";

    $query = "SELECT * FROM admin WHERE username='$username' AND password=MD5('$password')";
    $result = mysqli_query($conn, $query);

    // Debug: cek error query
    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

        /* Card login */
        .login-card {
            background: rgba(255, 192, 203, 0.3); /* pink soft transparan */
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(2px);
            padding: 2rem;
            max-width: 400px;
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
            background-color: #f78fb3;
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

        .small-text {
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
            color: #fff;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        .small-text a {
            color: #ffeaa7;
            font-weight: 600;
            text-decoration: none;
        }
        .small-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Video Background -->
    <video autoplay muted loop class="bg-video">
        <source src="video_bread.mp4" type="video/mp4">
    </video>

    <!-- Form Login -->
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="login-card">
            <h3 class="text-center mb-4">Selamat Datang</h3>
            <?php if ($error != "") { ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php } ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-soft w-100 mb-2">Login</button>
                <a href="awal.php" class="btn btn-outline-soft w-100">Kembali</a>
            </form>

            <!-- Teks kecil untuk register -->
            <p class="small-text">
                Belum punya akun? <a href="register.php">Register</a>
            </p>
        </div>
    </div>

</body>
</html>
