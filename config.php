<?php
$host = "localhost";
$user = "root";
$pass = "";      
$db   = "komunitas_kucing";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

session_start();
?>