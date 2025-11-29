<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Query menu + kategori
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
if ($cari != '') {
    $query = mysqli_query($conn, "SELECT m.*, k.kategori as nama_kategori 
                                  FROM menu m 
                                  LEFT JOIN kategori k ON m.id_kategori = k.id 
                                  WHERE m.nama LIKE '%$cari%' 
                                  ORDER BY m.id ASC");
} else {
    $query = mysqli_query($conn, "SELECT m.*, k.kategori as nama_kategori 
                                  FROM menu m 
                                  LEFT JOIN kategori k ON m.id_kategori = k.id 
                                  ORDER BY m.id ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Menu - Bakey Bakery</title>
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
    .table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .table thead {
      background: #333;
      color: #fff;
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
    .search-box {
      border-radius: 25px;
      overflow: hidden;
      display: flex;
      background: white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .search-box input {
      border: none;
      flex: 1;
      padding: 10px 15px;
      outline: none;
      font-size: 14px;
    }
    .search-box button {
      background: #333;
      color: #fff;
      border: none;
      padding: 0 20px;
      transition: background-color 0.3s ease;
    }
    .search-box button:hover {
      background: #555;
    }
    img.thumb {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      border: 2px solid #f8a8b7;
    }
    .container {
      max-width: 1200px;
    }
    .table td {
      vertical-align: middle;
    }
    .btn-action {
      margin: 0 2px;
      transition: all 0.3s ease;
    }
    .btn-action:hover {
      transform: scale(1.1);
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

      .navbar-brand img {
      height: 30px;
      width: auto;
      margin-right: 8px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light px-4">
    <a class="navbar-brand fw-bold text-white" href="index.php">
      <img src="img/logo1.png" alt="Bakey Bakery">bakey bakery
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="index.php">
            <i class="fas fa-list me-1"></i>Menu
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="pesanan_user.php">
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
        <i class="fas fa-utensils me-2"></i>Daftar Menu
      </h2>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
      <a href="tambah_menu.php" class="btn btn-dark btn-custom">
        <i class="fas fa-plus me-2"></i>Tambah Menu
      </a>
      <form method="GET" action="index.php" class="search-box">
        <input type="text" name="cari" placeholder="Cari nama menu..." value="<?= htmlspecialchars($cari) ?>">
        <button type="submit">
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>

    <?php if ($cari != ''): ?>
    <div class="alert alert-info">
      <i class="fas fa-info-circle me-2"></i>
      Hasil pencarian untuk: "<strong><?= htmlspecialchars($cari) ?></strong>"
      <a href="index.php" class="btn btn-sm btn-outline-info ms-2">Reset</a>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th width="5%">No</th>
            <th width="15%">Gambar</th>
            <th width="30%">Nama Menu</th>
            <th width="20%">Harga</th>
            <th width="20%">Kategori</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
          ?>
          <tr>
            <td class="fw-bold"><?= $no++ ?></td>
            <td>
              <?php if ($row['img'] && file_exists('uploads/'.$row['img'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['img']) ?>" class="thumb" alt="<?= htmlspecialchars($row['nama']) ?>">
              <?php else: ?>
                <div class="thumb d-flex align-items-center justify-content-center bg-light text-muted">
                  <i class="fas fa-image fa-2x"></i>
                </div>
              <?php endif; ?>
            </td>
            <td>
              <strong><?= htmlspecialchars($row['nama']) ?></strong>
            </td>
            <td>
              <span class="fw-bold text-success">
                Rp <?= number_format($row['harga'], 0, ',', '.') ?>
              </span>
            </td>
            <td>
              <?php if ($row['nama_kategori']): ?>
                <span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']) ?></span>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="edit_menu.php?id=<?= $row['id'] ?>" 
                 class="btn btn-sm btn-warning btn-action" 
                 title="Edit Menu">
                <i class="fas fa-edit"></i>
              </a>
              <a href="hapus.php?id=<?= $row['id'] ?>" 
                 class="btn btn-sm btn-danger btn-action" 
                 title="Hapus Menu">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
          <?php
            }
          } else {
          ?>
          <tr>
            <td colspan="6" class="text-center py-5">
              <div class="text-muted">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h5>Data tidak ditemukan</h5>
                <p>
                  <?php if ($cari != ''): ?>
                    Tidak ada menu yang sesuai dengan pencarian "<?= htmlspecialchars($cari) ?>"
                  <?php else: ?>
                    Belum ada data menu. <a href="tambah_menu.php">Tambah menu pertama</a>
                  <?php endif; ?>
                </p>
              </div>
            </td>
          </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>