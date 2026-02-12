<?php
include 'db.php';

$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_pembelian LIKE 'status'");
if (mysqli_num_rows($result) == 0) {
    mysqli_query($conn, "ALTER TABLE tb_pembelian ADD COLUMN status VARCHAR(50) DEFAULT 'pending'");
    echo 'Status column added.';
} else {
    echo 'Status column already exists.';
}
?>
