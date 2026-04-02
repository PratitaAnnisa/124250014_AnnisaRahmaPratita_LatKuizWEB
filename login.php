<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Komunitas Kucing</title>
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
                    <li class="nav-item"><a class="nav-link active" href="login.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="design.php">Design</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Pendaftaran Komunitas Kucing</h2>
        <form action="proses_daftar.php" method="POST" class="p-4 border rounded bg-light">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kelompok Umur</label>
                <select name="umur" class="form-select">
                    <option>Anak-anak</option>
                    <option>Remaja</option>
                    <option>Dewasa</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label><br>
                <div class="form-check form-check-inline">
                    <input type="radio" name="gender" value="Laki-laki" class="form-check-input">
                    <label class="form-check-label">Laki-laki</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="gender" value="Perempuan" class="form-check-input">
                    <label class="form-check-label">Perempuan</label>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Hobi</label><br>
                <div class="form-check">
                    <input type="checkbox" name="hobi[]" value="Main Game" class="form-check-input">
                    <label class="form-check-label">Main Game</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="hobi[]" value="Ngoding" class="form-check-input">
                    <label class="form-check-label">Ngoding</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="hobi[]" value="Bermain dengan kucing" class="form-check-input">
                    <label class="form-check-label">Bermain dengan kucing</label>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Daerah</label>
                <input type="text" name="asal" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Alasan Ingin Bergabung</label>
                <textarea name="alasan" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">KIRIM PENDAFTARAN</button>
        </form>
    </div>

    <footer>
      <p>&copy; Komunitas Kucing--- Annisa Rahma Pratita/124250014</p>
    </footer>
</body>
</html>