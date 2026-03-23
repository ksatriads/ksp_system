<?php
require_once __DIR__ . '/../models/Anggota.php';
require_once __DIR__ . '/../models/User.php';

class AnggotaController {
    private $pdo;
    private $anggotaModel;
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->anggotaModel = new Anggota($pdo);
        $this->userModel = new User($pdo);
        
        if (!isLoggedIn() || !isAdmin()) {
            header('Location: index.php?r=login');
            exit;
        }
    }

    // ... kode lainnya ...

    public function edit() {
        $id = $_GET['id'] ?? 0;
        $stmt = $this->pdo->prepare("SELECT a.*, u.username FROM anggota a JOIN users u ON a.user_id = u.id WHERE a.id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Update data anggota
            $stmt = $this->pdo->prepare("UPDATE anggota SET nik=?, nama_lengkap=?, alamat=?, no_telepon=?, email=?, pekerjaan=? WHERE id=?");
            $stmt->execute([
                $_POST['nik'], 
                $_POST['nama_lengkap'], 
                $_POST['alamat'] ?? '', 
                $_POST['no_telepon'] ?? '', 
                $_POST['email'] ?? '', 
                $_POST['pekerjaan'] ?? '', 
                $id
            ]);
            
            // Update username
            $stmt = $this->pdo->prepare("UPDATE users SET username = ? WHERE id = (SELECT user_id FROM anggota WHERE id = ?)");
            $stmt->execute([$_POST['username'], $id]);
            
            $_SESSION['success'] = "Data anggota berhasil diupdate!";
            header('Location: index.php?r=anggota');
            exit;
        }
        
        include __DIR__ . '/../views/anggota/edit.php';
    }

    public function resetpassword() {
        $id = $_GET['id'] ?? 0;
        $stmt = $this->pdo->prepare("SELECT user_id FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $this->userModel->changePassword($anggota['user_id'], '123456');
            $_SESSION['success'] = "Password berhasil direset menjadi 123456";
        }
        header('Location: index.php?r=anggota');
    }

    // ... kode lainnya ...
}
?>