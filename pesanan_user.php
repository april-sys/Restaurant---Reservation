<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "db_kasir");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$query = "SELECT p.id, p.pesanan, p.jumlah_harga, p.tgl_pemesanan, p.status, 
                 u.nama AS nama_user
          FROM pesanan p
          JOIN pengguna u ON p.id_pengguna = u.id
          ORDER BY p.tgl_pemesanan DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Pesanan User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fdfdfd;
    }
    /* Navbar dibuat lebih rapi */
    .navbar {
      background: linear-gradient(90deg, #ffe6eb, #ffd6e0);
      padding: 0.8rem 1rem;
      border-bottom: 2px solid #ffc2d1;
    }
    .navbar-brand {
      font-weight: bold;
      color: #d63384 !important;
    }
    .navbar-nav .nav-link {
      color: #5a2a40 !important;
      font-weight: 500;
      margin: 0 5px;
      transition: 0.3s;
      border-radius: 8px;
      padding: 6px 12px;
    }
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #ffb3c6;
      color: #fff !important;
    }
    .btn-outline-danger {
      border-radius: 8px;
      font-weight: 500;
    }

    .table-container {
      margin: 2rem auto;
      max-width: 95%;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      padding: 1rem;
    }
    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #d63384;
    }
    .table thead {
      background-color: #ffd6e0;
      color: #5a2a40;
    }
    .badge {
      padding: 8px 12px;
      border-radius: 12px;
      font-size: 0.85rem;
    }
    ul.item-list {
      padding-left: 15px;
      margin: 0;
      text-align: left;
    }
    ul.item-list li {
      list-style: disc;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php"></a>
      <img src="img/logo1.png" alt="Logo" width="150" height="50"> Bakey Bakery</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="menu.php">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active fw-bold" href="#">Riwayat Pesanan</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-sm btn-outline-danger ms-3" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container table-container">
    <div class="card">
      <h2>Riwayat Pesanan User</h2>
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead>
            <tr>
              <th>ID Pesanan</th>
              <th>Nama User</th>
              <th>Item</th>
              <th>Jumlah Harga</th>
              <th>Tanggal Pembelian</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id']; ?></td>
                  <td><?= htmlspecialchars($row['nama_user']); ?></td>
                  <td>
                    <?php
                      $items = json_decode($row['pesanan'], true);
                      if (!empty($items)) {
                          echo "<ul class='item-list'>";
                          foreach ($items as $item) {
                              echo "<li>".htmlspecialchars($item['nama'])." (x".$item['qty'].") - Rp".number_format($item['harga'], 0, ',', '.')."</li>";
                          }
                          echo "</ul>";
                      } else {
                          echo "-";
                      }
                    ?>
                  </td>
                  <td>Rp<?= number_format($row['jumlah_harga'], 0, ',', '.'); ?></td>
                  <td><?= $row['tgl_pemesanan']; ?></td>
                  <td>
                    <?php if (stripos($row['status'], 'dibayar') !== false): ?>
                      <span class="badge bg-success">Sudah Dibayar</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Belum Dibayar</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6">Belum ada pesanan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
