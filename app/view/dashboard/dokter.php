<?php
$title = $title ?? 'Dashboard Dokter';
include __DIR__.'/../template/header.php';


// ==== AMBIL DATA PASIEN ====
require_once __DIR__.'/../../model/PasienModel.php';

$model = new PasienModel();
$daftarPasien = $model->getAll();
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

  /* === MAIN === */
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

  .app-header strong { color: #000; margin-left: 10px; }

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
    padding: 30px 40px;
    color: #000;
  }

  h5 { color: #000; font-weight: 600; }

  table {
    border-collapse: collapse;
    width: 100%;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    color: #000;
  }

  th, td {
    border: 1px solid #dee2e6;
    padding: 10px 12px;
    text-align: center;
    color: #000;
    vertical-align: top;
  }

  thead { background: #e9f6ef; color: #000; }
  tbody tr:hover { background: #f1f8f4; }

  .status-circle {
    width:16px; height:16px;
    border-radius:50%;
    display:inline-block;
  }
  .status-red { background:#e53935; }
  .status-yellow { background:#ffeb3b; }
  .status-green { background:#43a047; }
  .status-black { background:#000; }

  .badge {
    font-size:0.8rem;
    padding:6px 10px;
    border-radius:6px;
    color:#000;
  }

  .btn-approve, .btn-delete {
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s ease;
    color: #fff;
  }

  .btn-approve { background: #198754; }
  .btn-approve:hover { background: #157347; transform: scale(1.05); }

  .btn-delete { background: #dc3545; margin-left: 4px; }
  .btn-delete:hover { background: #b02a37; transform: scale(1.05); }

  /* === DETAIL BUTTON === */
  .btn-detail {
    background: none;
    border: none;
    color: #198754; /* hijau utama */
    font-size: 13px;
    margin-top: 5px;
    cursor: pointer;
    text-decoration: underline;
    transition: color 0.3s ease, transform 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  .btn-detail i {
    color: #198754;
    transition: color 0.3s ease, transform 0.2s ease;
  }

  .btn-detail:hover {
    color: #145c35;
    transform: scale(1.03);
  }

  .btn-detail:hover i {
    color: #145c35;
    transform: scale(1.2);
  }

  /* === DETAIL DROPDOWN === */
  .detail-content {
    display: none;
    text-align: left;
    padding: 12px 15px;
    background: #f8f9fa;
    border-left: 3px solid #198754;
    font-size: 14px;
    color: #333;
    margin-top: 6px;
    border-radius: 6px;
    overflow: hidden;
    opacity: 0;
    max-height: 0;
    transition: all 0.4s ease;
  }

  .detail-content.show {
    display: block;
    opacity: 1;
    max-height: 200px;
    animation: fadeSlideDown 0.4s ease forwards;
  }

  @keyframes fadeSlideDown {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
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
  }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- === SIDEBAR === -->
<div class="sidebar">
  <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent">
  <nav>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=laporan" class="active">📋 Laporan Masuk</a>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=request">🩸 Request Cek Darah</a>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=hasil">📊 Hasil Cek Darah</a>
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
    <h5 class="mb-3">DASHBOARD PELAPORAN PASIEN IGD</h5>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Pasien</th>
          <th>Umur</th>
          <th>Kondisi</th>
          <th>Tanggal Lapor</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($daftarPasien)): ?>
          <?php $no=1; foreach ($daftarPasien as $p): ?>
            <tr>
              <td><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>

              <!-- NAMA PASIEN + DETAIL BUTTON -->
              <td style="text-align:left;">
                <strong><?= htmlspecialchars($p['nama_pasien']) ?></strong><br>
                <button class="btn-detail" onclick="toggleDetail(<?= $p['id_pasien'] ?>)">
                  <i class="fa-solid fa-eye"></i> Lihat Detail
                </button>
                <div id="detail-<?= $p['id_pasien'] ?>" class="detail-content">
                  <strong>Deskripsi Pasien:</strong><br>
                  <?= nl2br(htmlspecialchars($p['deskripsi'] ?? 'Tidak ada deskripsi laporan.')) ?>
                </div>
              </td>

              <td><?= htmlspecialchars($p['umur']) ?></td>

              <td>
                <?php
                  $warna = strtolower($p['kondisi']);
                  $class = match($warna) {
                    'merah' => 'status-red',
                    'kuning' => 'status-yellow',
                    'hijau' => 'status-green',
                    'hitam' => 'status-black',
                    default => ''
                  };
                ?>
                <span class="status-circle <?= $class ?>" title="<?= $p['kondisi'] ?>"></span>
              </td>

              <td><?= date('d-m-Y', strtotime($p['tanggal_lapor'])) ?></td>

              <td>
                <?php
                  $status = $p['status'] ?? 'Waiting';
                  if ($status === 'Approved') {
                    echo "<span class='badge bg-success text-white'>Approved</span>";
                  } else {
                    echo "<span class='badge bg-warning text-dark'>Waiting</span>";
                  }
                ?>
              </td>

              <td>
                <?php if ($p['status'] !== 'Approved'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/Dashboard/approvePasien" style="display:inline;">
                    <input type="hidden" name="approve_id" value="<?= $p['id_pasien'] ?>">
                    <button type="submit" class="btn-approve">
                      <i class="fa-solid fa-check"></i> Approve
                    </button>
                  </form>
                <?php endif; ?>
                <form method="POST" action="<?= BASE_URL ?>/Dashboard/deletePasien" style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                  <input type="hidden" name="delete_id" value="<?= $p['id_pasien'] ?>">
                  <button type="submit" class="btn-delete">
                    <i class="fa-solid fa-trash"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted">Belum ada data pasien.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<script>
  function toggleDetail(id) {
    const detailBox = document.getElementById('detail-' + id);
    detailBox.classList.toggle('show');

    // Ganti teks tombol dan ikon
    const btn = detailBox.previousElementSibling;
    if (btn && btn.classList.contains('btn-detail')) {
      if (detailBox.classList.contains('show')) {
        btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i> Sembunyikan Detail';
      } else {
        btn.innerHTML = '<i class="fa-solid fa-eye"></i> Lihat Detail';
      }
    }
  }
</script>