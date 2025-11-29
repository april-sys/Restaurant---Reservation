<?php
session_start();
include 'koneksi.php';

// Ambil parameter pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query dengan filter pencarian
$query = "SELECT * FROM menu";
if (!empty($search)) {
    $query .= " WHERE nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}
$query .= " ORDER BY nama";

$result = mysqli_query($conn, $query);

// Proses tambah ke cart
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $img = $_POST['img'];

    $item = [
        'id' => $id,
        'nama' => $nama,
        'harga' => $harga,
        'img' => $img,
        'qty' => 1
    ];

    // kalau belum ada cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // cek kalau barang sudah ada di cart
    $found = false;
    foreach ($_SESSION['cart'] as &$cart_item) {
        if ($cart_item['id'] == $id) {
            $cart_item['qty']++;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = $item;
    }

    header("Location: menu.php"); // refresh halaman
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Menu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f5f1eb 0%, #fce4ec 50%, #fff5f5 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #ffb6c1 0%, #ffb6c1 30%, #ffb6c1 70%, #ffc0cb 100%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color:  #e38696ff;
        }
        .navbar .logo img {
            width: 200px;
            height: 70px;
            border-radius: 50%;
            border: 2px;
        }
        .navbar .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar a {
            text-decoration: none;
            color: #5d4037;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        .cart-icon {
            position: relative;
        }
        .cart-icon span {
            position: absolute;
            top: -8px;
            right: -10px;
            background: #e91e63;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50%;
            font-weight: bold;
        }
        .container {
            padding: 20px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Search Section */
        .search-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(210, 105, 30, 0.1);
            margin-bottom: 30px;
            border: 2px solid #deb887;
        }
        .search-section h2 {
            text-align: center;
            color: #8b4513;
            font-size: 28px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(139, 69, 19, 0.2);
        }
        .search-form {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }
        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 2px solid #deb887;
            border-radius: 25px;
            font-size: 16px;
            background: #fefefe;
        }
        .search-box input:focus {
            outline: none;
            border-color: #cd853f;
            box-shadow: 0 0 10px rgba(205, 133, 63, 0.3);
        }
        .search-box .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b4513;
        }
        .search-btn {
            background: linear-gradient(135deg, #cd853f 0%, #ffb6c1 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(205, 133, 63, 0.3);
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(205, 133, 63, 0.4);
        }
        
        /* Menu Title */
        .menu-title {
            text-align: center;
            color: #8b4513;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.2);
            position: relative;
        }
        .menu-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #cd853f, #ffb6c1);
            border-radius: 2px;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(210, 105, 30, 0.15);
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            overflow: hidden;
            position: relative;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #cd853f, #ffb6c1);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(210, 105, 30, 0.2);
            border-color: #deb887;
        }
        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .card:hover img {
            transform: scale(1.05);
        }
        .card h3 {
            margin: 10px 0 5px;
            font-size: 20px;
            color: #8b4513;
            font-weight: bold;
        }
        .card p {
            margin: 0 0 15px;
            font-size: 18px;
            font-weight: bold;
            color: #cd853f;
        }
        .card button {
            background: linear-gradient(135deg, #8b4513 0%, #ffb6c1 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(139, 69, 19, 0.3);
            width: 85%;
        }
        .card button:hover {
            background: linear-gradient(135deg, #a0522d 0%, #ff69b4 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.4);
        }
        
        .no-results {
            text-align: center;
            color: #8b4513;
            font-size: 18px;
            margin: 40px 0;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(210, 105, 30, 0.1);
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
            }
            .navbar .logo {
                font-size: 20px;
            }
            .container {
                padding: 15px 20px;
            }
            .search-form {
                flex-direction: column;
            }
            .search-box {
                min-width: 100%;
            }
            .grid {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <img src="img/logo1.png" alt="Bakery Logo">
        bakey bakery
    </div>
    <div class="nav-links">
        <a href="riwayat.php">
            <i class="fas fa-clipboard-list"></i> Pesanan Saya
        </a>
        <a href="cart.php" class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <span><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
        </a>
        <a href="awal.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<div class="container">
    <!-- Search Section -->
    <div class="search-section">
        <h2><i class="fas fa-search"></i> Cari Menu Favorit Anda</h2>
        <form method="GET" action="" class="search-form">
            <div class="search-box">
                <input type="text" 
                       name="search" 
                       placeholder="Cari nama menu..." 
                       value="<?= htmlspecialchars($search) ?>">
                <i class="fas fa-search search-icon"></i>
            </div>
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i> Cari Menu
            </button>
        </form>
        <?php if (!empty($search)): ?>
            <div style="text-align: center; margin-top: 15px; color: #8b4513;">
                <small>Hasil pencarian untuk: "<strong><?= htmlspecialchars($search) ?></strong>"</small>
                <a href="menu.php" style="margin-left: 15px; color: #cd853f; text-decoration: none;">
                    <i class="fas fa-times"></i> Hapus filter
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Menu Title -->
    <h2 class="menu-title">
        <i class="fas fa-utensils"></i> Daftar Menu
    </h2>

    <!-- Menu Grid -->
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <img src="uploads/<?= htmlspecialchars($row['img']) ?>" 
                     alt="<?= htmlspecialchars($row['nama']) ?>">

                <h3><?= htmlspecialchars($row['nama']) ?></h3>
                <p>Rp.<?= number_format($row['harga'], 0, ',', '.') ?></p>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="nama" value="<?= htmlspecialchars($row['nama']) ?>">
                    <input type="hidden" name="harga" value="<?= $row['harga'] ?>">
                    <input type="hidden" name="img" value="<?= htmlspecialchars($row['img']) ?>">
                    <button type="submit" name="add_to_cart">
                        <i class="fas fa-cart-plus"></i> Add to cart
                    </button>
                </form>
            </div>
            <?php } ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            <i class="fas fa-search" style="font-size: 48px; color: #deb887; margin-bottom: 15px;"></i>
            <p>Menu yang Anda cari tidak ditemukan.</p>
            <a href="menu.php" style="color: #cd853f; text-decoration: none; font-weight: bold;">
                <i class="fas fa-arrow-left"></i> Lihat semua menu
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
