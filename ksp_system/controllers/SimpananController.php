<?php
require_once __DIR__ . '/../models/Simpanan.php';
require_once __DIR__ . '/../models/Anggota.php';

class SimpananController {
    private $pdo;
    private $simpananModel;
    private $anggotaModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->simpananModel = new Simpanan($pdo);
        $this->anggotaModel = new Anggota($pdo);
        
        if (!isLoggedIn()) {
            header('Location: index.php?r=login');
            exit;
        }
    }

    public function index() {
        if (isAdmin()) {
            $simpanan = $this->simpananModel->getAllSimpanan();
        } else {
            $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
            $simpanan = $this->simpananModel->getSimpananByAnggotaId($anggota['id']);
        }
        include __DIR__ . '/../views/simpanan/index.php';
    }

    public function tambah() {
        if (!isAdmin()) {
            header('Location: index.php?r=simpanan');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'anggota_id' => $_POST['anggota_id'],
                'jenis_simpanan' => $_POST['jenis_simpanan'],
                'jumlah' => $_POST['jumlah'],
                'tanggal_setor' => $_POST['tanggal_setor'],
                'keterangan' => $_POST['keterangan'] ?? ''
            ];
            if ($this->simpananModel->createSimpanan($data)) {
                $_SESSION['success'] = "Simpanan berhasil ditambahkan!";
                header('Location: index.php?r=simpanan');
                exit;
            }
        }
        
        $anggota = $this->anggotaModel->getAllAnggota();
        include __DIR__ . '/../views/simpanan/tambah.php';
    }

    public function hapus() {
        if (!isAdmin()) {
            header('Location: index.php?r=simpanan');
            exit;
        }
        $id = $_GET['id'] ?? 0;
        $this->simpananModel->deleteSimpanan($id);
        header('Location: index.php?r=simpanan');
    }

    public function riwayat() {
        $id = $_GET['id'] ?? 0;
        if (!isAdmin()) {
            $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
            $id = $anggota['id'];
        }
        $anggota = $this->anggotaModel->getAnggotaById($id);
        $simpanan = $this->simpananModel->getSimpananByAnggotaId($id);
        $total = $this->simpananModel->getTotalSimpananByAnggotaId($id);
        include __DIR__ . '/../views/simpanan/riwayat.php';
    }
}
?>