<?php
$title = $title ?? 'Input Laporan Pasien';
include __DIR__.'/../template/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f9f9f9;
  }

  .container {
    width: 60%;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-control {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 8px;
  }

  .btn-submit {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }

  .btn-submit:hover {
    background-color: #45a049;
  }

  .alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    text-align: center;
  }

  .alert-success {
    background-color: #4CAF50;
    color: white;
  }

  .btn-success {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: inline-block;
    text-align: center;
  }

  .btn-success:hover {
    background-color: #45a049;
  }

  .text-center {
    text-align: center;
  }

  .btn-logout {
    background-color: #f44336; /* Warna merah untuk logout */
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }

  .btn-logout:hover {
    background-color: #e53935;
  }
</style>

<div class="container">
    <h3><i class="fa-solid fa-user" style="margin-right:8px;"></i> <?= $nama ?></h3>
    <h2>Input Laporan Pasien</h2>

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <!-- Pemberitahuan Laporan Terkirim hanya muncul sekali -->
        <div class="alert alert-success text-center">
            <strong>Laporan berhasil dikirim!</strong>
        </div>

        <!-- Tombol OK untuk kembali ke form -->
        <form action="<?= BASE_URL ?>/Dashboard/nakes" method="get" class="text-center">
            <button type="submit" class="btn btn-success">OK</button>
        </form>
    <?php else: ?>
        <!-- Form input laporan pasien jika tidak ada pemberitahuan -->
        <form action="<?= BASE_URL ?>/Dashboard/submitReport" method="POST">
            <div class="form-group">
                <label for="nama_pasien">Nama Pasien:</label>
                <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" required>
            </div>

            <div class="form-group">
                <label for="umur">Usia Pasien:</label>
                <input type="number" class="form-control" id="umur" name="umur" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin:</label>
                <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keluhan">Keluhan:</label>
                <textarea class="form-control" id="keluhan" name="keluhan" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Kirim Laporan</button>

            <!-- Pastikan tombol logout hanya tampil untuk nakes -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'nakes'): ?>
                <div style="margin-top: 15px;">
                    <a href="<?= BASE_URL ?>/Logout" class="btn-logout">Logout</a>
                </div>

            <?php endif; ?>

        </form>     
        
    <?php endif; ?>

</div>

<?php include __DIR__.'/../template/footer.php'; ?>
