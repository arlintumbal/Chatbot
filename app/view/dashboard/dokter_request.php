<?php
$title = $title ?? 'Request Cek Darah';
include __DIR__.'/../template/header.php';
?>

<style>
  body {
    background: #f8f9fa;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    color: #000; /* semua teks jadi hitam */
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
    display: block; color: #fff; text-decoration: none;
    padding: 10px; margin: 6px 0;
    border-radius: 8px; text-align: left;
    transition: 0.3s; width: 100%;
  }

  .sidebar nav a.active,
  .sidebar nav a:hover { background: #198754; }

  /* === MAIN AREA === */
  main {
    margin-left:230px;
    min-height:100vh;
    display:flex;
    flex-direction:column;
  }

  /* === HEADER === */
  .app-header {
    background:#fff;
    border-bottom:1px solid #ddd;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
  }

  .app-header strong {
    color:#000;
    margin-left:10px;
  }

  .logout-icon {
    color:#0f5132;
    font-size:20px;
    transition:0.3s ease;
  }

  .logout-icon:hover {
    color:#198754;
    transform:scale(1.2);
  }

  /* === CONTENT === */
  .content-area {
    flex-grow: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
    color: #000;
  }

  .form-card {
    background: #fff;
    width: 600px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    padding: 30px 40px;
    color: #000;
  }

  .form-card h5 {
    text-align: center;
    color: #000;
    margin-bottom: 25px;
    font-weight: 600;
  }

  label { font-weight: 600; margin-top: 10px; color:#000; }

  input, select, textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 5px;
    font-size: 15px;
    color:#000;
  }

  input[readonly] { background-color: #e9ecef; }
  textarea { resize: none; height: 100px; }

  .btn-success {
    background: #198754;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    color: #fff;
    font-weight: bold;
    display: block;
    margin: 25px auto 0 auto;
    cursor: pointer;
  }

  .btn-success:hover { background: #157347; }

  /* === AUTOCOMPLETE === */
  .list-group {
    position: absolute;
    width: 100%;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    z-index: 10;
    margin-top: 2px;
  }

  .list-group-item {
    padding: 8px 12px;
    cursor: pointer;
    color: #000;
  }

  .list-group-item:hover { background: #e9f7ef; }

  @media(max-width:768px){
    .sidebar{
      position:relative;
      width:100%;
      height:auto;
      flex-direction:row;
      justify-content:space-around;
    }
    main{margin-left:0;}
    .content-area{padding:20px;}
  }

  /* css check box */
  .checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 5px;
  }

  .checkbox-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    cursor: pointer;
    color: #000;
  }

  .checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #198754;
  }

</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- === SIDEBAR === -->
<div class="sidebar">
  <img src="<?= BASE_URL ?>/assets/image/logo_rs.png" alt="RS Advent">
  <nav>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=laporan">📋 Laporan Masuk</a>
    <a href="<?= BASE_URL ?>/Dashboard/dokter?page=request" class="active">🩸 Request Cek Darah</a>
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
    <div class="form-card" id="formRequest">
      <h5>FORM REQUEST CEK DARAH</h5>

      <form id="cekDarahForm" method="POST" action="<?= BASE_URL ?>/Dashboard/kirimPermintaan">
        <div class="mb-3 position-relative">
          <label>Nama Pasien</label>
          <input type="hidden" id="id_pasien" name="id_pasien"> <!-- untuk menyimpan ID pasien -->

          <input type="text" id="nama_pasien" name="nama_pasien" placeholder="Ketik nama pasien..." autocomplete="off" required>
          <ul id="suggestions" class="list-group"></ul>

          <label>Jenis Kelamin</label>
          <input type="text" id="jenis_kelamin" name="jenis_kelamin" readonly>

          <label>Umur</label>
          <input type="number" id="umur" name="umur" readonly>
        </div>


        <label style="margin-top: 15px;">Jenis Pemeriksaan Darah</label>
        <!-- Check box -->
        <div class="checkbox-group">
          <label class="checkbox-item">
            <input type="checkbox" name="jenis_cek[]" value="Hemoglobin"> Hemoglobin
          </label>

          <label class="checkbox-item">
            <input type="checkbox" name="jenis_cek[]" value="Leukosit"> Leukosit
          </label>

          <label class="checkbox-item">
            <input type="checkbox" name="jenis_cek[]" value="Trombosit"> Trombosit
          </label>

          <label class="checkbox-item">
            <input type="checkbox" name="jenis_cek[]" value="Gula Darah"> Gula Darah
          </label>

          <label class="checkbox-item">
            <input type="checkbox" name="jenis_cek[]" value="Kolesterol"> Kolesterol
          </label>
        </div>


        <label>Catatan Tambahan</label>
        <textarea name="catatan" placeholder="Tambahkan catatan tambahan..."></textarea>

        <button type="submit" class="btn-success">Kirim Permintaan</button>
      </form>
    </div>
  </div>
</main>

<script>console.log("BASE_URL:", "<?= BASE_URL ?>");</script>
<script>
console.log("Script dokter_request aktif");

// === AUTOCOMPLETE DARI LAPORAN MASUK ===
const inputNama = document.getElementById('nama_pasien');
const suggestions = document.getElementById('suggestions');

inputNama.addEventListener('keyup', function() {
  const q = this.value.trim();
  suggestions.innerHTML = '';  // Kosongkan suggestion saat mengetik
  if (q.length < 1) return;  // Jika input kurang dari 1 karakter, hentikan

  // Ambil data pasien dari server
  fetch(`<?= BASE_URL ?>/Dashboard/getPatients?q=${encodeURIComponent(q)}`, {
    credentials: "include",  // Menjaga sesi
    headers: {
      "Accept": "application/json"  // Memastikan response dalam format JSON
    }
  })
  .then(async res => {
    const text = await res.text();
    try {
      const data = JSON.parse(text);  // Parse data JSON
      console.log("Data pasien dari server:", data); // Debugging data yang diterima
      suggestions.innerHTML = '';  // Kosongkan saran sebelumnya

      // Jika data valid dan ada hasil
      if (Array.isArray(data) && data.length > 0) {
        data.forEach(item => {
          const li = document.createElement('li');
          li.className = 'list-group-item';
          li.textContent = `${item.nama_pasien} (${item.jenis_kelamin}, ${item.umur} th)`;  // Tampilkan nama, jenis kelamin, dan umur
          
          // Aksi ketika item autocomplete dipilih
          li.onclick = () => {
            inputNama.value = item.nama_pasien;  // Isi input nama
            const idPasien = item.id_pasien || '';  // Pastikan id_pasien ada, jika tidak set kosong
            const jenisKelamin = item.jenis_kelamin || '';  // Pastikan jenis_kelamin ada
            const umur = item.umur || '';  // Pastikan usia ada, jika tidak set kosong

            document.getElementById('id_pasien').value = idPasien;  // Set ID pasien
            document.getElementById('jenis_kelamin').value = jenisKelamin;  // Set jenis kelamin
            document.getElementById('umur').value = umur;  // Set usia
            
            suggestions.innerHTML = '';  // Hapus saran setelah memilih
          };


          suggestions.appendChild(li);  // Tambahkan item ke list
        });
      }
    } catch (e) {
      console.warn("Response bukan JSON:", text);  // Log error jika response tidak valid
    }
  })
  .catch(err => console.error("Error pada fetch:", err));  // Log error pada fetch
});




// === KIRIM FORM ===
document.getElementById("cekDarahForm").addEventListener("submit", function(e) {
    const idPasien = document.getElementById("id_pasien").value;

    if (!idPasien || idPasien.trim() === "") {
        alert("Silakan pilih pasien dari daftar autocomplete!");
        e.preventDefault();
        return;
    }
});

</script>
