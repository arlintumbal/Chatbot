<?php
error_log("\n=== [DEBUG] kirimPermintaan POST ===\n", 3, "/var/www/html/dashboardrsamanado/app/logs/debug.log");
error_log(print_r($_POST, true), 3, "/var/www/html/dashboardrsamanado/app/logs/debug.log");

class DashboardController extends Controller {

    // === DEFAULT ROUTE HANDLER ===
    public function index() {
        // redirect role masing–masing
        if (!isset($_SESSION['role'])) {
            return $this->redirect('Login');
        }

        if ($_SESSION['role'] === 'dokter') {
            return $this->redirect('Dashboard/dokter?page=laporan');
        }

        if ($_SESSION['role'] === 'lab') {
            return $this->redirect('Dashboard/lab?page=permintaan');
        }

        if ($_SESSION['role'] === 'nakes') {
            return $this->redirect('Dashboard/nakes?page=form laporan');
        }

        // fallback
        return $this->redirect('Login');
    }


    /* ============================================================
      Nakes
    ============================================================ */
    public function nakes() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'nakes') {
            return $this->redirect('Login/nakes');
        }

        $data = [
            'title' => 'Dashboard Nakes',
            'message' => 'Selamat datang di Dashboard Nakes, silakan isi laporan pasien.',
            'nama' => $_SESSION['nakes_nama'] ?? ''   // <-- FIX DISINI
        ];

        return $this->view('dashboard/nakes_form', $data);
    }


    public function submitReport() {
    // Pastikan pengguna sudah login dan memiliki role 'nakes'
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'nakes') {
            return $this->redirect('Login/nakes');
        }

        // Proses pengiriman form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_pasien = $_POST['nama_pasien'];
            $umur = $_POST['umur'];  // Pastikan data dikirimkan dengan benar
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $keluhan = $_POST['keluhan'];

            // Simpan ke database
            $reportModel = $this->model('ReportModel');
            $reportModel->saveReport($nama_pasien, $umur, $jenis_kelamin, $keluhan);

            // Set pemberitahuan berhasil
            $_SESSION['flash_message'] = 'Laporan pasien berhasil dikirim!';

            // Redirect kembali ke halaman form setelah laporan dikirim
            return $this->redirect('Dashboard/nakes?success=1');
        }
    }




    /* ============================================================
       DASHBOARD DOKTER
    ============================================================ */
    public function dokter() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
            return $this->redirect('Login/dokter');
        }

        $page  = $_GET['page'] ?? 'laporan';
        $title = 'Dashboard Dokter';

        $pasienModel  = $this->model('PasienModel');
        $hasilModel   = $this->model('HasilLabModel');

        $daftarPasien = $pasienModel->getAllPasien();
        $hasil        = $hasilModel->getAllHasil();

        switch ($page) {
            case 'request':
                $view = 'dashboard/dokter_request';

                // ambil semua nama pasien untuk autocomplete
                $daftarPasien = $pasienModel->getAllPasien(); 
                $nama = $_SESSION['dokter_nama'];
                $data = compact('title', 'page', 'daftarPasien', 'nama');
                break;

            
            case 'hasil':  //baru di update
                $view = 'dashboard/dokter_hasil';
                $nama = $_SESSION['dokter_nama'];

                // Tentukan bulan & tahun
                $bulan = $_GET['bulan'] ?? date('m');
                $tahun = $_GET['tahun'] ?? date('Y');

                // Ambil data hasil pemeriksaan per bulan
                $hasil = $hasilModel->getHasilByMonth($bulan, $tahun);

                // Hitung bulan sebelumnya & berikutnya
                $prevMonth = $bulan - 1;
                $prevYear  = $tahun;
                $nextMonth = $bulan + 1;
                $nextYear  = $tahun;

                if ($prevMonth == 0) { $prevMonth = 12; $prevYear--; }
                if ($nextMonth == 13) { $nextMonth = 1; $nextYear++; }

                $data = compact(
                    'title', 'page',
                    'hasil', 'bulan', 'tahun',
                    'prevMonth', 'prevYear',
                    'nextMonth', 'nextYear',
                    'nama'
                );
                break;


            default:
                $view = 'dashboard/dokter';
                $nama = $_SESSION['dokter_nama'];
                $data = compact('title', 'page', 'daftarPasien', 'nama');
                break;
        }

        return $this->view($view, $data);
    }

    public function cetakHasil($id)
    {
        $hasilModel = $this->model('HasilLabModel');
        $data = $hasilModel->getHasilById($id);

        if (!$data) {
            die("Data tidak ditemukan");
        }

        $data['hasil_array'] = json_decode($data['hasil'], true);
        $data['diagnosis_array'] = json_decode($data['diagnosis'], true);
        $data['nama_pemeriksa'] = $data['pemeriksa_lab'] ?? 'Petugas Laboratorium';

        // ==== FIX LOGO TIDAK MUNCUL DI PDF (BASE64) ====
        $logoPath = "/var/www/html/dashboardrsamanado/public/assets/image/logo_rs.png";
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $imageData = file_get_contents($logoPath);
            $data['logo_base64'] = "data:image/" . $type . ";base64," . base64_encode($imageData);
        } else {
            $data['logo_base64'] = null; // fallback kalau tidak ditemukan
        }
        // =================================================

        ob_start();
        $this->view('dashboard/pdf_hasil', $data);
        $html = ob_get_clean();

        require_once __DIR__ . '/../../vendor/autoload.php';

        $dompdf = new Dompdf\Dompdf();
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("hasil_pemeriksaan.pdf", ["Attachment" => false]);
        exit;
    }



    public function getPatients() {
        header("Content-Type: application/json");

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
            echo json_encode([]);
            return;
        }

        $keyword = $_GET['q'] ?? '';
        if (trim($keyword) === '') {
            echo json_encode([]);
            return;
        }

        $pasienModel = $this->model('PasienModel');
        $db = new Database();
        $db->query("
            SELECT id_laporan AS id_pasien, nama_pasien, jenis_kelamin, umur
            FROM laporan_masuk
            WHERE nama_pasien LIKE :keyword
            AND status = 'Approved'
        ");
        $db->bind(':keyword', "%$keyword%");
        $data = $db->resultSet();


        // Periksa apakah data sudah sesuai
        error_log(print_r($data, true));  // Log data untuk debug

        echo json_encode($data);
        return;
    }



    /* ============================================================
       DASHBOARD LABORATORIUM
    ============================================================ */
    public function lab() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'lab') {
            return $this->redirect('Login/lab');
        }

        $page = $_GET['page'] ?? 'permintaan';
        $title = 'Dashboard Laboratorium';
        $permintaanModel = $this->model('PermintaanModel');
        $hasilModel = $this->model('HasilLabModel');
	
	error_log("[DEBUG] Load halaman LAB - memanggil getAllPermintaan()\n", 3, "/var/www/html/dashboardrsamanado/app/logs/debug.log");

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
            $permintaanModel->updateStatus($_POST['id'], $_POST['status']);
            header('Location: ' . BASE_URL . '/Dashboard/lab');
            exit;
        }

        switch ($page) {
            case 'hasil':
                $view = 'dashboard/hasil';

                // Ambil bulan & tahun dari query, default: bulan & tahun sekarang
                $bulan = $_GET['bulan'] ?? date('m');
                $tahun = $_GET['tahun'] ?? date('Y');

                // Data hasil lab per bulan
                $hasil = $hasilModel->getHasilByMonth($bulan, $tahun);

                // Hitung bulan sebelumnya & berikutnya
                $prevMonth = $bulan - 1;
                $prevYear  = $tahun;
                $nextMonth = $bulan + 1;
                $nextYear  = $tahun;

                if ($prevMonth == 0) { $prevMonth = 12; $prevYear--; }
                if ($nextMonth == 13) { $nextMonth = 1; $nextYear++; }

                $data = compact(
                    'title', 'page',
                    'hasil',
                    'bulan', 'tahun',
                    'prevMonth', 'prevYear',
                    'nextMonth', 'nextYear'
                );
                break;




                //baru ditambah
            default:
                $view = 'dashboard/lab';

                // Tentukan bulan & tahun
                $bulan = $_GET['bulan'] ?? date('m');
                $tahun = $_GET['tahun'] ?? date('Y');

                // Ambil data permintaan per bulan
                $permintaan = $permintaanModel->getPermintaanByMonth($bulan, $tahun);

                // Hitung bulan berikut/ sebelumnya
                $prevMonth = $bulan - 1;
                $prevYear  = $tahun;
                $nextMonth = $bulan + 1;
                $nextYear  = $tahun;

                if ($prevMonth == 0) { $prevMonth = 12; $prevYear--; }
                if ($nextMonth == 13) { $nextMonth = 1; $nextYear++; }

                $nama = $_SESSION['lab_nama'];
                $data = compact(
                'title', 'page', 'nama',
                'permintaan',
                'bulan', 'tahun',
                'prevMonth', 'prevYear',
                'nextMonth', 'nextYear'
                );
            break;


        }

        return $this->view($view, $data);
    }

    /* ============================================================
       DOKTER: KIRIM PERMINTAAN CEK DARAH
    ============================================================ */
    public function kirimPermintaan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_pasien = $_POST['id_pasien'];
            
            // Ambil data pasien berdasarkan ID
            $db = new Database();
                $db->query("SELECT * FROM laporan_masuk WHERE id_laporan = :id LIMIT 1");
                $db->bind(':id', $id_pasien);
                $laporan = $db->single();

                if (!$laporan) {
                    echo "Data laporan tidak ditemukan.";
                    return;
                }

                if ($laporan['status'] !== 'Approved') {
                    echo "Pasien belum di-approve.";
                    return;
                }


            $data = [
                'id_pasien' => $id_pasien,
                'nama_pasien' => $_POST['nama_pasien'] ?? '',
                'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
                'umur' => $_POST['umur'] ?? 0,
                'jenis_cek' => isset($_POST['jenis_cek']) ? implode(', ', $_POST['jenis_cek']) : '',
                'catatan' => $_POST['catatan'] ?? ''
            ];

            // Tambahkan log POST data
            error_log("[DEBUG] kirimPermintaan() data POST: " . json_encode($data) . "\n", 3, "/var/www/html/dashboardrsamanado/app/logs/debug.log");

            $this->model('PermintaanModel')->tambahPermintaan($data);
            header('Location: ' . BASE_URL . '/Dashboard/dokter?page=request&success=added');
            exit;
        }
    }


    /* ============================================================
       DOKTER: APPROVE / DELETE LAPORAN PASIEN
    ============================================================ */
    public function approvePasien() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id'])) {
            $id = $_POST['approve_id'];
            $db = new Database;

            // ?? Ambil nama pasien dan (jika ada) nomor pengirim dari laporan_masuk
            $db->query("SELECT nama_pasien, sender FROM laporan_masuk WHERE id_laporan = :id");
            $db->bind(':id', $id);
            $laporan = $db->single();

            // ?? Update status menjadi Approved
            $db->query("UPDATE laporan_masuk SET status = 'Approved' WHERE id_laporan = :id");
            $db->bind(':id', $id);
            $db->execute();

            // Ambil nama dokter dari session
            if (!isset($_SESSION['dokter_nama'])) {
                echo json_encode(['error' => 'Nama dokter tidak ditemukan dalam sesi.']);
                exit;
            }
            
            $doctorName = $_SESSION['dokter_nama'];  // Nama dokter yang login
            $doctorId = $_SESSION['dokter_id'];      // ID dokter yang login

            // Simpan informasi dokter yang meng-approve ke dalam tabel approval_log
            try {
                $db->query("INSERT INTO approval_log (id_pasien, dokter_id, dokter_nama) VALUES (:id_pasien, :dokter_id, :dokter_nama)");
                $db->bind(':id_pasien', $id);         // ID pasien yang di-approve
                $db->bind(':dokter_id', $doctorId);   // ID dokter yang meng-approve
                $db->bind(':dokter_nama', $doctorName); // Nama dokter yang meng-approve
                $db->execute();
            } catch (Exception $e) {
                error_log("DB error (approval_log): " . $e->getMessage());
                echo json_encode(['error' => 'Database error saat simpan approval']);
                exit;
            }

            // Tentukan target nomor WA untuk nakes
            $target = $laporan['sender'] ?? null;

            // ?? Kirim notifikasi WhatsApp ke dokter jaga via Fonnte
            if ($target) {
                $token = 'bG1F5A821Gwg981DVGvR'; // token Fonnte kamu
                $message = "*Info IGD RS Advent Manado*\n\n" .
                           "Pasien *{$laporan['nama_pasien']}* telah *DITERIMA* oleh *{$doctorName}* dan akan *ditindaklanjuti.*\n\n" .
                           "Terima kasih atas laporannya.";

                $ch = curl_init('https://api.fonnte.com/send');
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_HTTPHEADER => ['Authorization: ' . $token],
                    CURLOPT_POSTFIELDS => [
                        'target'  => $target,
                        'message' => $message
                    ]
                ]);
                curl_exec($ch);
                curl_close($ch);
            }

            // ?? Kembali ke halaman dashboard dokter
            header('Location: ' . BASE_URL . '/Dashboard/dokter?page=laporan&success=approved');
            exit;
        }
    }

    public function deletePasien() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
            $pasienModel = $this->model('PasienModel');
            $pasienModel->delete($_POST['delete_id']);
            header('Location: ' . BASE_URL . '/Dashboard/dokter?page=laporan&success=deleted');
            exit;
        }
    }

    /* ============================================================
       LAB: INPUT / SIMPAN / EDIT / HAPUS HASIL CEK DARAH
    ============================================================ */
    public function inputHasil($id = null) {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'lab') {
            return $this->redirect('Login/lab');
        }

        if ($id === null) die('ID permintaan tidak ditemukan.');

        $permintaan = $this->model('PermintaanModel')->getPermintaanById($id);
        if (!$permintaan) die('Data permintaan tidak ditemukan.');

        $title = 'Input Hasil Cek Darah';
        $this->view('dashboard/lab_input', compact('permintaan', 'title'));

        $data['pemeriksa_lab'] = $_SESSION['lab_nama'] ?? null;

    }

   public function simpanHasil() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Konversi datetime-local ke MySQL datetime
            $jam_pengambilan = !empty($_POST['jam_pengambilan'])
                ? str_replace('T', ' ', $_POST['jam_pengambilan']) . ":00"
                : null;

            $jam_selesai = !empty($_POST['jam_selesai'])
                ? str_replace('T', ' ', $_POST['jam_selesai']) . ":00"
                : null;

            // Mapping parameter
            $map = [
                "hemoglobin" => "Hemoglobin",
                "leukosit"   => "Leukosit",
                "trombosit"  => "Trombosit",
                "gula_darah" => "Gula Darah",
                "kolesterol" => "Kolesterol"
            ];

            $hasilArray = [];
            $diagnosisArray = [];

            foreach ($map as $key => $label) {

                // nilai hasil
                if (!empty($_POST[$key])) {
                    $hasilArray[$label] = $_POST[$key];
                }

                // nilai diagnosis
                $diagKey = "diagnosis_" . $key;
                if (!empty($_POST[$diagKey])) {
                    $diagnosisArray[$label] = $_POST[$diagKey];
                }
            }

            // Data untuk disimpan
            $data = [
                'id_permintaan'     => $_POST['id_permintaan'],
                'nama_pasien'       => $_POST['nama_pasien'],
                'umur'              => $_POST['umur'],
                'jenis_pemeriksaan' => implode(", ", array_keys($hasilArray)),
                'hasil'             => json_encode($hasilArray, JSON_UNESCAPED_UNICODE),
                'diagnosis'         => json_encode($diagnosisArray, JSON_UNESCAPED_UNICODE),
                'status'            => $_POST['status'],
                'jam_pengambilan'   => $jam_pengambilan,
                'jam_selesai'       => $jam_selesai
            ];
            
            $data['pemeriksa_lab'] = $_SESSION['lab_nama'] ?? 'Lab';

            // Simpan data
            $this->model('HasilLabModel')->tambahHasil($data);
            $this->model('PermintaanModel')->updateStatus($_POST['id_permintaan'], 'Verified');
            


            header('Location: ' . BASE_URL . '/Dashboard/lab?page=hasil&success=added');
            exit;
        }
    }
    

}
