<?php
$title = $title ?? 'Hasil Cek Darah';
$hasil = $hasil ?? [];
include __DIR__ . '/../template/header.php';
?>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f8f9fa;
    margin: 0;
    color: #000;
  }

  /* === SIDEBAR === */
  .sidebar {
    width: 230px;
    background: #0f5132;
    color: white;
    position: fixed;
    top: 0; left: 0;
    height: 100vh;
    padding: 20px 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 3px 0 10px rgba(0,0,0,0.2);
  }

  .sidebar img { width: 140px; margin-bottom: 15px; }

  .sidebar nav a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 10px;
    margin: 6px 0;
    border-radius: 8px;
    text-align: left;
    transition: 0.3s;
    width: 100%;
  }

  .sidebar nav a.active,
  .sidebar nav a:hover { background: #198754; }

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

  .doctor-name {
    color: #000;
    font-weight: 600;
    margin-left: 10px;
  }

  .logout-icon {
    color: #0f5132;
    font-size: 20px;
    transition: 0.3s ease;
  }

  .logout-icon:hover {
    color: #198754;
    transform: scale(1.2);
  }

  /* === CONTENT === */
  .content-area {
    flex-grow: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
    color: #000;
  }

  .hasil-card {
    background: #fff;
    width: 90%;
    max-width: 900px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 30px 40px;
    color: #000;
  }

  .hasil-card h5 {
    text-align: center;
    color: #000;
    font-weight: 600;
    margin-bottom: 25px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    color: #000;
  }

  thead {
    background: #e9f6ef;
    color: #000;
  }

  th {
    border: 1px solid #dee2e6;
    padding: 10px 12px;
    text-align: center;
    color: #000;
  }

  td {
      border: 1px solid #dee2e6;
      padding: 10px 12px;
      text-align: left;
      color: #000;
  }


  tbody tr:hover { background: #f1f8f4; }

  /* BADGES */
  .badge {
    font-size: 0.85rem;
    padding: 6px 10px;
    border-radius: 6px;
    display: inline-block;
  }

  /* “Selesai” tanpa background — hanya teks hijau */
  .badge-success {
    background: none;
    color: #198754;
    font-weight: 600;
  }

  /* “Ditunda” tetap dengan background */
  .badge-warning {
    background: #f0e3b3;
    color: #665c00;
    font-weight: 600;
  }

  @media (max-width:768px){
    .sidebar {
      position: relative;
      width: 100%;
      height: auto;
      flex-direction: row;
      justify-content: space-around;
    }
    main { margin-left: 0; }
    .content-area { padding: 20px; }
    table { font-size: 13px; }
  }

  .table-container {
    width: 100%;
    overflow-x: auto;
  }



  th {
    word-wrap: break-word;
    white-space: normal;
    max-width: 180px;
  }

  td {
      word-wrap: break-word;
      white-space: normal;
      max-width: 100%;
  }


  .json-text {
      font-size: 13px;
      line-height: 1.3;
  }

  /*style pdf*/
  .btn-pdf {
  display: inline-block;
  padding: 6px 10px;
  background: #198754;
  color: white;
  border-radius: 6px;
  font-size: 12px;
  text-decoration: none;
  }

  .btn-pdf:hover {
    background: #157347;
  }

  td.hasil, td.diagnosis {
    text-align: left !important;
    vertical-align: top !important;
    white-space: normal !important;
  }

  .lab-list {
      display: flex;
      flex-direction: column;
      gap: 3px;
      line-height: 1.3;
  }

  .lab-item {
      display: flex;
      gap: 6px;
  }

  .lab-key {
      font-weight: 600;
      color: #000 !important;
      white-space: nowrap;
  }

  .lab-value {
      color: #000;
  }

</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- === SIDEBAR === -->
<div class="sidebar">
  <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent">
  <nav>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=laporan">📋 Laporan Masuk</a>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=request">🩸 Request Cek Darah</a>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=hasil" class="active">📊 Hasil Cek Darah</a>
  </nav>
</div>

<!-- === MAIN CONTENT === -->
<main>
  <div class="app-header">
    <div class="user-info">
        <i class="fa-solid fa-user icon-user"
          style="margin-right:8px; color:#000000;"></i>

        <span class="user-name" style="font-weight:bold;">
            <?= htmlspecialchars($nama) ?>
        </span>
    </div>

    <a href="<?= BASE_URL ?>/Logout" title="Logout">
      <i class="fa-solid fa-right-from-bracket logout-icon"></i>
    </a>
  </div>

  <div class="content-area">
    <div class="hasil-card">
      <h5>HASIL CEK DARAH</h5>
      <!-- baru update -->
       <?php
      // fallback jika belum dikirim controller
      $bulan = $bulan ?? date('m');
      $tahun = $tahun ?? date('Y');
      $prevMonth = $prevMonth ?? ($bulan - 1);
      $prevYear  = $prevYear  ?? $tahun;
      $nextMonth = $nextMonth ?? ($bulan + 1);
      $nextYear  = $nextYear  ?? $tahun;

      if ($prevMonth == 0) { $prevMonth = 12; $prevYear--; }
      if ($nextMonth == 13) { $nextMonth = 1; $nextYear++; }
      ?>

      <div style="text-align:center; margin-bottom: 20px;">
        <a class="page-btn"
          href="<?= BASE_URL ?>/Dashboard/dokter?page=hasil&bulan=<?= $prevMonth ?>&tahun=<?= $prevYear ?>">
          ◀ Bulan Sebelumnya
        </a>

        <strong style="margin:0 15px;">
          <?= date('F Y', strtotime("$tahun-$bulan-01")) ?>
        </strong>

        <a class="page-btn"
          href="<?= BASE_URL ?>/Dashboard/dokter?page=hasil&bulan=<?= $nextMonth ?>&tahun=<?= $nextYear ?>">
          Bulan Berikutnya ▶
        </a>
      </div>

      <style>
      .page-btn {
        background: #198754;
        padding: 8px 14px;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        margin: 4px;
        transition: .2s;
      }
      .page-btn:hover {
        background: #157347;
      }
      </style>

      <div class="table-container">
      <table>

        <thead>
          <tr>
              <th>Nama Pasien</th>
              <th>Usia</th>
              <th>Jenis Pemeriksaan</th>
              <th>Hasil</th>
              <th>Kesan / Diagnosis</th>
              <th>Status</th>
              <th>Aksi</th>
          </tr>
        </thead>

        </thead>
        <tbody>
          <?php if (!empty($hasil)): ?>
            <?php foreach ($hasil as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_pasien'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['umur'] ?? '-') ?></td>
                <td>
                    <?php
                        $jenis = $row['jenis_pemeriksaan'] ?? '-';

                        // Jika punya koma → ubah jadi baris per baris
                        $list = explode(',', $jenis);

                        foreach ($list as $item) {
                            echo trim($item) . "<br>";
                        }
                    ?>
                </td>

                <td class="hasil">
                    <?php
                        $hasilText = $row['hasil'] ?? '-';
                        $decoded = json_decode($hasilText, true);

                        if (is_array($decoded)) {
                            echo "<div class='lab-list'>";
                            foreach ($decoded as $key => $value) {
                                echo "
                                <div class='lab-item'>
                                    <span class='lab-key'>$key:</span>
                                    <span class='lab-value'>$value</span>
                                </div>";
                            }
                            echo "</div>";
                        } else {
                            echo htmlspecialchars($hasilText);
                        }
                    ?>
                </td>
                <td class="diagnosis">
                    <?php
                        $diagnosisText = $row['diagnosis'] ?? '-';
                        $decoded = json_decode($diagnosisText, true);

                        if (is_array($decoded)) {
                            echo "<div class='lab-list'>";
                            foreach ($decoded as $key => $value) {
                                echo "
                                <div class='lab-item'>
                                    <span class='lab-value'>$value</span>
                                </div>";
                            }
                            echo "</div>";
                        } else {
                            echo htmlspecialchars($diagnosisText);
                        }
                    ?>
                </td>

                <td>
                  <?php if (($row['status'] ?? '') === 'Selesai'): ?>
                    <span class="badge badge-success">Selesai</span>
                  <?php else: ?>
                    <span class="badge badge-warning">Ditunda</span>
                  <?php endif; ?>
                </td>
                <td>
                    <a href="<?= BASE_URL ?>/Dashboard/cetakHasil/<?= $row['id_hasil'] ?>" 
                      class="btn-pdf" 
                      target="_blank">
                      📝 PDF
                    </a>
                </td>

              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-muted" style="text-align:center;">Belum ada hasil pemeriksaan</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      </div>

    </div>
  </div>
</main>

<?php include __DIR__ . '/../template/footer.php'; ?>