<?php
session_start();
include 'koneksi.php';

// pastikan user sudah login (diset di no_meja.php)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: no_meja.php");
    exit;
}

$id_pengguna = intval($_SESSION['id_pengguna']);

// Ambil data pesanan user -- pakai nama kolom yang sesuai dengan DB lo
$sql = "
    SELECT 
        p.id,
        p.pesanan,
        p.jumlah_harga,
        p.tgl_pemesanan,
        p.tgl_pembayaran,
        p.status,
        u.nama AS nama_pengguna,
        u.no_meja
    FROM pesanan p
    JOIN pengguna u ON p.id_pengguna = u.id
    WHERE p.id_pengguna = $id_pengguna
    ORDER BY p.tgl_pemesanan DESC
";

$result = mysqli_query($conn, $sql);

if ($result === false) {
    die("Query error: " . htmlspecialchars(mysqli_error($conn)));
}

// helper: render item list dari kolom pesanan (JSON) atau fallback ke teks
function render_pesanan($pesanan_raw) {
    $items = json_decode($pesanan_raw, true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($items) && is_array($items)) {
        $out = '<ul style="list-style:none;padding-left:0;margin:0;">';
        foreach ($items as $it) {
            $qty  = isset($it['qty']) ? (int)$it['qty'] : (isset($it['quantity']) ? (int)$it['quantity'] : 1);
            $name = isset($it['nama']) ? $it['nama'] : (isset($it['name']) ? $it['name'] : '-');
            $harga = isset($it['harga']) ? (float)$it['harga'] : (isset($it['price']) ? (float)$it['price'] : 0);
            $out .= '<li>' . htmlspecialchars($qty) . 'x ' . htmlspecialchars($name) 
                  . ' — Rp ' . number_format($harga * $qty, 0, ',', '.') . '</li>';
        }
        $out .= '</ul>';
        return $out;
    } else {
        return '<div style="white-space:pre-wrap;">' . htmlspecialchars($pesanan_raw) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Riwayat Pesanan - Bakey Bakery</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffe6f0 0%, #fff5fa 100%);
            margin: 0;
            padding: 0;
            color: #444;
        }
        header {
            background: linear-gradient(90deg, #f78fb3, #f8a5c2);
            color: #fff;
            padding: 18px;
            text-align: center;
            font-weight: 600;
            font-size: 18px;
            letter-spacing: .5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            animation: fadeIn 0.6s ease-in-out;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 700;
            color: #e84393;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        th {
            background: #ffd6e8;
            color: #5d2b3a;
            text-align: center;
            padding: 12px;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
        }
        td {
            background: #fff0f6;
            padding: 12px;
            text-align: center;
            border-bottom: 3px solid #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        tr:hover td {
            background: #ffe6f0;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            background: linear-gradient(90deg, #f78fb3, #f8a5c2);
            color: #fff;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: linear-gradient(90deg, #f8a5c2, #f78fb3);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(247, 143, 179, 0.4);
        }
        .no-data {
            text-align: center;
            padding: 40px;
            font-size: 16px;
            color: #888;
        }
        .back-btn {
            display: block;
            margin: 30px auto 0;
            width: fit-content;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        ul { margin: 0; padding: 0; list-style: none; }
        ul li { text-align: left; margin-left: 10px; }
    </style>
</head>
<body>
<header>
    Halo, <?= isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Tamu' ?>
    (Meja <?= isset($_SESSION['no_meja']) ? htmlspecialchars($_SESSION['no_meja']) : '-' ?>) 🍰 — Riwayat Pesanan
</header>

<div class="container">
    <h2>Riwayat Pesanan Anda</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pesanan</th>
                    <th>Jumlah Harga</th>
                    <th>Tgl Pemesanan</th>
                    <th>Tgl Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= render_pesanan($row['pesanan']) ?></td>
                        <td>Rp <?= number_format($row['jumlah_harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['tgl_pemesanan']) ?></td>
                        <td><?= !empty($row['tgl_pembayaran']) ? htmlspecialchars($row['tgl_pembayaran']) : '-' ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><a class="btn" href="pemesanan.php?id=<?= urlencode($row['id']) ?>">Lihat</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-data">Belum ada riwayat pesanan.</div>
    <?php endif; ?>

    <!-- Tombol kembali -->
    <a href="menu.php" class="btn back-btn">⬅ Kembali ke Menu</a>
</div>
</body>
</html>
