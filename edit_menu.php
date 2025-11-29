<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil id dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php?error=ID menu tidak ditemukan");
    exit;
}

$id = intval($_GET['id']);

// Ambil data menu
$query = mysqli_query($conn, "SELECT * FROM menu WHERE id = $id");
if (mysqli_num_rows($query) == 0) {
    header("Location: index.php?error=Menu tidak ditemukan");
    exit;
}

$menu = mysqli_fetch_assoc($query);

// Ambil semua kategori
$kategori_q = mysqli_query($conn, "SELECT * FROM kategori ORDER BY kategori ASC");

// Update data menu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga  = intval($_POST['harga']);
    $id_kat = intval($_POST['id_kategori']);

    // Cek upload gambar baru
    $img = $menu['img'];
    if (!empty($_FILES['img']['name'])) {
        $filename = time() . '_' . basename($_FILES['img']['name']);
        $target   = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['img']['tmp_name'], $target)) {
            // Hapus gambar lama kalau ada
            if ($menu['img'] && file_exists("uploads/" . $menu['img'])) {
                unlink("uploads/" . $menu['img']);
            }
            $img = $filename;
        }
    }

    $update = mysqli_query($conn, "UPDATE menu 
                                   SET nama='$nama', harga=$harga, id_kategori=$id_kat, img='$img' 
                                   WHERE id=$id");

    if ($update) {
        header("Location: index.php?success=Menu berhasil diperbarui");
        exit;
    } else {
        $error = "Gagal memperbarui menu: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Menu - Bakey Bakery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #fff3e2;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
      background-color: #f8a8b7;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      font-size: 1.5rem;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
    }
    .page-header {
      background: linear-gradient(135deg, #f8a8b7, #ffb3c1);
      color: white;
      padding: 20px 0;
      margin-bottom: 30px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .form-control, .form-select {
      border-radius: 10px;
    }
    .btn-custom {
      border-radius: 20px;
      padding: 10px 20px;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .btn-custom:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    img.preview {
      max-width: 150px;
      border-radius: 10px;
      margin-bottom: 15px;
      border: 2px solid #f8a8b7;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light px-4">
    <a class="navbar-brand fw-bold text-white" href="index.php">
      <img src="img/logo1.png" alt="Bakey Bakery" style="height:30px;">bakey bakery
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="index.php">
            <i class="fas fa-list me-1"></i>Menu
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="pesanan.php">
            <i class="fas fa-shopping-cart me-1"></i>Pesanan
          </a>
        </li>
      </ul>
      <a href="logout.php" class="btn btn-light ms-3 btn-custom">
        <i class="fas fa-sign-out-alt me-1"></i>Log Out
      </a>
    </div>
  </nav>

  <div class="container py-4">
    <div class="page-header">
      <h2 class="fw-bold mb-0">
        <i class="fas fa-edit me-2"></i>Edit Menu
      </h2>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Menu</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($menu['nama']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= $menu['harga'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="id_kategori" class="form-select" required>
          <?php while ($kat = mysqli_fetch_assoc($kategori_q)): ?>
            <option value="<?= $kat['id'] ?>" <?= $kat['id'] == $menu['id_kategori'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($kat['kategori']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Gambar</label><br>
        <?php if ($menu['img'] && file_exists("uploads/".$menu['img'])): ?>
          <img src="uploads/<?= htmlspecialchars($menu['img']) ?>" class="preview" alt="Preview">
        <?php endif; ?>
        <input type="file" name="img" class="form-control mt-2">
      </div>
      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary btn-custom">
          <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
        <button type="submit" class="btn btn-success btn-custom">
          <i class="fas fa-save me-1"></i>Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</body>
</html>
