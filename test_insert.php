<?php
include 'db.php';

// Simulate data like in pembayaran.php
$user_id = 1; // example
$user_nama = 'Test User';
$user_email = 'test@example.com';
$user_telp = '081234567890';
$user_alamat = 'Test Address';
$product_id = 1; // example
$jumlah = 2;
$metode = 'Transfer Bank';
$id_transaksi = 'TRXTEST' . rand(100,999);
$catatan = 'Test note';

$stmt = mysqli_prepare($conn, "
    INSERT INTO tb_pembelian
    (user_id, user_nama, user_email, user_telp, user_alamat, product_id, jumlah, metode, tanggal, id_transaksi, catatan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)
");

if (!$stmt) {
    echo "Prepare failed: " . mysqli_error($conn);
    exit;
}

mysqli_stmt_bind_param($stmt, 'issssiisss',
    $user_id,
    $user_nama,
    $user_email,
    $user_telp,
    $user_alamat,
    $product_id,
    $jumlah,
    $metode,
    $id_transaksi,
    $catatan
);

if (mysqli_stmt_execute($stmt)) {
    echo "Insert successful. Transaction ID: $id_transaksi";
} else {
    echo "Insert failed: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
