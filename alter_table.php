<?php
include 'db.php';

$sql = "ALTER TABLE tb_pembelian ADD COLUMN user_id INT(11) NULL";

if (mysqli_query($conn, $sql)) {
    echo "Column user_id added successfully.";
} else {
    echo "Error adding column: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
