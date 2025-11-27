<?php
$title = $title ?? 'Edit Hasil Pemeriksaan';
include __DIR__.'/../template/header.php';
?>
<style>
body{background:#f8f9fa;font-family:'Poppins',sans-serif;}
.card{background:#fff;width:600px;margin:50px auto;padding:30px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.08);}
h4{text-align:center;color:#0f5132;margin-bottom:20px;}
label{font-weight:bold;margin-top:10px;display:block;}
input,textarea,select{width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;margin-top:5px;}
textarea{resize:none;height:100px;}
.btn-green{background:#198754;color:#fff;padding:10px 20px;border:none;border-radius:8px;margin-top:15px;cursor:pointer;width:100%;}
.btn-green:hover{background:#157347;}
</style>

<div class="card">
  <h4>Edit Hasil Pemeriksaan</h4>
  <form method="POST" action="<?= BASE_URL ?>/Dashboard/updateHasil">
    <input type="hidden" name="id_hasil" value="<?= htmlspecialchars($hasil['id_hasil']) ?>">
    <label>Nama Pasien</label>
    <input type="text" name="nama_pasien" value="<?= htmlspecialchars($hasil['nama_pasien']) ?>" required>
    <label>Usia</label>
    <input type="number" name="usia" value="<?= htmlspecialchars($hasil['usia']) ?>" required>
    <label>Jenis Pemeriksaan</label>
    <input type="text" name="jenis_pemeriksaan" value="<?= htmlspecialchars($hasil['jenis_pemeriksaan']) ?>" required>
    <label>Hasil Pemeriksaan</label>
    <textarea name="hasil" required><?= htmlspecialchars($hasil['hasil']) ?></textarea>
    <label>Kesan / Diagnosis</label>
    <textarea name="diagnosis" required><?= htmlspecialchars($hasil['diagnosis']) ?></textarea>
    <label>Status</label>
    <select name="status" required>
      <option value="Selesai" <?= ($hasil['status']=='Selesai')?'selected':'' ?>>Selesai</option>
      <option value="Ditunda" <?= ($hasil['status']=='Ditunda')?'selected':'' ?>>Ditunda</option>
    </select>
    <button type="submit" class="btn-green">Simpan Perubahan</button>
  </form>
</div>

<?php include __DIR__.'/../template/footer.php'; ?>