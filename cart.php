<?php
session_start();

// Simpan nama & no_meja ke session (sekali aja di awal)
if (isset($_POST['set_user'])) {
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['no_meja'] = $_POST['no_meja'];
}

// Hapus item dari cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $id) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // rapihin index array
    header("Location: cart.php");
    exit;
}

// Update jumlah item
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['qty'] = max(1, (int)$qty); // minimal 1
            }
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff5f5, #fce4ec, #f5f1eb);
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: linear-gradient(135deg, #ffb6c1, #ffc0cb);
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
            color: #e38696ff;
        }
        .navbar .logo img {
            width: 200px;
            height: 70px;
            border-radius: 50%;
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
            transition: 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(210,105,30,0.15);
        }
        h2 {
            text-align: center;
            color: #8b4513;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #deb887;
        }
        th {
            background: #ffb6c1;
            color: #5d4037;
        }
        td img {
            width: 80px;
            border-radius: 10px;
        }
        .qty-input {
            width: 50px;
            text-align: center;
            padding: 5px;
            border: 1px solid #deb887;
            border-radius: 5px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-update {
            background: #cd853f;
            color: #fff;
        }
        .btn-remove {
            background: #e91e63;
            color: #fff;
        }
        .btn-checkout {
            background: #8b4513;
            color: #fff;
            margin-top: 20px;
            display: block;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
        }
        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            color: #8b4513;
        }
        .empty {
            text-align: center;
            font-size: 18px;
            color: #8b4513;
            padding: 40px;
        }
        .user-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid #ffb6c1;
        }
        .form-input {
            width: 200px;
            padding: 8px;
            margin: 5px;
            border: 1px solid #deb887;
            border-radius: 5px;
        }
        .btn-set-user {
            background: #ffb6c1;
            color: #5d4037;
            font-weight: bold;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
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
            <a href="menu.php"><i class="fas fa-utensils"></i> Menu</a>
            <a href="awal.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>


        <?php if (!empty($_SESSION['cart'])): ?>
            <!-- Form update jumlah -->
            <form method="post">
                <table>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item): 
                        $subtotal = $item['harga'] * $item['qty'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><img src="uploads/<?= htmlspecialchars($item['img']) ?>"></td>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td>Rp.<?= number_format($item['harga'],0,',','.') ?></td>
                        <td>
                            <input type="number" class="qty-input" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="1">
                        </td>
                        <td>Rp.<?= number_format($subtotal,0,',','.') ?></td>
                        <td>
                            <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-remove">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <button type="submit" name="update_qty" class="btn btn-update">Update Jumlah</button>
            </form>

            <div class="total">
                Total: Rp.<?= number_format($total,0,',','.') ?>
            </div>

            <!-- Button checkout, hanya tampil jika user data sudah diset -->
            <?php if (isset($_SESSION['nama']) && isset($_SESSION['no_meja'])): ?>
                <form method="post" action="checkout.php">
                    <input type="hidden" name="total" value="<?= $total ?>">
                    <button type="submit" class="btn btn-checkout">
                        <i class="fas fa-credit-card"></i> Checkout
                    </button>
                </form>
            <?php else: ?>
                <p style="text-align: center; color: #e91e63; margin-top: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> Harap isi nama dan nomor meja untuk melanjutkan checkout
                </p>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty">
                <i class="fas fa-shopping-basket" style="font-size:40px;color:#deb887;"></i>
                <p>Keranjang Anda kosong.</p>
                <a href="menu.php" style="color:#cd853f;font-weight:bold;text-decoration:none;">&larr; Belanja sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>