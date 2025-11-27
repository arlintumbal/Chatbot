<?php
class LoginController extends Controller {
    public function dokter() {
        $error = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $db = new Database();
            $db->query("SELECT * FROM users WHERE email = :email AND role = 'dokter'");
            $db->bind(':email', $email);
            $user = $db->single();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['role'] = 'dokter';
                $_SESSION['dokter_id'] = $user['id'];
                $_SESSION['dokter_nama'] = $user['nama']; // <-- SIMPAN NAMA

                return $this->redirect('Dashboard/dokter');
            } else {
                $error = 'Email atau Password salah!';
            }
        }

        $this->rawView('login/dokter', compact('error'));
    }

    public function lab() {
        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $db = new Database();
            $db->query("SELECT * FROM users WHERE email = :email AND role = 'lab'");
            $db->bind(':email', $email);
            $user = $db->single();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['role'] = 'lab';
                $_SESSION['lab_id'] = $user['id'];
                $_SESSION['lab_nama'] = $user['nama']; // <-- SIMPAN NAMA

                return $this->redirect('Dashboard/lab');
            } else {
                $error = 'Email atau Password salah!';
            }
        }

        $this->rawView('login/lab', compact('error'));
    }

    public function nakes() {
    $error = "";
        // Di LoginController.php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $db = new Database();
            $db->query("SELECT * FROM users WHERE email = :email AND role = 'nakes'");
            $db->bind(':email', $email);
            $user = $db->single();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['role'] = 'nakes';
                $_SESSION['nakes_id'] = $user['id'];
                $_SESSION['nakes_nama'] = $user['nama']; // <-- SIMPAN NAMA

                return $this->redirect('Dashboard/nakes');
            } else {
                $error = 'Email atau Password salah!';
            }
        }

        $this->rawView('login/nakes', compact('error'));
    }

    public function logout() {
        session_start(); // pastikan session dimulai di awal

        if (isset($_SESSION['role']) && $_SESSION['role'] === 'nakes') {
            session_unset();  // Menghapus semua variabel session
            session_destroy();  // Menghancurkan sesi

            // Redirect ke halaman login setelah logout
            header('Location: ' . BASE_URL . '/login');
            exit();
        } else {
            // Jika bukan nakes, arahkan kembali ke halaman dashboard atau halaman lain
            header('Location: ' . BASE_URL . '/Dashboard');  // Atau ke halaman lain yang sesuai
            exit();
        }
    }
   public function admin() {
        $error = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Cek admin dari database
            $db = new Database();
            $db->query("SELECT * FROM users WHERE email = :email AND role = 'admin'");
            $db->bind(':email', $email);

            $user = $db->single();

            // Jika user ditemukan dan password benar
            if ($user && password_verify($password, $user['password_hash'])) {

                $_SESSION['role'] = 'admin';
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_nama'] = $user['nama']; // <-- SIMPAN NAMA

                return $this->redirect('Admin');
            }

            $error = "Email atau password salah!";
        }

        $this->rawView('login/admin', compact('error'));
    }

}