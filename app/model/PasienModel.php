<?php
class PasienModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /* ============================================================
       ?? AMBIL SEMUA DATA UNTUK DASHBOARD DOKTER
       (sekarang dari tabel laporan_masuk supaya pesan WA muncul)
    ============================================================ */
    public function getAll() {
        $this->db->query("
            SELECT 
                id_laporan AS id_pasien,
                nama_pasien,
                jenis_kelamin,
                umur AS umur,
                keluhan AS deskripsi,
                status,
                created_at AS tanggal_lapor,
		IFNULL(kondisi, 'hijau') AS kondisi
            FROM laporan_masuk
            ORDER BY id_laporan DESC
        ");
        return $this->db->resultSet();
    }

    /* ============================================================
       ?? AMBIL SEMUA PASIEN (untuk fitur lama, jika masih dibutuhkan)
    ============================================================ */
    public function getAllPasien() {
        $this->db->query("SELECT * FROM pasien ORDER BY id_pasien DESC");
        return $this->db->resultSet();
    }

    /* ============================================================
       ?? AMBIL PASIEN BERDASARKAN ID
    ============================================================ */
    public function getPasienById($id) {
        $this->db->query("SELECT * FROM pasien WHERE id_pasien = :id LIMIT 1");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /* ============================================================
       ?? AMBIL PASIEN BERDASARKAN NAMA
    ============================================================ */
    public function getPasienByNama($nama) {
        $this->db->query("SELECT * FROM pasien WHERE nama_pasien = :nama LIMIT 1");
        $this->db->bind(':nama', $nama);
        return $this->db->single();
    }

    /* ============================================================
       ?? UPDATE STATUS LAPORAN / PASIEN
    ============================================================ */
    public function updateStatus($id, $status) {
        $this->db->query("UPDATE laporan_masuk SET status = :status WHERE id_laporan = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /* ============================================================
       ?? HAPUS LAPORAN PASIEN
    ============================================================ */
    public function delete($id) {
        $this->db->query("DELETE FROM laporan_masuk WHERE id_laporan = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /* ============================================================
       ?? TAMBAH LAPORAN MANUAL (opsional)
    ============================================================ */
    public function tambahLaporanMasuk($data) {
        $this->db->query("
            INSERT INTO laporan_masuk (nama_pasien, jenis_kelamin, umur, keluhan, status)
            VALUES (:nama_pasien, :jenis_kelamin, :umur, :keluhan, :status)
        ");
        $this->db->bind(':nama_pasien', $data['nama_pasien']);
        $this->db->bind(':jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind(':umur', $data['umur']);
        $this->db->bind(':keluhan', $data['keluhan']);
        $this->db->bind(':status', $data['status']);
        return $this->db->execute();
    }

    /* ============================================================
       ?? FITUR AUTOCOMPLETE NAMA PASIEN
    ============================================================ */
    public function searchPatients($keyword) {
        $this->db->query("
            SELECT nama_pasien 
            FROM laporan_masuk
            WHERE nama_pasien LIKE :keyword 
            ORDER BY nama_pasien ASC 
            LIMIT 10
        ");
        $this->db->bind(':keyword', "%$keyword%");
        return $this->db->resultSet();
    }

    public function searchPatientsDetail($keyword) {
        $this->db->query("
            SELECT 
                id_laporan AS id_pasien,
                nama_pasien,
                IFNULL(jenis_kelamin, '-') AS jenis_kelamin,
                IFNULL(umur, 0) AS umur,  /* Pastikan umur disertakan */
                IFNULL(status, 'Tidak Diketahui') AS status  /* Pastikan status disertakan */
            FROM laporan_masuk
            WHERE nama_pasien LIKE :keyword AND status = 'Approved'  /* Menambahkan filter status */
            ORDER BY nama_pasien ASC
            LIMIT 10
        ");
        $this->db->bind(':keyword', "%$keyword%");
        return $this->db->resultSet();
    }

}
