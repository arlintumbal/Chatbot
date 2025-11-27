<?php
class PermintaanModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Ambil semua permintaan untuk tabel laboratorium
    public function getAllPermintaan() {
        $this->db->query("
            SELECT pl.*, p.nama_pasien AS nama_pasien_db
            FROM permintaan_lab pl
            LEFT JOIN pasien p ON pl.id_pasien = p.id_pasien
            ORDER BY pl.id_permintaan DESC
        ");
        return $this->db->resultSet();
    }

    // Ambil data detail permintaan berdasarkan ID
    public function getPermintaanById($id) {
        $this->db->query("
            SELECT pl.*, p.nama_pasien AS nama_pasien_db
            FROM permintaan_lab pl
            LEFT JOIN pasien p ON pl.id_pasien = p.id_pasien
            WHERE pl.id_permintaan = :id
            LIMIT 1
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getVerifiedResults() {
        $this->db->query("
            SELECT pl.*, p.nama_pasien AS nama_pasien_db, p.umur
            FROM permintaan_lab pl
            LEFT JOIN pasien p ON pl.id_pasien = p.id_pasien
            WHERE pl.status = 'Verified'
            ORDER BY pl.tanggal DESC
        ");
        return $this->db->resultSet();
    }

    // Tambah data permintaan dari form dokter
    public function tambahPermintaan($data) {
        try {
            $logPath = "/var/www/html/dashboardrsamanado/app/logs/debug.log";
            error_log("=== [DEBUG] tambahPermintaan() dipanggil ===\n", 3, $logPath);

            // jenis_cek sudah berupa STRING dari controller
            $deskripsi = "Tes: " . ($data['jenis_cek'] ?? '-');

            if (!empty($data['catatan'])) {
                $deskripsi .= ". Catatan: " . trim($data['catatan']);
            }

            // jika nama pasien kosong → ambil dari laporan
            if (empty($data['nama_pasien']) && !empty($data['id_pasien'])) {
                $this->db->query("SELECT nama_pasien FROM laporan_masuk WHERE id_laporan = :id");
                $this->db->bind(':id', $data['id_pasien']);
                $pasien = $this->db->single();
                $data['nama_pasien'] = $pasien['nama_pasien'] ?? '-';
            }

            $this->db->query("
                INSERT INTO permintaan_lab (id_pasien, nama_pasien, jenis_kelamin, umur, tanggal, status, deskripsi)
                VALUES (:id_pasien, :nama_pasien, :jk, :umur, NOW(), 'Waiting', :deskripsi)
            ");

            $this->db->bind(':id_pasien', $data['id_pasien'] ?: null);
            $this->db->bind(':nama_pasien', $data['nama_pasien']);
            $this->db->bind(':jk', $data['jenis_kelamin'] ?? '-');
            $this->db->bind(':umur', $data['umur'] ?? 0);
            $this->db->bind(':deskripsi', $deskripsi);

            $this->db->execute();

            error_log("[OK] Insert berhasil untuk pasien {$data['nama_pasien']}\n", 3, $logPath);
        } catch (Exception $e) {
            error_log("[ERROR] Gagal insert: " . $e->getMessage() . "\n", 3, $logPath);
        }
    }


    public function updateStatus($id, $status) {
        $this->db->query("UPDATE permintaan_lab SET status = :status WHERE id_permintaan = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    // yang baru di tambahkan
    public function getPermintaanByMonth($bulan, $tahun)
    {
        $query = "SELECT * FROM permintaan_lab 
                WHERE MONTH(tanggal) = :bulan 
                AND YEAR(tanggal) = :tahun
                ORDER BY id_permintaan DESC";

        $this->db->query($query);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);
        return $this->db->resultSet();
    }

}
