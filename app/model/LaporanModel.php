<?php
class LaporanModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /* ============================================================
       Ambil semua data laporan masuk (untuk halaman dokter)
    ============================================================ */
    public function getAllLaporan() {
        $this->db->query("SELECT * FROM laporan_masuk ORDER BY id_laporan DESC");
        return $this->db->resultSet();
    }

    /* ============================================================
       Autocomplete pasien untuk form permintaan cek darah
       -> hanya pasien Approved, urut laporan terbaru per nama
       -> hindari konflik DISTINCT vs ORDER BY
    ============================================================ */
    public function searchLaporan($keyword) {
    	$this->db->query("
            SELECT
            	MAX(id_laporan) AS id_laporan,
            	id_pasien,
            	nama_pasien,
            	IFNULL(jenis_kelamin, '-') AS jenis_kelamin,
            	IFNULL(usia, 0) AS usia
       	    FROM laporan_masuk
            WHERE status = 'Approved'
              AND LOWER(nama_pasien) LIKE LOWER(:keyword)
            GROUP BY id_pasien, nama_pasien, jenis_kelamin, usia
            ORDER BY MAX(id_laporan) DESC
            LIMIT 10
   	");
    	$this->db->bind(':keyword', "%{$keyword}%");
    	return $this->db->resultSet();
     }
}

