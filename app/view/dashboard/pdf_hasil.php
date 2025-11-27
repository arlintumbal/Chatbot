<?php
$hasil = $data['hasil_array'];
$diagnosis = $data['diagnosis_array'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: 'Times New Roman', serif;
            font-size: 12px;
        }

        .header { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td, th { border: 1px solid #000; padding: 6px; }
        .title { text-align:center; font-weight:bold; font-size:16px; margin-top:10px; }
        .footer { margin-top:40px; text-align:right; }
    </style>

</head>

<body>

<div class="header">
    <img src="<?= $logo_base64 ?>" width="120">
    <h3>RUMAH SAKIT ADVENT MANADO</h3>
    <p>FV83+CFC, Jl. 14 Februari No.1, Teling Atas, Kec. Wanea, Kota Manado, Sulawesi Utara 95117</p>
</div>

<hr>

<div class="title">SURAT KETERANGAN<br>HASIL PEMERIKSAAN LABORATORIUM</div>

<table>
    <tr><td>Nama Pasien</td><td><?= $data['nama_pasien'] ?></td></tr>
    <tr><td>Umur</td><td><?= $data['umur'] ?> tahun</td></tr>
    <tr><td>Jenis Pemeriksaan</td><td><?= $data['jenis_pemeriksaan'] ?></td></tr>
    <tr><td>Status</td><td><?= $data['status'] ?></td></tr>
    <tr>
        <td>Tanggal Pemeriksaan</td>
        <td><?= $data['tanggal'] ?? $data['created_at'] ?? date('Y-m-d') ?></td>
    </tr>

    <tr>
        <td>Jam Pengambilan Darah</td>
        <td><?= $data['jam_pengambilan'] ?? '-' ?></td>
    </tr>

    <tr>
        <td>Jam Selesai Pemeriksaan</td>
        <td><?= $data['jam_selesai'] ?? '-' ?></td>
    </tr>


</table>


<br>

<table>
    <tr>
        <th>Parameter</th>
        <th>Hasil Pemeriksaan</th>
        <th>Kesan / Diagnosis</th>
    </tr>

    <?php foreach ($hasil as $param => $value): ?>
        <tr>
            <td><?= $param ?></td>
            <td><?= $value ?></td>
            <td><?= $diagnosis[$param] ?? '-' ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="footer">
    Manado, <?= date("d F Y") ?><br><br><br>
    <strong><?= htmlspecialchars($data['nama_pemeriksa']) ?></strong><br>
    <span><?= ($data['nama_pemeriksa'] == 'Petugas Laboratorium' ? '' : 'Petugas Laboratorium') ?></span>
</div>

</body>
</html>
