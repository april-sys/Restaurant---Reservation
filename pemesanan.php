<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID pesanan tidak ditemukan.");
}

$order_id = intval($_GET['id']);

// Ambil data pesanan + nama pengguna
$query = "
    SELECT p.*, u.nama AS nama_pengguna
    FROM pesanan p
    JOIN pengguna u ON p.id_pengguna = u.id
    WHERE p.id = $order_id
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Pesanan tidak ditemukan.");
}

// PERBAIKAN: Parsing data pesanan untuk format JSON dengan key 'nama', 'qty', 'harga'
$items = [];
$pesanan_raw = $data['pesanan'];

// Bersihkan dan perbaiki JSON yang mungkin rusak
$cleaned_json = $pesanan_raw;

// Jika JSON terpotong, coba lengkapi
if (substr_count($cleaned_json, '{') > substr_count($cleaned_json, '}')) {
    // JSON terpotong, tambahkan closing bracket yang hilang
    $open_brackets = substr_count($cleaned_json, '{');
    $close_brackets = substr_count($cleaned_json, '}');
    $missing_brackets = $open_brackets - $close_brackets;
    
    // Tambah closing untuk object yang tidak selesai
    if (strpos($cleaned_json, '"harga  ') !== false) {
        $cleaned_json = str_replace('"harga  ', '"harga":"', $cleaned_json);
        // Jika nilai harga kosong, set default
        if (!preg_match('/"harga":"[^"]*"/', $cleaned_json)) {
            $cleaned_json = preg_replace('/"harga":"$/', '"harga":"0"', $cleaned_json);
        }
    }
    
    for ($i = 0; $i < $missing_brackets; $i++) {
        $cleaned_json .= '}';
    }
    
    // Jika array tidak ditutup
    if (substr($cleaned_json, 0, 1) === '[' && substr($cleaned_json, -1) !== ']') {
        $cleaned_json .= ']';
    }
}

// Fix common JSON issues
$cleaned_json = preg_replace('/,\s*}/', '}', $cleaned_json); // Remove trailing commas
$cleaned_json = preg_replace('/,\s*]/', ']', $cleaned_json); // Remove trailing commas in arrays

// Coba decode JSON normal dulu
$json_items = json_decode($cleaned_json, true);

if (json_last_error() === JSON_ERROR_NONE && !empty($json_items)) {
    // Jika berhasil decode JSON - handle format dengan key 'nama', 'qty', 'harga'
    foreach ($json_items as $item) {
        $name = isset($item['nama']) ? trim($item['nama']) : (isset($item['name']) ? trim($item['name']) : 'Unknown Item');
        $qty = isset($item['qty']) ? (int)$item['qty'] : (isset($item['quantity']) ? (int)$item['quantity'] : 1);
        $price = isset($item['harga']) ? (float)$item['harga'] : (isset($item['price']) ? (float)$item['price'] : 0);
        
        $items[] = [
            'name' => $name,
            'quantity' => $qty,
            'price' => $price
        ];
    }
} else {
    // Kalau JSON decode gagal, pakai hasil manual parsing
    $items = $manual_items;
    
    // Jika manual parsing juga gagal, fallback
    if (empty($items)) {
        // Final fallback parsing untuk format sederhana
        if (preg_match('/^(.+)\s+x(\d+)$/i', trim($pesanan_raw), $matches)) {
            $nama_item = trim($matches[1]);
            $qty = (int)$matches[2];
            $harga_total = $data['jumlah_harga'];
            $harga_satuan = ($qty > 0) ? $harga_total / $qty : $harga_total;
            
            $items[] = [
                'name' => $nama_item,
                'quantity' => $qty,
                'price' => $harga_satuan
            ];
        } else {
            // Final fallback: treat as single item
            $items[] = [
                'name' => trim($pesanan_raw),
                'quantity' => 1,
                'price' => $data['jumlah_harga']
            ];
        }
    }
}

// DEBUG: Tampilkan hasil parsing
echo "<!-- Parsed items count: " . count($items) . " -->";
echo "<!-- JSON last error: " . json_last_error_msg() . " -->";
if (!empty($items)) {
    echo "<!-- Parsed items: " . htmlspecialchars(json_encode($items)) . " -->";
}
echo "<!-- DEBUG INFO END -->";

