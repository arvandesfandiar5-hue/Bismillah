<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kopi_remedial_web";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>