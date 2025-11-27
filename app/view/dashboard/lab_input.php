<?php
$title = $title ?? 'Input Hasil Cek Darah';
include __DIR__.'/../template/header.php';
$permintaan = $permintaan ?? [];
?>

<style>
  body {
    background: #f8f9fa;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    color: #000;
  }

  /* === SIDEBAR === */
  .sidebar {
    background: #0f5132;
    color: #fff;
    width: 230px;
    min-height: 100vh;
    position: fixed;
    top: 0; left: 0;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 3px 0 10px rgba(0,0,0,0.15);
  }

  .sidebar img { width: 140px; margin-bottom: 15px; }

  .sidebar nav a {
    display: block; color: #fff; text-decoration: none;
    background: transparent; padding: 10px 15px;
    margin: 6px 0; border-radius: 8px;
    transition: 0.3s; width: 100%; text-align: left;
  }

  .sidebar nav a:hover, .sidebar nav a.active { background: #198754; }

  /* === MAIN AREA === */
  main {
    margin-left: 230px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* === HEADER === */
  .app-header {
    background: #fff;
    border-bottom: 1px solid #ddd;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  }

  .app-header strong { color: #000; font-weight: 600; }
  .logout-icon { color: #0f5132; font-size: 20px; transition: 0.3s ease; }
  .logout-icon:hover { color: #198754; transform: scale(1.2); }

  /* === CONTENT === */
  .content-area {
    flex-grow: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
  }

  .card {
    background: #fff;
    width: 600px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 30px 40px;
  }

  h5 {
    text-align: center;
    color: #000;
    margin-bottom: 25px;
    font-weight: 600;
  }

  .info-box {
    background: #e9f7ef;
    border-left: 5px solid #198754;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
  }

  label {
    font-weight: 600;
    margin-top: 10px;
    display: block;
  }

  input, textarea, select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 5px;
    font-size: 15px;
  }

  textarea {
    resize: none;
    height: 100px;
  }

  .btn-green {
    background: #198754;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    cursor: pointer;
    width: 100%;
    margin-top: 20px;
    font-weight: 600;
  }

  .btn-green:hover { background: #157347; }

  @media (max-width: 768px) {
    .sidebar {
      position: relative;
      width: 100%;
      flex-direction: row;
      justify-content: space-around;
    }
    main { margin-left: 0; }
    .content-area { padding: 20px; }
  }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- === SIDEBAR === -->
<div class="sidebar">
  <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent">
  <nav>
    <a href="<?= BASE_URL ?>/Dashboard/lab">📋 Permintaan Masuk</a>
    <a href="<?= BASE_URL ?>/Dashboard/hasil" class="active">📊 Hasil Pemeriksaan</a>
  </nav>
</div>

<!-- === MAIN === -->
<main>
  <div class="app-header">
    <strong>Laboratorium</strong>
    <a href="<?= BASE_URL ?>/Logout" title="Logout">
      <i class="fa-solid fa-right-from-bracket logout-icon"></i>
    </a>
  </div>

  <div class="content-area">
    <div class="card">
      <h5>Input Hasil Cek Darah</h5>

      <div class="info-box">
        <p><strong>Nama Pasien:</strong> <?= htmlspecialchars($permintaan['nama_pasien'] ?? '-') ?></p>
        <p><strong>Umur:</strong> <?= htmlspecialchars($permintaan['umur'] ?? '-') ?> tahun</p>
        <p><strong>Jenis Pemeriksaan:</strong> <?= htmlspecialchars($permintaan['deskripsi'] ?? '-') ?></p>
        <p><strong>Catatan Dokter:</strong> - </p>
      </div>


      <?php  
      // Ambil jenis pemeriksaan dari deskripsi permintaan dokter
      $deskripsi = strtolower($permintaan['deskripsi'] ?? '');
      $map = [
        "hemoglobin" => "Hemoglobin",
        "leukosit" => "Leukosit",
        "trombosit" => "Trombosit",
        "gula darah" => "Gula Darah",
        "kolesterol" => "Kolesterol"
      ];

      $tesDiminta = [];
      foreach ($map as $key => $label) {
          if (str_contains($deskripsi, $key)) {
              $tesDiminta[$key] = $label;
          }
      }
      ?>

      <form method="POST" action="<?= BASE_URL ?>/Dashboard/simpanHasil">
          <input type="hidden" name="id_permintaan" value="<?= $permintaan['id_permintaan'] ?>">
          <input type="hidden" name="nama_pasien" value="<?= htmlspecialchars($permintaan['nama_pasien']) ?>">
          <input type="hidden" name="umur" value="<?= htmlspecialchars($permintaan['umur'] ?? '') ?>">
          
          <label>Jam Pengambilan Darah</label>
          <input type="datetime-local" name="jam_pengambilan" required>

          <label>Jam Selesai Pemeriksaan Darah</label>
          <input type="datetime-local" name="jam_selesai" required>


          <?php if (empty($tesDiminta)): ?>
              <p style="color:red;">❗ Tidak ada jenis pemeriksaan ditemukan dari permintaan dokter.</p>
          <?php endif; ?>

          <?php foreach ($tesDiminta as $key => $label): ?>
              <label><?= $label ?></label>
              <input type="text" name="<?= $key ?>" placeholder="contoh hasil untuk <?= $label ?>">

              <label>Kesan / Diagnosis untuk <?= $label ?></label>
              <textarea name="diagnosis_<?= $key ?>"></textarea>
          <?php endforeach; ?>

          <label>Status Pemeriksaan</label>
          <select name="status" required>
              <option value="Selesai">Selesai</option>
              <option value="Ditunda">Ditunda</option>
          </select>

          <button type="submit" class="btn-green">💾 Kirim Hasil</button>
      </form>


    </div>
  </div>
</main>

<?php include __DIR__.'/../template/footer.php'; ?>
