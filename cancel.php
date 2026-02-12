<?php
session_start();
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID transaksi tidak valid.');window.location='index.php';</script>";
    exit;
}

$id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

// Update status pesanan menjadi 'membatalkan pesanan' alih-alih menghapus
$sql = "UPDATE tb_pembelian SET status = 'membatalkan pesanan' WHERE id_transaksi = '$id_transaksi'";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Pesanan berhasil dibatalkan. Status telah diperbarui.');window.location='pesanan-saya.php';</script>";
} else {
    echo "<script>alert('Gagal membatalkan pesanan.');window.location='pembayaran.php';</script>";
}
?>
