<?php
session_start();
include 'koneksi.php';

// fallback koneksi
if (!isset($conn) && isset($koneksi)) $conn = $koneksi;
if (!isset($conn) || !$conn) {
    die("Koneksi database tidak ditemukan.");
}

// pastikan pengguna sudah ada di session
if (!isset($_SESSION['id_pengguna'])) {
    die("Data pengguna tidak ditemukan. Silakan input nama & nomor meja dulu.");
}

$id_pengguna = intval($_SESSION['id_pengguna']);
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart)) {
    die("Keranjang belanja masih kosong.");
}

// hitung total
$total = 0;
foreach ($cart as $item) {
    $subtotal = $item['harga'] * $item['qty'];
    $total += $subtotal;
}

// jika tombol checkout ditekan
if (isset($_POST['checkout'])) {
    $metode = mysqli_real_escape_string($conn, $_POST['metode']);

    // siapkan JSON pesanan
    $items = [];
    foreach ($cart as $item) {
        $items[] = [
            'nama'     => $item['nama'],
            'qty'      => $item['qty'],
            'harga'    => $item['harga']
        ];
    }
    $pesanan_json = json_encode($items, JSON_UNESCAPED_UNICODE);

    // simpan ke tabel pesanan dengan status 'Pending'
    $sql = "INSERT INTO pesanan (id_pengguna, pesanan, jumlah_harga, status, tgl_pemesanan, tgl_pembayaran) 
            VALUES ($id_pengguna, '" . mysqli_real_escape_string($conn, $pesanan_json) . "', $total, 'Pending', NOW(), NULL)";

    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);
        unset($_SESSION['cart']); // kosongkan cart
        
        // Redirect ke halaman pembayaran berdasarkan metode
        header("Location: payment.php?order_id=" . $order_id . "&metode=" . urlencode($metode));
        exit;
    } else {
        die("Gagal simpan pesanan: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Bakey Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #fffaf5; font-family: 'Poppins', sans-serif; }
        .navbar { background-color: #8b4513; }
        .navbar-brand { font-weight: bold; font-size: 22px; color: #fff !important; }
        .navbar-brand img { width: 50px; height: 50px; margin-right: 10px; border-radius: 50%; object-fit: cover; }
        .checkout-box { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .order-item img { border-radius: 8px; }
        .total { font-size: 20px; font-weight: bold; color: #8b4513; text-align: right; }
        .btn-checkout { background-color: #8b4513; color: #fff; font-weight: bold; width: 100%; border-radius: 10px; padding: 15px; font-size: 18px; }
        .btn-checkout:hover { background-color: #a0522d; color: #fff; }
        .payment-option img { width: 35px; height: 35px; object-fit: contain; margin-right: 8px; }
        .payment-option { 
            display: flex; 
            align-items: center; 
            padding: 15px 20px; 
            border: 2px solid #ddd; 
            border-radius: 12px; 
            margin-bottom: 15px; 
            cursor: pointer; 
            transition: all 0.3s ease;
            background: #fff;
        }
        .payment-option:hover {
            border-color: #8b4513;
            background: #f8f4e6;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.1);
        }
        .payment-option input[type="radio"] { 
            margin-right: 15px; 
            transform: scale(1.2);
            accent-color: #8b4513;
        }
        .payment-option input[type="radio"]:checked + .payment-content {
            color: #8b4513;
            font-weight: 600;
        }
        .payment-option.selected {
            border-color: #8b4513;
            background: #f8f4e6;
        }
        .payment-content {
            display: flex;
            align-items: center;
            flex: 1;
            font-size: 16px;
            font-weight: 500;
        }
        .back-btn {
            color: #8b4513;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .back-btn:hover {
            color: #a0522d;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="img/logo1.png" alt="Logo"> Bakey Bakery
    </a>
  </div>
</nav>

<div class="container">
    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Menu
    </a>
    
    <div class="checkout-box">
        <h2 class="text-center mb-4"><i class="fas fa-shopping-cart me-2"></i>Checkout</h2>

        <h5><i class="fas fa-list me-2"></i>Pesanan:</h5>
        <?php foreach ($cart as $item): ?>
            <div class="order-item d-flex align-items-center mb-3 p-3 border rounded-3">
                <img src="uploads/<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="me-3" style="width:70px; height:70px; object-fit:cover;">
                <div class="flex-grow-1">
                    <div class="fw-bold fs-5"><?= htmlspecialchars($item['nama']) ?></div>
                    <small class="text-muted">Qty: <?= $item['qty'] ?> | @Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
                </div>
                <div class="text-end">
                    <div class="fw-bold text-success fs-5">Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></div>
                </div>
            </div>
        <?php endforeach; ?>

        <hr>
        <p class="total mb-4">Total Pembayaran: Rp <?= number_format($total, 0, ',', '.') ?></p>

        <form method="post">
            <h5 class="mt-4 mb-3"><i class="fas fa-credit-card me-2"></i>Pilih Metode Pembayaran:</h5>

            <label class="payment-option">
                <input type="radio" name="metode" value="Cash" required>
                <div class="payment-content">
                    <img src="img/cash.png" alt="Cash"> 
                    <span>Cash - Bayar di Kasir</span>
                </div>
            </label>

            <label class="payment-option">
                <input type="radio" name="metode" value="Dana" required>
                <div class="payment-content">
                    <img src="img/Dana-Logo.png" alt="Dana"> 
                    <span>DANA - E-Wallet</span>
                </div>
            </label>

            <label class="payment-option">
                <input type="radio" name="metode" value="OVO" required>
                <div class="payment-content">
                    <img src="img/ovo.jpg" alt="OVO"> 
                    <span>OVO - E-Wallet</span>
                </div>
            </label>

            <label class="payment-option">
                <input type="radio" name="metode" value="BCA" required>
                <div class="payment-content">
                    <img src="img/bca.jpg" alt="BCA"> 
                    <span>BCA - Kartu Debit</span>
                </div>
            </label>

            <button type="submit" name="checkout" class="btn btn-checkout mt-4">
                <i class="fas fa-arrow-right me-2"></i>Lanjutkan Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add interactivity to payment options
    const paymentOptions = document.querySelectorAll('.payment-option');
    const radioButtons = document.querySelectorAll('input[name="metode"]');
    
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            
            // Add selected class to clicked option
            this.classList.add('selected');
            
            // Check the radio button
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
        });
    });
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            this.closest('.payment-option').classList.add('selected');
        });
    });
});
</script>

</body>
</html>