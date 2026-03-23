<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Anggota.php';

class AuthController {
    private $pdo;
    private $userModel;
    private $anggotaModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->anggotaModel = new Anggota($pdo);
    }

    public function login() {
        if (isLoggedIn()) {
            header('Location: index.php?r=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = md5($_POST['password']);
            
            $user = $this->userModel->getUserByUsername($username);
            
            if ($user && $user['password'] == $password) {
                if ($user['is_active'] == 1 || $user['role'] == 'admin') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    header('Location: index.php?r=dashboard');
                    exit;
                } else {
                    $error = "Akun Anda belum diaktifkan oleh admin.";
                }
            } else {
                $error = "Username atau password salah!";
            }
        }
        
        include __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['password'] != $_POST['confirm_password']) {
                $error = "Password tidak cocok!";
            } elseif ($this->userModel->getUserByUsername($_POST['username'])) {
                $error = "Username sudah digunakan!";
            } else {
                $stmt = $this->pdo->prepare("SELECT id FROM anggota WHERE nik = ?");
                $stmt->execute([$_POST['nik']]);
                if ($stmt->fetch()) {
                    $error = "NIK sudah terdaftar!";
                } else {
                    $userData = ['username' => $_POST['username'], 'password' => $_POST['password']];
                    if ($this->userModel->createUser($userData)) {
                        $userId = $this->pdo->lastInsertId();
                        $no_anggota = 'AG' . date('Ymd') . rand(1000, 9999);
                        
                        $anggotaData = [
                            'user_id' => $userId,
                            'no_anggota' => $no_anggota,
                            'nik' => $_POST['nik'],
                            'nama_lengkap' => $_POST['nama_lengkap'],
                            'alamat' => $_POST['alamat'] ?? '',
                            'no_telepon' => $_POST['no_telepon'] ?? '',
                            'email' => $_POST['email'] ?? '',
                            'pekerjaan' => $_POST['pekerjaan'] ?? ''
                        ];
                        
                        if ($this->anggotaModel->createAnggota($anggotaData)) {
                            $success = "Pendaftaran berhasil! Silakan tunggu aktivasi dari admin.";
                            header("refresh:3;url=index.php?r=login");
                        }
                    }
                }
            }
        }
        include __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?r=login');
        exit;
    }
}
?>