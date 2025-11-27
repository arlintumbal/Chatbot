<?php
$title = $title ?? 'Dashboard Laboratorium';
include __DIR__.'/../template/header.php';
?>

<style>
  body {
    background: #f8f9fa;
    font-family: 'Poppins', sans-serif;
    margin: 0;a
    color: #000;
  }

  /* === SIDEBAR === */
  .sidebar {
    background: #0f5132;
    color: #fff;
    width: 230px;
    min-height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
  }

  .sidebar img {
    width: 140px;
    margin-bottom: 15px;
  }

  .sidebar nav a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 10px 15px;
    margin: 6px 0;
    border-radius: 8px;
    transition: all 0.3s;
    width: 100%;
    text-align: left;
  }

  .sidebar nav a:hover,
  .sidebar nav a.active {
    background: #198754;
  }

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

  .app-header strong {
    color: #000;
    margin-left: 10px;
    font-weight: 600;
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
  }

  h4 {
    color: #000;
    margin-bottom: 15px;
    font-weight: 600;
  }

  .card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 25px;
    color: #000;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #fff;
  }

  th, td {
    padding: 10px 12px;
    border: 1px solid #dee2e6;
    text-align: center;
    vertical-align: middle;
    color: #000;
  }

  th {
    background: #e9f7ef;
    color: #000;
  }

  tr:hover {
    background: #f8fcf9;
  }

  .btn-action {
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    color: #fff;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.2s;
  }

  .btn-approve { background: #198754; }
  .btn-approve:hover { background: #157347; }

  .btn-input { background: #6f42c1; }
  .btn-input:hover { background: #5a33a8; }

  /* === STATUS TEKS SAJA === */
  .badge {
    padding: 4px 10px;
    border-radius: 10px;
    font-size: 13px;
    background: none !important;
    font-weight: 600;
  }

  .badge.waiting {
    color: #ffc107; /* kuning */
  }

  .badge.approved,
  .badge.verified {
    color: #198754; /* hijau */
  }

  @media (max-width: 768px) {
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

  /*baru diambahkan */
  .page-btn {
    background: #198754;
    padding: 8px 14px;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    margin: 4px;
    transition: 0.2s;
  }

  .page-btn:hover {
    background: #157347;
  }

</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- === SIDEBAR === -->
<div class="sidebar">
  <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent">
  <nav>
    <a href="<?= BASE_URL ?>/Dashboard/lab" class="active">📋 Permintaan Masuk</a>
    <a href="<?= BASE_URL ?>/Dashboard/lab?page=hasil">📊 Hasil Pemeriksaan</a>
  </nav>
</div>

<!-- === MAIN CONTENT === -->
<main>
  <div class="app-header">
    <strong>
      <i class="fa-solid fa-user" 
        style="margin-right:8px; color:#000000;"></i>
      <?= htmlspecialchars($nama) ?>
    </strong>

    <a href="<?= BASE_URL ?>/Logout" title="Logout">
      <i class="fa-solid fa-right-from-bracket logout-icon"></i>
    </a>
  </div>

  <div class="content-area">
    <h4>📋 Permintaan Laboratorium</h4>
    
    <!-- 🔥 Pagination Bulan -->
    <div style="text-align:center; margin-bottom:20px;">

      <a href="<?= BASE_URL ?>/Dashboard/lab?bulan=<?= $prevMonth ?>&tahun=<?= $prevYear ?>"
      class="page-btn">◀ Bulan Sebelumnya</a>

      <strong style="margin: 0 15px; font-size:16px;">
      <?= date('F Y', strtotime("$tahun-$bulan-01")) ?>
      </strong>

      <a href="<?= BASE_URL ?>/Dashboard/lab?bulan=<?= $nextMonth ?>&tahun=<?= $nextYear ?>"
      class="page-btn">Bulan Berikutnya ▶</a>

    </div>

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Pasien</th>
            <th>Jenis Kelamin</th>
            <th>Usia</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($permintaan)): ?>
            <?php $no = 1; foreach ($permintaan as $p): ?>
              <tr>
                <td><?= $no++ ?></td>
               <td><?= htmlspecialchars($p['nama_pasien'] ?? $p['nama_pasien_db'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['jenis_kelamin'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['umur'] ?? '-') ?></td>
                <td><?= date('d-m-Y H:i', strtotime($p['tanggal'])) ?></td>
                <td>
                  <?php if ($p['status'] === 'Waiting'): ?>
                    <span class="badge waiting">Waiting</span>
                  <?php elseif ($p['status'] === 'Approved'): ?>
                    <span class="badge approved">Approved</span>
                  <?php elseif ($p['status'] === 'Verified'): ?>
                    <span class="badge verified">Verified</span>
                  <?php else: ?>
                    <span class="badge"><?= htmlspecialchars($p['status']) ?></span>
                  <?php endif; ?>
                </td>
                <td style="text-align:left; vertical-align:top;">
                    <?php
                        $text = trim($p['deskripsi']);
                        $parts = array_map('trim', explode(',', $text));

                        echo "<div style='display:flex; flex-direction:column; gap:4px;'>";

                        // Label Tes
                        echo "<strong>Tes:</strong>";

                        foreach ($parts as $row) {

                            // Catatan:
                            if (stripos($row, 'Catatan:') !== false) {
                                echo "<br><strong>Catatan:</strong>";
                                $note = trim(str_ireplace('Catatan:', '', $row));
                                echo "<div>$note</div>";
                                continue;
                            }

                            // Jika row berisi "Tes: Hemoglobin"
                            if (stripos($row, 'Tes:') !== false) {
                                $value = trim(str_ireplace('Tes:', '', $row));
                                if ($value !== "") echo "<div>$value</div>";
                                continue;
                            }

                            // Tes biasa (Hemoglobin, Leukosit, Kolesterol, dll.)
                            if ($row !== "") {
                                echo "<div>$row</div>";
                            }
                        }

                        echo "</div>";
                    ?>
                </td>

                <td>
                  <?php if ($p['status'] === 'Waiting'): ?>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="id" value="<?= $p['id_permintaan'] ?>">
                      <input type="hidden" name="status" value="Approved">
                      <button class="btn-action btn-approve" type="submit">Terima</button>
                    </form>

                  <?php elseif ($p['status'] === 'Approved'): ?>
                    <a href="<?= BASE_URL ?>/Dashboard/inputHasil/<?= $p['id_permintaan'] ?>" class="btn-action btn-input">
                      Input Hasil
                    </a>

                  <?php elseif ($p['status'] === 'Verified'): ?>
                    <span style="color:#6c757d;">✔️ Selesai</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" style="text-align:center;">Belum ada permintaan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include __DIR__.'/../template/footer.php'; ?>