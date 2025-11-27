<?php
$title = $title ?? 'Beranda RS Advent';
include __DIR__.'/../template/header.php';
?>

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  html, body {
    height: 100%;
    font-family: 'Poppins', sans-serif;
  }

  /* ?? Hero Section */
  .hero {
    position: relative;
    height: 100vh; /* agar background tampil penuh di semua device */
    background: url('<?= BASE_URL ?>/assets/image/rsadvent.jpg') center/cover no-repeat;
    display: flex;
    flex-direction: column; /* susunan vertikal */
    justify-content: center;
    align-items: center;
    text-align: center;
  }

  /* ?? Overlay hijau gradasi lembut � konsisten dengan halaman login */
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
      to bottom,
      rgba(0, 100, 0, 0.45) 0%,   /* lebih gelap di atas */
      rgba(0, 120, 0, 0.30) 50%,  /* lembut di tengah */
      rgba(0, 150, 0, 0.25) 100%  /* terang di bawah */
    );
    z-index: 0;
  }

  .hero > .content {
    position: relative;
    color: #fff;
    padding: 24px;
    z-index: 1;
  }

  /* Logo */
  .logo {
    width: 200px;
    margin-bottom: 12px;
  }

  /* Teks heading dan subteks (gaya tulisan asli) */
  h1 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 10px;
  }

  p {
    font-size: 15px;
    margin-bottom: 25px;
  }

  /* Tombol custom kuning */
  .btn-custom {
    background: #ffeb3b;
    color: #000;
    font-weight: 700;
    border: none;
    border-radius: 30px;
    padding: 12px 22px;
    transition: all 0.3s ease;
    text-decoration: none; /* ? menghapus garis bawah */
    display: inline-block;
  }

  .btn-custom:hover {
    background: #fbc02d;
    transform: scale(1.03);
    text-decoration: none; /* pastikan hover juga tanpa garis bawah */
  }

  footer {
    margin-top: 50px;
    color: #fff;
    opacity: .9;
    font-size: 13px;
  }

  /* Responsif ringan */
  @media (max-width: 768px) {
    .logo { width: 160px; }
    h1 { font-size: 20px; }
    p { font-size: 14px; }
    footer { font-size: 12px; }
  }
</style>

<section class="hero">
  <div class="content">
    <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent" class="logo">
    <h1 class="mb-1">DASHBOARD PELAPORAN PASIEN IGD</h1>
    <p class="mb-4">Login as</p>

    <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
      <a class="btn btn-custom" href="<?= BASE_URL ?>/login/dokter">Dokter</a>
      <a class="btn btn-custom" href="<?= BASE_URL ?>/login/lab">Laboratorium</a>
      <a class="btn btn-custom" href="<?= BASE_URL ?>/login/nakes">Nakes</a>
      <a class="btn btn-custom" href="<?= BASE_URL ?>/login/admin">Admin</a>
    </div>

    <footer>© Universitas Klabat 2025 | Sistem Pelaporan IGD</footer>
  </div>
</section>

<?php include __DIR__.'/../template/footer.php'; ?>