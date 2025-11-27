<?php

class AdminController extends Controller {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Pastikan hanya ADMIN
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/Login/admin");
            exit;
        }
    }

    public function index() {
        $db = new Database();
        $db->query("SELECT * FROM users ORDER BY id DESC");
        $users = $db->resultSet();

        $this->view('admin/index', compact('users'));
    }

    public function addUser() {
        $msg = "";
        $error = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nama = trim($_POST['nama']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $role = trim($_POST['role']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email tidak valid!";
            } elseif (strlen($password) < 4) {
                $error = "Password minimal 4 karakter!";
            } else {
                try {
                    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                    $db = new Database();
                    $db->query("INSERT INTO users (email, password_hash, role, nama)
                                VALUES (:email, :password, :role, :nama)");

                    $db->bind(':email', $email);
                    $db->bind(':password', $passwordHash);
                    $db->bind(':role', $role);
                    $db->bind(':nama', $nama);   // <--- INI YANG WAJIB ADA

                    $db->execute();

                    header("Location: " . BASE_URL . "/Admin");
                    exit;

                } catch (PDOException $e) {
                    $error = "Gagal menambahkan user! Error: " . $e->getMessage();
                }
            }
        }

        $this->view('admin/addUser', compact('msg','error'));
    }

    public function editUser($id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/Login/admin");
            exit;
        }

        $db = new Database();

        // Ambil data user berdasarkan ID
        $db->query("SELECT * FROM users WHERE id = :id");
        $db->bind(':id', $id);
        $user = $db->single();

        if (!$user) {
            echo "User tidak ditemukan.";
            exit;
        }

        $msg = "";
        $error = "";

        // Jika submit form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nama   = trim($_POST['nama']);
            $email  = trim($_POST['email']);
            $role   = trim($_POST['role']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email tidak valid!";
            } elseif (strlen($nama) < 2) {
                $error = "Nama terlalu pendek!";
            } else {

                try {
                    // Update user
                    $db->query("UPDATE users 
                                SET nama = :nama, email = :email, role = :role 
                                WHERE id = :id");

                    $db->bind(':nama', $nama);
                    $db->bind(':email', $email);
                    $db->bind(':role', $role);
                    $db->bind(':id', $id);

                    $db->execute();

                    header("Location: " . BASE_URL . "/Admin");
                    exit;

                } catch (PDOException $e) {
                    $error = "Gagal mengupdate user! Error: " . $e->getMessage();
                }
            }
        }

        $this->view('admin/editUser', compact('user','msg','error'));
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();

        // Redirect ke halaman login paling awal
        header("Location: " . BASE_URL . "/");
        exit;
    }

    public function deleteUser($id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/Login/admin");
            exit;
        }

        $db = new Database();
        $db->query("DELETE FROM users WHERE id = :id");
        $db->bind(':id', $id);
        $db->execute();

        // SELALU redirect kembali ke Admin, tanpa cek execute()
        header("Location: " . BASE_URL . "/Admin");
        exit;
    }

}
