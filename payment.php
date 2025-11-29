<?php
session_start();
include 'koneksi.php';

// fallback koneksi
if (!isset($conn) && isset($koneksi)) $conn = $koneksi;
if (!isset($conn) || !$conn) {
    die("Koneksi database tidak ditemukan.");
}

// Cek apakah ada order_id dan metode pembayaran
if (!isset($_GET['order_id']) || !isset($_GET['metode'])) {
    die("Data pembayaran tidak lengkap.");
}

$order_id = intval($_GET['order_id']);
$metode = mysqli_real_escape_string($conn, $_GET['metode']);

// Ambil data pesanan
$sql = "SELECT * FROM pesanan WHERE id = $order_id";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Pesanan tidak ditemukan.");
}
$pesanan = mysqli_fetch_assoc($result);
$total = $pesanan['jumlah_harga'];

// Generate nomor virtual account atau QR code
$va_number = generateVANumber($order_id, $metode);
$qr_code = generateQRCode($order_id, $total);

function generateVANumber($order_id, $metode) {
    $prefix = array(
        'BCA' => '014',
        'BRI' => '002', 
        'BNI' => '009',
        'Mandiri' => '008'
    );
    
    $bank_code = isset($prefix[$metode]) ? $prefix[$metode] : '999';
    return $bank_code . str_pad($order_id, 10, '0', STR_PAD_LEFT);
}

function generateQRCode($order_id, $amount) {
    // Simulasi QR code string
    return "QRIS_" . $order_id . "_" . $amount . "_" . time();
}

