<?php
require_once __DIR__ . '/../models/Anggota.php';
require_once __DIR__ . '/../models/Simpanan.php';
require_once __DIR__ . '/../models/Pinjaman.php';

class DashboardController {
    private $pdo;
    private $anggotaModel;
    private $simpananModel;
    private $pinjamanModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->anggotaModel = new Anggota($pdo);
        $this->simpananModel = new Simpanan($pdo);
        $this->pinjamanModel = new Pinjaman($pdo);
        
        if (!isLoggedIn()) {
            header('Location: index.php?r=login');
            exit;
        }
    }

    public function index() {
        if (isAdmin()) {
            $totalAnggota = $this->anggotaModel->getTotalAnggota();
            $totalSimpanan = $this->simpananModel->getTotalSimpanan();
            $totalPinjaman = $this->pinjamanModel->getTotalPinjaman();
        } else {
            $totalAnggota = 0;
            $stmt = $this->pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $anggota = $stmt->fetch();
            if ($anggota) {
                $totalSimpanan = $this->simpananModel->getTotalSimpananByAnggotaId($anggota['id']);
            } else {
                $totalSimpanan = 0;
            }
            $totalPinjaman = 0;
        }
        
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
?>