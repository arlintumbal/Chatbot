<?php
class PasienController extends Controller {
    public function search() {
        header('Content-Type: application/json');
        $nama = $_GET['nama'] ?? '';

        if ($nama === '') {
            echo json_encode([]);
            exit;
        }

        $pasien = $this->model('PasienModel')->getPasienByNama($nama);
        echo json_encode($pasien);
    }

    // Ambil detail pasien (untuk auto-fill)
    public function getByName() {
        header('Content-Type: application/json');
        $nama = $_GET['nama'] ?? '';
        $pasienModel = $this->model('PasienModel');
        $pasien = $pasienModel->getPasienByName($nama);
        echo json_encode($pasien);
    }
}
