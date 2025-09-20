<?php
$host = "localhost";
$user = "xirpl2-21";
$pass = "0097050179";
$db   = "db_xirpl2-21_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>