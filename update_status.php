<?php
session_start();
include 'db.php';

if ($_SESSION['status_login'] != true) {
    echo 'unauthorized';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Check if id_transaksi exists
    $check_query = "SELECT id_transaksi FROM tb_pembelian WHERE id_transaksi = '$id_transaksi' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) == 0) {
        echo 'error: id_transaksi not found';
        exit;
    }

    $query = "UPDATE tb_pembelian SET status = '$status' WHERE id_transaksi = '$id_transaksi'";
    if (mysqli_query($conn, $query)) {
        echo 'success';
    } else {
        echo 'error: ' . mysqli_error($conn);
    }
} else {
    echo 'invalid';
}
?>
