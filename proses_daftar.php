<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama'];
    $tgl    = $_POST['tgl_lahir'];
    $umur   = $_POST['umur'];
    $gender = $_POST['gender'];
    $hobi   = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
    $asal   = $_POST['asal'];
    $alasan = $_POST['alasan'];

    $sql = "INSERT INTO pendaftaran (nama_lengkap, tgl_lahir, umur, gender, hobi, asal_daerah, alasan)
            VALUES ('$nama', '$tgl', '$umur', '$gender', '$hobi', '$asal', '$alasan')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['daftar'] = true;
        header("Location: design.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>