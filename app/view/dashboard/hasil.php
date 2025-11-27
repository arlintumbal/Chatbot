<?php 
$title = $title ?? 'Hasil Cek Darah';
$role  = $_SESSION['role'] ?? '';
include __DIR__.'/../template/header.php';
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
    top: 0;
    left: 0;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 3px 0 10px rgba(0,0,0,0.15);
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

  .card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 25px;
  }

  h4 {
    color: #000;
    margin-bottom: 20px;
    font-weight: 600;
  }

  /* === SEARCH BAR === */
  .search-bar {
    margin-bottom: 15px;
  }

  .search-bar input {
    width: 300px;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
  }

  /* === TABEL === */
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
  }

  th {
    background: #e9f7ef;
    color: #000;
  }

  tr:hover {
    background: #f8fcf9;
  }

  /* === STATUS === */
  .status {
    border-radius: 8px;
    padding: 4px 10px;
    font-size: 13px;
    background: none !important;
    font-weight: 600;
  }

  .status.selesai {
    color: #198754;
  }

  .status.ditunda {
    color: #6c757d;
  }

  /* === TOMBOL AKSI === */
  .btn-edit, .btn-hapus, .btn-view {
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    color: #fff;
    font-size: 13px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: 0.2s ease;
  }

  .btn-edit {
    background: #198754;
  }
  .btn-edit:hover {
    background: #157347;
  }

  .btn-hapus {
    background: #dc3545;
    width: 35px;
    height: 32px;
    padding: 0;
  }
  .btn-hapus:hover {
    background: #bb2d3b;
  }

  .btn-view {
    background: #0d6efd;
  }
  .btn-view:hover {
    background: #0b5ed7;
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
    .search-bar input { width: 100%; }
    table { font-size: 13px; }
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

<!-- === MAIN CONTENT === -->
<main>
  <div class="app-header">
    <div class="user-info" style="display:flex; align-items:center; gap:10px;">
        <i class="fa-solid fa-user" style="color:#000; font-size:18px;"></i>
        <strong style="font-weight:600;">
            <?= htmlspecialchars($_SESSION['lab_nama'] ?? 'Laboratorium') ?>
        </strong>
    </div>

    <a href="<?= BASE_URL ?>/Logout" title="Logout">
        <i class="fa-solid fa-right-from-bracket logout-icon"></i>
    </a>
</div>


  <div class="content-area">
    <div class="card">
      <h4>📄 Hasil Cek Darah</h4>

      <!-- 🔥 Pagination Bulan -->
      <div style="text-align:center; margin-bottom:20px;">

        <a href="<?= BASE_URL ?>/Dashboard/lab?page=hasil&bulan=<?= $prevMonth ?>&tahun=<?= $prevYear ?>"
          class="page-btn">◀ Bulan Sebelumnya</a>

        <strong style="margin: 0 15px; font-size:16px;">
          <?= date('F Y', strtotime("$tahun-$bulan-01")) ?>
        </strong>

        <a href="<?= BASE_URL ?>/Dashboard/lab?page=hasil&bulan=<?= $nextMonth ?>&tahun=<?= $nextYear ?>"
          class="page-btn">Bulan Berikutnya ▶</a>


      </div>

      <style>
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


      <!-- 🔍 Pencarian Nama Pasien -->
      <div class="search-bar">
        <input type="text" id="searchInput" placeholder="🔍 Cari nama pasien...">
      </div>

      <table id="hasilTable">
        <thead>
          <tr>
            <th>Nama Pasien</th>
            <th>Usia</th>
            <th>Jenis Pemeriksaan</th>
            <th>Hasil Pemeriksaan</th>
            <th>Kesan / Diagnosis</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($hasil)): ?>
            <?php foreach ($hasil as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_pasien'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['umur'] ?? '-') ?></td>
                <td style="text-align:left; line-height:1.4;">
                    <?php 
                        $jenis = $row['jenis_pemeriksaan'] ?? '-';

                        // Pisahkan berdasarkan koma
                        $list = array_map('trim', explode(',', $jenis));

                        echo "<div style='display:flex; flex-direction:column; gap:3px;'>";
                        foreach ($list as $item) {
                            echo "<div>" . htmlspecialchars($item) . "</div>";
                        }
                        echo "</div>";
                    ?>
                </td>

                <?php 
                $hasil = json_decode($row['hasil'], true);
                $diagnosis = json_decode($row['diagnosis'], true);
                ?>

                <td style="text-align:left; line-height:1.4;">
                    <?php if ($hasil): ?>
                        <div style="display:flex; flex-direction:column; gap:3px;">
                            <?php foreach ($hasil as $tes => $nilai): ?>
                                <div>
                                    <span style="font-weight:600; color:#000;"><?= htmlspecialchars($tes) ?>:</span>
                                    <span><?= htmlspecialchars($nilai) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </td>

                <td style="text-align:left; line-height:1.4;">
                    <?php if ($diagnosis): ?>
                        <div style="display:flex; flex-direction:column; gap:3px;">
                            <?php foreach ($diagnosis as $tes => $nilai): ?>
                                <div>
                                    <span style="font-weight:600; color:#000;"><?= htmlspecialchars($tes) ?>:</span>
                                    <span><?= htmlspecialchars($nilai) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </td>

                <td>
                  <?php if (($row['status'] ?? '') === 'Selesai'): ?>
                    <span class="status selesai">Selesai</span>
                  <?php else: ?>
                    <span class="status ditunda">Ditunda</span>
                  <?php endif; ?>
                </td>
              
                  <?php if ($role === 'lab'): ?>
          
                  <?php else: ?>
                    <button class="btn-view" onclick="showDetail(
                      '<?= htmlspecialchars($row['nama_pasien'] ?? '-') ?>',
                      '<?= htmlspecialchars(($row['jenis_pemeriksaan'] ?? '-') . '\\nHasil: ' . ($row['hasil'] ?? '-') . '\\n' . ($row['diagnosis'] ?? '-')) ?>',
                      '<?= htmlspecialchars(date('d-m-Y H:i', strtotime($row['tanggal'] ?? ($row['created_at'] ?? date('Y-m-d H:i'))))) ?>'
                    )">Lihat Detail</button>
                  <?php endif; ?>
              
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">Belum ada hasil pemeriksaan.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<script>
// === FILTER PENCARIAN ===
document.getElementById('searchInput').addEventListener('keyup', function() {
  const keyword = this.value.toLowerCase();
  const rows = document.querySelectorAll('#hasilTable tbody tr');
  rows.forEach(row => {
    const nama = row.children[0].textContent.toLowerCase();
    row.style.display = nama.includes(keyword) ? '' : 'none';
  });
});

// === POPUP DETAIL ===
function showDetail(nama, detail, tanggal) {
  alert(`Nama Pasien: ${nama}\nTanggal: ${tanggal}\n\n${detail}`);
}
</script>

<?php include __DIR__.'/../template/footer.php'; ?>