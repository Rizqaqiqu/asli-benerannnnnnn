<?php
session_start();
include 'db.php';

// Cek login
if ($_SESSION['status_login'] != true) {
    echo '<script>alert("Akses ditolak"); window.location="login.php"</script>';
    exit;
}

// Hapus semua data pembelian
$delete = mysqli_query($conn, "DELETE FROM tb_pembelian");

if ($delete) {
    echo '<script>alert("✅ Semua data pembelian berhasil dihapus"); window.location="data-pembelian.php"</script>';
} else {
    echo '<script>alert("❌ Gagal menghapus data: ' . mysqli_error($conn) . '"); window.location="data-pembelian.php"</script>';
}
?>
