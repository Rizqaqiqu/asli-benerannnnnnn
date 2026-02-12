<?php
include 'db.php';

$sql = "ALTER TABLE tb_pembelian ADD COLUMN product_image VARCHAR(255) NULL";

if (mysqli_query($conn, $sql)) {
    echo "Column product_image added successfully.";
} else {
    echo "Error adding column: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
