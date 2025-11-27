<?php

// ReportModel.php
class ReportModel extends Model {

    // Fungsi untuk menyimpan laporan pasien
    public function saveReport($nama_pasien, $umur, $jenis_kelamin, $keluhan) {
        if ($umur === '' || $umur === null) {
            $umur = 0;  // Ganti dengan nilai default jika 'umur' tidak ada
        }

        $conn = $this->db; // Mengambil koneksi database

        // Query untuk menyimpan data laporan ke tabel laporan_masuk
        $query = "INSERT INTO laporan_masuk (nama_pasien, umur, jenis_kelamin, keluhan) 
                VALUES (?, ?, ?, ?)";

        // Persiapkan statement
        if ($stmt = $conn->prepare($query)) {
            // Bind parameter ke statement
            $stmt->bind_param("siss", $nama_pasien, $umur, $jenis_kelamin, $keluhan);

            // Eksekusi statement
            if ($stmt->execute()) {
                return true; // Jika berhasil
            } else {
                error_log("Failed to execute query: " . $stmt->error);
            }
        } else {
            error_log("Failed to prepare query: " . $conn->error);
        }

        return false; // Jika gagal
    }

}

?>
