<?php
class HasilLabModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /**
     * Ambil semua hasil pemeriksaan (urut dari terbaru)
     * Menyertakan data permintaan agar dokter dapat melihat hubungan pemeriksaan ↔ permintaan
     */
    public function getAllHasil() {
        $query = "SELECT h.*, p.umur AS umur, p.deskripsi AS jenis_permintaan
                  FROM hasil_lab h
                  LEFT JOIN permintaan_lab p ON h.id_permintaan = p.id_permintaan
                  ORDER BY h.id_hasil DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    /**newupdate */
    public function getHasilByMonth($bulan, $tahun)
    {
        $query = "SELECT h.*, p.umur 
                    FROM hasil_lab h
                    LEFT JOIN permintaan_lab p ON h.id_permintaan = p.id_permintaan
                    WHERE MONTH(h.tanggal) = :bulan
                    AND YEAR(h.tanggal) = :tahun
                    ORDER BY h.id_hasil DESC
                    ";

        $this->db->query($query);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);

        return $this->db->resultSet();
    }


    /**
     * Ambil satu hasil berdasarkan ID hasil
     */
    public function getHasilById($id) {
        $query = "SELECT h.*, p.umur AS umur, p.deskripsi AS jenis_permintaan
                  FROM hasil_lab h
                  LEFT JOIN permintaan_lab p ON h.id_permintaan = p.id_permintaan
                  WHERE h.id_hasil = :id LIMIT 1";
        $this->db->query($query);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Tambah hasil pemeriksaan baru
     * Sekaligus menautkan ke permintaan dokter
     */
    public function tambahHasil($data) {
        $this->db->query("
            INSERT INTO hasil_lab 
            (id_permintaan, nama_pasien, umur, jenis_pemeriksaan, hasil, diagnosis, status, jam_pengambilan, jam_selesai, pemeriksa_lab)
            VALUES 
            (:id_permintaan, :nama_pasien, :umur, :jenis_pemeriksaan, :hasil, :diagnosis, :status, :jam_pengambilan, :jam_selesai, :pemeriksa_lab)
        ");


        $this->db->bind(':id_permintaan', $data['id_permintaan']);
        $this->db->bind(':nama_pasien', $data['nama_pasien']);
        $this->db->bind(':umur', $data['umur']);
        $this->db->bind(':jenis_pemeriksaan', $data['jenis_pemeriksaan']);
        $this->db->bind(':hasil', $data['hasil']);
        $this->db->bind(':diagnosis', $data['diagnosis']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':jam_pengambilan', $data['jam_pengambilan']);
        $this->db->bind(':jam_selesai', $data['jam_selesai']);
        $this->db->bind(':pemeriksa_lab', $data['pemeriksa_lab']);


        return $this->db->execute();
    }


    /**
     * Update hasil pemeriksaan berdasarkan ID hasil
     */
    public function updateHasil($data) {
        $query = "UPDATE hasil_lab 
                  SET nama_pasien = :nama_pasien,
                      umur = :umur,
                      jenis_pemeriksaan = :jenis_pemeriksaan,
                      hasil = :hasil,
                      diagnosis = :diagnosis,
                      status = :status
                  WHERE id_hasil = :id_hasil";
        $this->db->query($query);
        $this->db->bind(':id_hasil', $data['id_hasil']);
        $this->db->bind(':nama_pasien', $data['nama_pasien']);
        $this->db->bind(':umur', $data['umur']);
        $this->db->bind(':jenis_pemeriksaan', $data['jenis_pemeriksaan']);
        $this->db->bind(':hasil', $data['hasil']);
        $this->db->bind(':diagnosis', $data['diagnosis']);
        $this->db->bind(':status', $data['status']);
        return $this->db->execute();
    }

    /**
     * Hapus hasil pemeriksaan berdasarkan ID
     */
    public function deleteHasil($id) {
        $this->db->query("DELETE FROM hasil_lab WHERE id_hasil = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Ambil hasil berdasarkan ID permintaan
     * Berguna untuk menampilkan hasil lab spesifik milik dokter
     */
    public function getHasilByPermintaan($id_permintaan) {
        $this->db->query("SELECT * FROM hasil_lab WHERE id_permintaan = :id_permintaan LIMIT 1");
        $this->db->bind(':id_permintaan', $id_permintaan);
        return $this->db->single();
    }
}