// Handle konfirmasi pembayaran
if (isset($_POST['confirm_payment'])) {
    $nominal = floatval($_POST['nominal']);
    
    if ($nominal >= $total) {
        // Update status pesanan
        $sql_update = "UPDATE pesanan SET status = 'Dibayar', tgl_pembayaran = NOW() WHERE id = $order_id";
        if (mysqli_query($conn, $sql_update)) {
            header("Location: pemesanan.php?id=" . $order_id . "&payment_success=1");
            exit;
        }
    } else {
        $error = "Nominal pembayaran kurang dari total pesanan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Bakey Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: <?= ($metode == 'BCA' || $metode == 'BRI' || $metode == 'BNI' || $metode == 'Mandiri') ? 'linear-gradient(135deg, #ff69b4, #ff1493)' : '#fffaf5' ?>; 
            font-family: 'Poppins', sans-serif; 
            min-height: 100vh;
        }
        
        .navbar { background-color: #8b4513; }
        .navbar-brand { font-weight: bold; font-size: 22px; color: #fff !important; }
        
        /* Style untuk e-wallet */
        .ewallet-container {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 30px auto;
            max-width: 500px;
        }
        
        /* Style untuk debit card */
        .debit-container {
            max-width: 400px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .debit-card {
            background: linear-gradient(135deg, #b83d8e, #e91e63);
            border-radius: 20px;
            padding: 30px;
            color: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .debit-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .card-info h4 {
            font-size: 18px;
            font-weight: 300;
            margin-bottom: 20px;
        }
        
        .card-number {
            font-size: 24px;
            letter-spacing: 4px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
        }
        
        .card-details {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        
        .form-container {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            backdrop-filter: blur(10px);
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .payment-header img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        
        .qr-code {
            text-align: center;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .amount-display {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #1565c0;
            margin: 20px 0;
        }
        
        .btn-confirm {
            background: linear-gradient(45deg, #4caf50, #45a049);
            border: none;
            color: white;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            font-size: 18px;
            font-weight: bold;
        }
        
        .btn-confirm:hover {
            background: linear-gradient(45deg, #45a049, #4caf50);
            color: white;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            font-size: 16px;
        }
        
        .form-control:focus {
            border-color: #4caf50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        
        .back-btn {
            color: #666;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            color: #333;
        }
        
        .timer {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .countdown {
            font-size: 24px;
            font-weight: bold;
            color: #856404;
        }
    </style>
</head>
<body>

<?php if ($metode == 'Dana' || $metode == 'OVO'): ?>
    <!-- E-Wallet Payment -->
    <div class="container">
        <a href="checkout.php" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        
        <div class="ewallet-container">
            <div class="payment-header">
                <img src="img/<?= strtolower($metode) == 'dana' ? 'Dana-Logo.png' : 'ovo.jpg' ?>" alt="<?= $metode ?>">
                <h3>Pembayaran <?= $metode ?></h3>
                <p class="text-muted">Scan QR code atau masukkan nominal untuk melanjutkan</p>
            </div>
            
            <div class="timer">
                <p class="mb-2">Selesaikan pembayaran dalam:</p>
                <div class="countdown" id="countdown">15:00</div>
            </div>
            
            <div class="qr-code">
                <div style="width: 200px; height: 200px; background: #000; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                    <i class="fas fa-qrcode" style="font-size: 150px; color: white;"></i>
                </div>
                <p class="mt-3"><small>QR Code: <?= substr($qr_code, 0, 20) ?>...</small></p>
            </div>
            
            <div class="amount-display">
                Total: Rp <?= number_format($total, 0, ',', '.') ?>
            </div>
            
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Masukkan Nominal Pembayaran:</label>
                    <input type="number" name="nominal" class="form-control" placeholder="Rp 0" min="<?= $total ?>" required>
                    <div class="form-text">Minimal: Rp <?= number_format($total, 0, ',', '.') ?></div>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <button type="submit" name="confirm_payment" class="btn btn-confirm">
                    <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran
                </button>
            </form>
        </div>
    </div>

<?php elseif ($metode == 'BCA' || $metode == 'BRI' || $metode == 'BNI' || $metode == 'Mandiri'): ?>
    <!-- Debit Card Payment -->
    <div class="container">
        <a href="checkout.php" class="back-btn" style="color: white;">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        
        <div class="debit-container">
            <div class="text-center mb-4">
                <h4 style="color: white;"><i class="fas fa-credit-card me-2"></i>Informasi Kartu Debit</h4>
            </div>
            
            <div class="debit-card">
                <div class="card-info">
                    <h4><?= strtoupper($metode) ?> BANK</h4>
                    <div class="card-number" id="displayCardNumber">**** **** **** ****</div>
                    <div class="card-details">
                        <div>
                            <small>VALID THRU</small><br>
                            <strong id="displayExpiry">**/**</strong>
                        </div>
                        <div style="text-align: right;">
                            <small>CARDHOLDER</small><br>
                            <strong id="displayName">NAMA PEMEGANG</strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-container">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nomor Kartu</label>
                        <input type="text" id="cardNumber" name="cardNumber" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Pemegang Kartu</label>
                        <input type="text" id="cardName" name="cardName" class="form-control" placeholder="NAMA SESUAI KARTU" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Kadaluarsa</label>
                            <input type="text" id="cardExpiry" name="cardExpiry" class="form-control" placeholder="MM/YY" maxlength="5" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">CVV</label>
                            <input type="password" name="cvv" class="form-control" placeholder="123" maxlength="3" required>
                        </div>
                    </div>
                    
                    <div class="amount-display" style="background: rgba(255,255,255,0.2); color: #333;">
                        Total: Rp <?= number_format($total, 0, ',', '.') ?>
                    </div>
                    
                    <input type="hidden" name="nominal" value="<?= $total ?>">
                    
                    <button type="submit" name="confirm_payment" class="btn btn-confirm">
                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Cash Payment -->
    <div class="container">
        <a href="menu.php" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        
        <div class="ewallet-container">
            <div class="payment-header">
                <i class="fas fa-money-bill-wave" style="font-size: 80px; color: #4caf50;"></i>
                <h3>Pembayaran Cash</h3>
                <p class="text-muted">Lakukan pembayaran cash di kasir</p>
            </div>
            
            <div class="amount-display">
                Total: Rp <?= number_format($total, 0, ',', '.') ?>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Silakan lakukan pembayaran cash sebesar <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong> di kasir.
            </div>
            
            <form method="post">
                <input type="hidden" name="nominal" value="<?= $total ?>">
                <button type="submit" name="confirm_payment" class="btn btn-confirm">
                    <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran Cash
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<script>
// Format nomor kartu dan update tampilan kartu
document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript loaded'); // Debug
    
    const cardInput = document.getElementById('cardNumber');
    const nameInput = document.getElementById('cardName');
    const expiryInput = document.getElementById('cardExpiry');
    
    const displayCardNumber = document.getElementById('displayCardNumber');
    const displayName = document.getElementById('displayName');
    const displayExpiry = document.getElementById('displayExpiry');
    
    console.log('Elements found:', {cardInput, nameInput, expiryInput, displayCardNumber, displayName, displayExpiry}); // Debug
    
    // Update nomor kartu di kartu visual
    if (cardInput && displayCardNumber) {
        cardInput.addEventListener('input', function(e) {
            console.log('Card input changed:', e.target.value); // Debug
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || '';
            if (formattedValue.length > 19) formattedValue = formattedValue.substr(0, 19);
            this.value = formattedValue;
            
            // Update display kartu
            if (value.length === 0) {
                displayCardNumber.textContent = '**** **** **** ****';
            } else {
                // Pad dengan * untuk digit yang belum diisi
                let displayValue = '';
                for (let i = 0; i < 16; i++) {
                    if (i < value.length) {
                        displayValue += value[i];
                    } else {
                        displayValue += '*';
                    }
                    if ((i + 1) % 4 === 0 && i !== 15) {
                        displayValue += ' ';
                    }
                }
                displayCardNumber.textContent = displayValue;
            }
        });
    }
    
    // Update nama di kartu visual
    if (nameInput && displayName) {
        nameInput.addEventListener('input', function(e) {
            console.log('Name input changed:', e.target.value); // Debug
            const name = e.target.value.toUpperCase();
            displayName.textContent = name || 'NAMA PEMEGANG';
        });
    }
    
    // Format MM/YY dan update di kartu visual  
    if (expiryInput && displayExpiry) {
        expiryInput.addEventListener('input', function(e) {
            console.log('Expiry input changed:', e.target.value); // Debug
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            this.value = value;
            
            // Update display kartu
            displayExpiry.textContent = value || '**/**';
        });
    }
    
    // Countdown timer
    const countdown = document.getElementById('countdown');
    if (countdown) {
        let timeLeft = 15 * 60; // 15 minutes
        
        const timer = setInterval(function() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            countdown.textContent = 
                (minutes < 10 ? '0' + minutes : minutes) + ':' + 
                (seconds < 10 ? '0' + seconds : seconds);
            
            if (timeLeft <= 0) {
                clearInterval(timer);
                alert('Waktu pembayaran habis. Silakan buat pesanan baru.');
                window.location.href = 'checkout.php';
            }
            
            timeLeft--;
        }, 1000);
    }
});
</script>

</body>
</html>