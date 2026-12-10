<?php
require 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM tb_pesanan WHERE id_pesanan = $id");
}

header("Location: index.php");
exit;
?>