<?php
include "config.php";

if (!isset($_SESSION['daftar']) || $_SESSION['daftar'] !== true) {
    $_SESSION['warning'] = "Anda belum melakukan pendaftaran, silahkan mendaftar dahulu";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design Komunitas Kucing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Komunitas Kucing</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link active" href="design.php">Design</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">Design Laboratory</h1>
        <h3 class="page-subtitle">Image Effects</h3>
        <img src="meow.jpeg" alt="Kucing" class="cat-image">
    </div>

    <footer>
      <p>&copy; Komunitas Kucing--- Annisa Rahma Pratita/124250014</p>
    </footer>
</body>
</html>