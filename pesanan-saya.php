<?php
session_start();
include 'db.php';

// Cek apakah user sudah login
if (empty($_SESSION['login_user']) || empty($_SESSION['user_id'])) {
    echo '<script>window.location="login-user.php"</script>';
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pembelian untuk user ini
$pembelian_q = mysqli_query($conn, "
    SELECT pb.*, p.product_name, p.product_price, p.product_image
    FROM tb_pembelian pb
    LEFT JOIN tb_product p ON pb.product_id = p.product_id
    WHERE pb.user_id = $user_id
    ORDER BY pb.pembelian_id DESC
");

// Group by id_transaksi
$pembelian_grouped = [];
if ($pembelian_q) {
    while ($r = mysqli_fetch_assoc($pembelian_q)) {
        $id_transaksi = $r['id_transaksi'];
        if (!isset($pembelian_grouped[$id_transaksi])) {
            $pembelian_grouped[$id_transaksi] = [
                'id_transaksi' => $id_transaksi,
                'tanggal' => $r['tanggal'],
                'metode' => $r['metode'],
                'metode_detail' => $r['metode_detail'] ?? '',
                'catatan' => $r['catatan'] ?? '',
                'status' => $r['status'] ?? 'pending',
                'total_harga' => $r['total_harga'] ?? 0,
                'ongkir' => $r['ongkir'] ?? 0,
                'produk' => []
            ];
        }
        $pembelian_grouped[$id_transaksi]['produk'][] = [
            'product_name' => $r['product_name'],
            'product_price' => $r['product_price'],
            'product_image' => $r['product_image'],
            'jumlah' => $r['jumlah'],
            'subtotal' => ($r['product_price'] * $r['jumlah'])
        ];
    }
}
$pembelian = array_values($pembelian_grouped);

function rp($n){ return 'Rp. ' . number_format((float)$n,0,',','.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - WarungRizqi</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #43a047, #66bb6a);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .order-header {
            background: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .order-id {
            font-weight: bold;
            color: #495057;
        }
        .order-date {
            color: #6c757d;
            font-size: 14px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-success { background: #d4edda; color: #155724; }
        .status-cancel { background: #f8d7da; color: #721c24; }
        .status-Menunggu Kurir { background: #fff3cd; color: #856404; }
        .status-Barang Diterima { background: #d4edda; color: #155724; }
        .status-Dibatalkan Oleh Penjual { background: #f8d7da; color: #721c24; }
        .order-body {
            padding: 15px;
        }
        .product-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f8f9fa;
        }
        .product-item:last-child {
            border-bottom: none;
        }
        .product-image {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: contain;
            margin-right: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .product-info {
            flex: 1;
        }
        .product-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .product-details {
            color: #6c757d;
            font-size: 14px;
        }
        .product-price {
            font-weight: bold;
            color: #28a745;
        }
        .order-footer {
            background: #f8f9fa;
            padding: 15px;
            border-top: 1px solid #dee2e6;
        }
        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            font-size: 16px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .no-orders {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shopping-bag"></i> Pesanan Saya</h1>
            <p>Lihat status dan detail pesanan Anda</p>
        </div>

        <?php if (empty($pembelian)): ?>
            <div class="no-orders">
                <i class="fas fa-shopping-cart fa-3x" style="color: #dee2e6; margin-bottom: 20px;"></i>
                <h3>Belum ada pesanan</h3>
                <p>Anda belum melakukan pemesanan apapun.</p>
                <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <?php foreach ($pembelian as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">ID Pesanan: <?php echo htmlspecialchars($order['id_transaksi']); ?></div>
                            <div class="order-date"><?php echo date('d M Y, H:i', strtotime($order['tanggal'])); ?></div>
                        </div>
                        <span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($order['status'])); ?>">
                            <?php
                            $display_status = match(strtolower($order['status'])) {
                                'pending' => 'Menunggu Kurir',
                                'success' => 'Barang Diterima',
                                'cancel' => 'Dibatalkan Oleh Penjual',
                                default => ucfirst($order['status'])
                            };
                            echo $display_status;
                            ?>
                        </span>
                    </div>

                    <div class="order-body">
                        <?php foreach ($order['produk'] as $product): ?>
                            <div class="product-item">
                                <?php $image = !empty($product['product_image']) ? $product['product_image'] : 'unnamed.png'; ?>
                                <img src="produk/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="product-image">
                                <div class="product-info">
                                    <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                                    <div class="product-details">
                                        <?php echo $product['jumlah']; ?> x <?php echo rp($product['product_price']); ?>
                                    </div>
                                </div>
                                <div class="product-price"><?php echo rp($product['subtotal']); ?></div>
                            </div>
                        <?php endforeach; ?>

                        <div style="margin-top: 15px;">
                            <strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($order['metode']); ?>
                            <?php if (!empty($order['metode_detail'])): ?>
                                (<?php echo htmlspecialchars($order['metode_detail']); ?>)
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($order['catatan'])): ?>
                            <div style="margin-top: 10px;">
                                <strong>Catatan:</strong> <?php echo htmlspecialchars($order['catatan']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            <span>Total Pembayaran:</span>
                            <span><?php echo rp($order['total_harga']); ?></span>
                        </div>
                        <div style="margin-top: 10px; display: flex; gap: 10px;">
                            <?php if (strtolower($order['status']) == 'pending' || strtolower($order['status']) == 'menunggu kurir'): ?>
                                <a href="cancel.php?id=<?php echo urlencode($order['id_transaksi']); ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                    <i class="fas fa-times"></i> Batal Pesanan
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>


</body>
</html>
