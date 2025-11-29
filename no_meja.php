<?php
session_start(); // TAMBAH INI - PENTING!
include 'koneksi.php';

// Ambil nomor meja terakhir dari database
$check_query = "SELECT MAX(no_meja) as last_meja FROM pengguna";
$check_result = mysqli_query($conn, $check_query);
$row = mysqli_fetch_assoc($check_result);

// Kalau belum ada data, mulai dari 1
$next_meja = ($row && $row['last_meja'] !== null) ? $row['last_meja'] + 1 : 1;

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama']);
        $no_meja = (int)$_POST['no_meja'];

        if (empty($nama)) {
            throw new Exception('Nama tidak boleh kosong!');
        }

        if ($no_meja <= 0) {
            throw new Exception('Nomor meja tidak valid!');
        }

        $nama = mysqli_real_escape_string($conn, $nama);

        // Insert data ke database
        $insert_query = "INSERT INTO pengguna (nama, no_meja) VALUES ('$nama', $no_meja)";
        $result = mysqli_query($conn, $insert_query);

      if ($result) {
    // ambil id terakhir yang baru diinsert
    $id_pengguna = mysqli_insert_id($conn);

    // SIMPAN KE SESSION
    $_SESSION['id_pengguna'] = $id_pengguna;
    $_SESSION['nama'] = $nama;
    $_SESSION['no_meja'] = $no_meja;
    
    // Redirect ke menu
    header("Location: menu.php");
    exit();
}

         else {
            throw new Exception('Gagal menyimpan data: ' . mysqli_error($conn));
        }
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakey Bakery - Masuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        /* Background Video */
        .bg-video {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        /* Card */
        .container {
            background: rgba(255, 192, 203, 0.3); /* pink soft transparan */
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(2px);
            padding: 2rem;
            max-width: 400px;
            margin: auto;
            animation: float 4s ease-in-out infinite;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header img {
            max-width: 270px;
        }

        .form-container {
            padding: 30px;
        }

        .form-group { margin-bottom: 20px; }
        label { font-weight: 600; font-size: 14px; color: #333; }

        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #ddd;
            border-radius: 25px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #f78fb3;
            box-shadow: 0 0 8px rgba(247,143,179,0.4);
        }

        .no-meja-display {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 25px;
            border: 2px solid #ddd;
            text-align: center;
            font-weight: 600;
            font-size: 16px;
            color: #444;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 25px;
            background: #f8a5c2;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn:hover {
            background: #f78fb3;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            font-size: 14px;
        }

        .wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }
    </style>
</head>
<body>

    <!-- Background Video -->
    <video autoplay muted loop class="bg-video">
        <source src="video_bread.mp4" type="video/mp4">
    </video>

    <div class="wrapper">
        <div class="container">
            <div class="header">
                <img src="img/logo1.png" alt="logo">
            </div>
        
            <div class="form-container">
                <?php if (isset($error_message)): ?>
                    <div class="alert"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama anda" required>
                    </div>

                    <div class="form-group">
                        <label for="no_meja">No Meja</label>
                        <div class="no-meja-display"><?= $next_meja ?></div>
                        <input type="hidden" id="no_meja" name="no_meja" value="<?= $next_meja ?>">
                    </div>

                    <button type="submit" class="submit-btn">Masuk</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>