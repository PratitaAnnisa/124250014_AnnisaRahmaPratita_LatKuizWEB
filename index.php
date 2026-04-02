<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas Kucing - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark text">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Komunitas Kucing</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="design.php">Design</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <?php if (isset($_SESSION['warning'])): ?>
            <div class="alert alert-warning">
                <?= $_SESSION['warning']; ?>
            </div>
            <?php unset($_SESSION['warning']); ?>
        <?php endif; ?>
    </div>
  <h2 class="text-start">Selamat Datang di Komunitas Kucing</h2>

  <div class="container mt-4">
    <div class="row">

      <div class="col-md-4">
        <img src="meow.jpeg" class="img-fluid" alt="Kucing">
        <a href="https://wolipop.detik.com/home/d-5180681/15-jenis-kucing-peliharaan-yang-populer-menggemaskan-dan-mudah-dirawat" class="btn btn-primary">Informasi Lebih Lanjut</a>
      </div>

      <div class="col-md-8">
        <p style="color: red;">
            Kucing adalah hewan mamalia kecil yang dikenal dengan sifatnya yang lincah, anggun, dan penuh rasa ingin tahu. Tubuhnya lentur dengan bulu lembut yang beragam warna, serta mata tajam yang mampu memlihat jelas di kondisi minim cahaya. kucing termasuk hewan karnivora, namun dapat beradaptasi hidup bersama manusai sebagai hewan peliharaan. mereka memiliki kebiasaan mencakar untuk menandai wilayah, merawat diri dengan menjilati bulunya, serta tidur dalam waktu lama, bisa mencapai 12-16 jam per hari. kucing sering dianggap membawa kenyaman dan kasih sayang sehingga menjadi salah satu hewan peliharaan paling populer di dunia
        </p>
        <p style="color: blue">
            Kucing seperti anjing termasuk hewan penyayang. Riset yang dilakukan scientificamerican mengungkapkan kucing mempelajari sendiri cara mengeluarkan bunyi meow yang bisa menarik perhatian manusia. Berikut macam macam kucing:
        </p>

        <h5>Jenis-Jenis Kucing:</h5>
        <ul>
            <li>Kucing Garong</li>
            <li>Kucing Mainan</li>
            <li>Kucing Tuan Muda</li>
            <li>Kucing Nakal</li>
            <li>dll.</li>
        </ul>
      </div>
    </div>
  </div>
  <footer>
    <p>&copy; Komunitas Kucing--- Annisa Rahma Pratita/124250014</p>
  </footer>
</body>
</html>