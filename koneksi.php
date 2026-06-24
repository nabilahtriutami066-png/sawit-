<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sirch_044";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal");
}
?>