$payment_method = isset($_GET['payment_method']) ? $_GET['payment_method'] : 'Cash';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Receipt - BakeY Bakery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #ffe4ec, #d2a679);
        }

        .container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            max-width: 800px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        .receipt {
            background: white;
            width: 100%;
            max-width: 320px;
            border-radius: 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
        }
        .receipt::before {
            content: ''; position: absolute; top: -8px; left: 0; right: 0; height: 16px;
            background: white;
            clip-path: polygon(
                0% 50%, 5% 0%, 10% 50%, 15% 0%, 20% 50%, 25% 0%, 30% 50%, 35% 0%, 
                40% 50%, 45% 0%, 50% 50%, 55% 0%, 60% 50%, 65% 0%, 70% 50%, 75% 0%, 
                80% 50%, 85% 0%, 90% 50%, 95% 0%, 100% 50%, 100% 100%, 0% 100%
            );
        }
        .receipt::after {
            content: ''; position: absolute; bottom: -8px; left: 0; right: 0; height: 16px;
            background: white;
            clip-path: polygon(
                0% 0%, 5% 100%, 10% 0%, 15% 100%, 20% 0%, 25% 100%, 30% 0%, 35% 100%, 
                40% 0%, 45% 100%, 50% 0%, 55% 100%, 60% 0%, 65% 100%, 70% 0%, 75% 100%, 
                80% 0%, 85% 100%, 90% 0%, 95% 100%, 100% 0%, 100% 50%, 0% 50%
            );
        }
        .header {
            text-align: center; padding: 30px 20px 20px;
            background: linear-gradient(135deg, #ff6b9d 0%,  #6f4e37 100%);
            color: white; position: relative;
        }
        .catchphrase { font-size: 14px; font-weight: 500; margin-bottom: 15px; opacity: 0.95; }
        .brand-name { font-family: 'Dancing Script', cursive; font-size: 32px; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.2); margin-bottom: 5px; }
        .tagline { font-size: 11px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; font-weight: 500; }
        .receipt-body { padding: 25px 20px; }
        .customer-info { margin-bottom: 25px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 13px; }
        .info-label { color: #666; font-weight: 500; text-transform: uppercase; font-size: 11px; }
        .info-value { color: #333; font-weight: 600; }
        .status { background: #f8a8b7; color: white; padding: 3px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; text-transform: uppercase; }
        .status.paid { background: #4caf50; }
        
        .divider { border: none; border-top: 1px dashed #ddd; margin: 20px 0; }
        .items-section { margin-bottom: 25px; }
        .section-title { text-align: center; font-size: 16px; font-weight: 600; color: #6f4e37; margin-bottom: 20px; position: relative; }
        .section-title::after { content: ''; position: absolute; bottom: -8px; left: 50%; transform: translateX(-50%); width: 30px; height: 2px; background: #ff6b9d; }
        
        /* PERBAIKAN: Styling tabel yang lebih rapih */
        .items-table { 
            width: 100%; 
            border-collapse: collapse;
            font-size: 13px; 
        }
        .items-table th { 
            color: #666; 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 11px; 
            padding: 8px 5px 12px 5px; 
            border-bottom: 2px solid #eee;
            text-align: left;
        }
        .items-table th:first-child { text-align: center; }
        .items-table th:last-child { text-align: right; }
        
        .items-table td { 
            padding: 12px 5px; 
            border-bottom: 1px solid #f5f5f5; 
            vertical-align: top;
        }
        .items-table td:first-child { 
            text-align: center; 
            font-weight: 700; 
            color: #f8a8b7; 
            width: 40px;
        }
        .items-table td:nth-child(2) { 
            color: #333;
            font-weight: 500;
            line-height: 1.4;
        }
        .items-table td:last-child { 
            text-align: right; 
            font-weight: 600; 
            color: #6f4e37;
            white-space: nowrap;
        }

        .total-section { 
            background: #f8f9fa; 
            padding: 20px; 
            margin: 0 -20px 20px -20px; 
            border-top: 2px solid #6f4e37; 
        }
        .total-row { display: flex; justify-content: space-between; align-items: center; }
        .total-label { font-size: 18px; font-weight: 700; color: #333; text-transform: uppercase; }
        .total-amount { font-size: 24px; font-weight: 800; color: #6f4e37; }

        .footer { background: #6f4e37; color: white; text-align: center; padding: 20px; font-size: 11px; }
        .footer-brand { font-family: 'Dancing Script', cursive; font-size: 20px; font-weight: 600; margin-bottom: 5px; }
        .footer-message { opacity: 0.9; line-height: 1.4; margin-bottom: 10px; }
        .footer-legal { opacity: 0.7; font-size: 10px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px; margin-top: 10px; }
        
        .action-panel {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
            height: fit-content;
            min-width: 300px;
        }
        .panel-title {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #ff6b9d, #6f4e37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        
        .order-details { padding: 20px; margin-bottom: 25px; border: 1px solid #e9ecef; border-radius: 15px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
        .detail-row:last-child { font-weight: 700; }

        .print-section { text-align: center; margin-bottom: 25px; }
        .print-btn { 
            background: #4caf50; 
            color: white; 
            border: none; 
            padding: 12px 20px; 
            border-radius: 10px; 
            cursor: pointer; 
            margin: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .print-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .print-btn.download { background: #2196f3; }
        
        .btn-back { 
            background: #6c757d; 
            color: white; 
            border: none; 
            padding: 12px 20px; 
            border-radius: 10px; 
            text-decoration: none; 
            display: block; 
            text-align: center; 
            transition: all 0.3s ease;
        }
        .btn-back:hover { background: #5a6268; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .container { flex-direction: column; }
            .action-panel { width: 100%; max-width: 320px; margin: 0 auto; }
        }

        @media print {
            body { 
                background: inherit !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .action-panel { display: none; }
            .receipt { box-shadow: none; max-width: none; margin: 0 auto; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="receipt" id="receipt">
            <div class="header">
                <div class="catchphrase">You're one smart cookie for choosing us!</div>
                <div class="brand-name">Bakey Bakery</div>
                <div class="tagline">Fresh & Delicious</div>
            </div>
            
            <div class="receipt-body">
                <div class="customer-info">
                    <div class="info-row">
                        <span class="info-label">Customer</span>
                        <span class="info-value"><?= htmlspecialchars($data['nama_pengguna']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date</span>
                        <span class="info-value"><?= date('d/m/Y H:i', strtotime($data['tgl_pemesanan'])) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="status <?= strtolower($data['status']) == 'dibayar' ? 'paid' : '' ?>">
                            <?= htmlspecialchars($data['status']) ?>
                        </span>
                    </div>
                </div>
                
                <hr class="divider">
                
                <div class="items-section">
                    <div class="section-title">Sweet Bite</div>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>QTY</th>
                                <th>ITEM</th>
                                <th>PRICE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align:center; padding: 20px; color: #999;">
                                        No items found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="total-section">
                <div class="total-row">
                    <div class="total-label">Total</div>
                    <div class="total-amount">Rp <?= number_format($data['jumlah_harga'], 0, ',', '.') ?></div>
                </div>
            </div>
            
            <div class="footer">
                <div class="footer-brand">Bakey Bakery</div>
                <div class="footer-message">
                    Thank you for making our day sweeter!<br>
                    We hope our bakes made your day brighter!
                </div>
                <div class="footer-legal">This receipt is digitally generated and valid without a signature.</div>
            </div>
        </div>
        
        <div class="action-panel">
            <div class="panel-title">Order Summary</div>
            
            <div class="order-details">
                <div class="detail-row">
                    <span class="detail-label">Customer</span>
                    <span class="detail-value"><?= htmlspecialchars($data['nama_pengguna']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date</span>
                    <span class="detail-value"><?= date('d/m/Y H:i', strtotime($data['tgl_pemesanan'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment</span>
                    <span class="detail-value"><?= htmlspecialchars($payment_method) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status</span>
                    <span class="detail-value"><?= htmlspecialchars($data['status']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total</span>
                    <span class="detail-value">Rp <?= number_format($data['jumlah_harga'], 0, ',', '.') ?></span>
                </div>
            </div>
            
            <div class="print-section">
                <button onclick="window.print()" class="print-btn">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <button onclick="downloadReceipt()" class="print-btn download">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
            
            <a href="menu.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        function downloadReceipt() {
            // Check if html2pdf is loaded
            if (typeof html2pdf === 'undefined') {
                alert('PDF library not loaded. Please try again.');
                return;
            }
            
            const element = document.getElementById("receipt");
            const opt = {
                margin: 0.5,
                filename: 'receipt_bakey_bakery_<?= $order_id ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            
            html2pdf().from(element).set(opt).save();
        }
    </script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
</body>
</html>