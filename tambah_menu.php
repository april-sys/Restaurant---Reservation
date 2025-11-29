<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data kategori untuk dropdown
$query_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY kategori ASC");

// Proses tambah menu
$success = '';
$error = '';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int)$_POST['harga'];
    $id_kategori = (int)$_POST['id_kategori'];
    
    $gambar_name = '';
    
    // Upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_info = pathinfo($_FILES['gambar']['name']);
        $extension = strtolower($file_info['extension']);
        
        if (in_array($extension, $allowed_types)) {
            if ($_FILES['gambar']['size'] <= 2 * 1024 * 1024) { // Max 2MB
                $new_filename = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
                $upload_path = 'uploads/' . $new_filename;
                
                // Buat folder uploads jika belum ada
                if (!file_exists('uploads/')) {
                    mkdir('uploads/', 0777, true);
                }
                
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                    $gambar_name = $new_filename;
                } else {
                    $error = "Gagal mengupload gambar.";
                }
            } else {
                $error = "Ukuran gambar terlalu besar. Maksimal 2MB.";
            }
        } else {
            $error = "Format gambar tidak diizinkan. Gunakan JPG, JPEG, PNG, atau GIF.";
        }
    } else {
        $error = "Silakan pilih gambar untuk menu.";
    }
    
    // Insert data jika tidak ada error
    if (empty($error)) {
        $insert_query = "INSERT INTO menu (nama, harga, id_kategori, img) VALUES ('$nama', $harga, $id_kategori, '$gambar_name')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Menu berhasil ditambahkan!";
            // Reset form
            $_POST = array();
        } else {
            $error = "Gagal menambahkan menu: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Bakey Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8d7da 0%, #fff3cd 50%, #d1ecf1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Navbar soft pink */
        .navbar {
            background: linear-gradient(135deg, #f8a5c2 0%, #fcd1d1 100%);
            box-shadow: 0 4px 20px rgba(248, 165, 194, 0.4);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand img {
            height: 40px;
            width: auto;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
            font-size: 1.1rem;
            margin: 0 15px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #ffeb3b !important;
            transform: translateY(-2px);
        }
        
        .btn-logout {
            background: white;
            color: #e91e63;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #ffeb3b;
            color: #e91e63;
            transform: scale(1.05);
        }
        
        .form-container {
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 0;
            overflow: hidden;
            max-width: 600px;
            margin: 50px auto;
        }
        
        .form-header {
            background: linear-gradient(135deg, #495057 0%, #6c757d 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .form-header h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 1;
        }
        
        .form-body {
            padding: 40px;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
            font-size: 1rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
            background: white;
        }
        
        .file-upload-wrapper {
            position: relative;
            display: block;
            cursor: pointer;
            border: 3px dashed #dee2e6;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        .file-upload-wrapper:hover {
            border-color: #e91e63;
            background: white;
        }
        
        .file-upload-wrapper input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .upload-icon {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .btn-tambah {
            background: linear-gradient(135deg, #495057 0%, #6c757d 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-tambah:hover {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(73, 80, 87, 0.3);
            color: white;
        }
        
        .preview-img {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 15px;
            border: 3px solid #e91e63;
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo1.png" alt="Bakey Bakery"> Bakey Bakery
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pesanan.php">Pesanan</a>
                    </li>
                </ul>
                <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
            </div>
        </div>
    </nav>

    <!-- Form Tambah Menu -->
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-plus-circle me-3"></i>Tambah Menu</h2>
            </div>
            <div class="form-body">
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="tambahMenuForm">
                    <!-- Nama Makanan -->
                    <div class="mb-4">
                        <label for="nama" class="form-label">
                            <i class="fas fa-utensils me-2"></i>Nama Makanan <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               placeholder="Masukkan nama makanan" 
                               value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>" required>
                    </div>

                    <!-- Harga -->
                    <div class="mb-4">
                        <label for="harga" class="form-label">
                            <i class="fas fa-tag me-2"></i>Harga <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 15px 0 0 15px; background: #e9ecef; border: 2px solid #e9ecef; font-weight: 600;">Rp</span>
                            <input type="number" class="form-control" id="harga" name="harga" 
                                   placeholder="Masukkan Harga" min="0" 
                                   value="<?= isset($_POST['harga']) ? $_POST['harga'] : '' ?>" required>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label for="id_kategori" class="form-label">
                            <i class="fas fa-list me-2"></i>Kategori <span class="required">*</span>
                        </label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">Pilih kategori</option>
                            <?php 
                            mysqli_data_seek($query_kategori, 0); // Reset pointer
                            while ($kategori = mysqli_fetch_assoc($query_kategori)): 
                            ?>
                            <option value="<?= $kategori['id'] ?>" 
                                    <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $kategori['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kategori['kategori']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Gambar -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-image me-2"></i>Gambar <span class="required">*</span>
                        </label>
                        <div class="file-upload-wrapper" onclick="document.getElementById('gambar').click()">
                            <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)" required>
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">
                                <strong>Klik untuk pilih gambar</strong><br>
                                <small>Format: JPG, JPEG, PNG, GIF | Max: 2MB</small>
                            </div>
                        </div>
                        <div id="imagePreview" class="image-preview" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="preview-img">
                        </div>
                    </div>

                    <!-- Tombol Tambah -->
                    <button type="submit" name="tambah" class="btn btn-tambah">
                        <i class="fas fa-plus me-2"></i>Tambah Menu
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-muted text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Menu
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview gambar
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Format input harga
        document.getElementById('harga').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            this.value = value;
        });

        // Auto dismiss alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Form validation
        document.getElementById('tambahMenuForm').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const harga = document.getElementById('harga').value;
            const kategori = document.getElementById('id_kategori').value;
            const gambar = document.getElementById('gambar').files[0];
            
            if (!nama || !harga || !kategori || !gambar) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return false;
            }
            
            if (harga <= 0) {
                e.preventDefault();
                alert('Harga harus lebih besar dari 0!');
                return false;
            }
            
            // Validasi file
            if (gambar) {
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!validTypes.includes(gambar.type)) {
                    e.preventDefault();
                    alert('Format gambar tidak valid! Gunakan JPG, JPEG, PNG, atau GIF.');
                    return false;
                }
                
                if (gambar.size > 2 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Ukuran gambar terlalu besar! Maksimal 2MB.');
                    return false;
                }
            }
        });
    </script>
</body>
</html>
