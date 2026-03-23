<?php
require_once __DIR__ . '/../models/Pinjaman.php';
require_once __DIR__ . '/../models/Angsuran.php';
require_once __DIR__ . '/../models/Anggota.php';

class PinjamanController {
    private $pdo;
    private $pinjamanModel;
    private $angsuranModel;
    private $anggotaModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->pinjamanModel = new Pinjaman($pdo);
        $this->angsuranModel = new Angsuran($pdo);
        $this->anggotaModel = new Anggota($pdo);
        
        if (!isLoggedIn()) {
            header('Location: index.php?r=login');
            exit;
        }
    }

    public function index() {
        if (isAdmin()) {
            $pinjaman = $this->pinjamanModel->getAllPinjaman();
        } else {
            $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
            $pinjaman = $this->pinjamanModel->getPinjamanByAnggotaId($anggota['id']);
        }
        include __DIR__ . '/../views/pinjaman/index.php';
    }

    public function ajukan() {
        if (isAdmin()) {
            header('Location: index.php?r=pinjaman');
            exit;
        }
        
        $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jumlah = str_replace('.', '', $_POST['jumlah_pinjaman']);
            $bunga = $_POST['bunga_persen'];
            $lama = $_POST['lama_angsuran'];
            $total = $jumlah + ($jumlah * $bunga / 100);
            $no_pinjaman = 'PJ' . date('Ymd') . rand(100, 999);
            
            $data = [
                'anggota_id' => $anggota['id'],
                'no_pinjaman' => $no_pinjaman,
                'jumlah_pinjaman' => $jumlah,
                'bunga_persen' => $bunga,
                'lama_angsuran' => $lama,
                'total_pinjaman' => $total,
                'tanggal_pengajuan' => date('Y-m-d'),
                'keterangan' => $_POST['keterangan'] ?? ''
            ];
            
            if ($this->pinjamanModel->createPinjaman($data)) {
                $_SESSION['success'] = "Pengajuan pinjaman berhasil dikirim!";
                header('Location: index.php?r=pinjaman');
                exit;
            }
        }
        
        include __DIR__ . '/../views/pinjaman/ajukan.php';
    }

    public function verifikasi() {
        if (!isAdmin()) {
            header('Location: index.php?r=pinjaman');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        $pinjaman = $this->pinjamanModel->getPinjamanById($id);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            
            if ($status == 'disetujui') {
                $this->pdo->beginTransaction();
                try {
                    $this->pinjamanModel->updateStatus($id, 'disetujui', date('Y-m-d'));
                    
                    $jumlahAngsuran = $pinjaman['total_pinjaman'] / $pinjaman['lama_angsuran'];
                    for ($i = 1; $i <= $pinjaman['lama_angsuran']; $i++) {
                        $jatuhTempo = date('Y-m-d', strtotime("+{$i} month", strtotime($pinjaman['tanggal_pengajuan'])));
                        $this->angsuranModel->createAngsuran([
                            'pinjaman_id' => $id,
                            'angsuran_ke' => $i,
                            'jatuh_tempo' => $jatuhTempo,
                            'jumlah_bayar' => $jumlahAngsuran
                        ]);
                    }
                    
                    $this->pdo->commit();
                    $_SESSION['success'] = "Pinjaman disetujui! Angsuran telah digenerate.";
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    $_SESSION['error'] = "Error: " . $e->getMessage();
                }
            } else {
                $this->pinjamanModel->updateStatus($id, $status);
                $_SESSION['success'] = "Status pinjaman diperbarui.";
            }
            
            header('Location: index.php?r=pinjaman');
            exit;
        }
        
        include __DIR__ . '/../views/pinjaman/verifikasi.php';
    }

    public function detail() {
        $id = $_GET['id'] ?? 0;
        $pinjaman = $this->pinjamanModel->getPinjamanById($id);
        
        if (!$pinjaman) {
            header('Location: index.php?r=pinjaman');
            exit;
        }
        
        if (!isAdmin()) {
            $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
            if ($pinjaman['anggota_id'] != $anggota['id']) {
                header('Location: index.php?r=pinjaman');
                exit;
            }
        }
        
        $angsuran = $this->angsuranModel->getAngsuranByPinjamanId($id);
        include __DIR__ . '/../views/pinjaman/detail.php';
    }

    public function bayar() {
        $angsuranId = $_GET['id'] ?? 0;
        $angsuran = $this->angsuranModel->getAngsuranById($angsuranId);
        
        if (!$angsuran) {
            header('Location: index.php?r=pinjaman');
            exit;
        }
        
        $pinjaman = $this->pinjamanModel->getPinjamanById($angsuran['pinjaman_id']);
        
        if (!isAdmin()) {
            $anggota = $this->anggotaModel->getAnggotaByUserId($_SESSION['user_id']);
            if ($pinjaman['anggota_id'] != $anggota['id']) {
                header('Location: index.php?r=pinjaman');
                exit;
            }
        }
        
        if ($angsuran['status_bayar'] == 'belum') {
            $this->pdo->beginTransaction();
            try {
                $this->angsuranModel->bayarAngsuran($angsuranId, date('Y-m-d'));
                
                $sisa = $this->angsuranModel->countSisaAngsuran($angsuran['pinjaman_id']);
                if ($sisa == 0) {
                    $this->pinjamanModel->updateStatus($angsuran['pinjaman_id'], 'lunas');
                }
                
                $this->pdo->commit();
                $_SESSION['success'] = "Pembayaran angsuran berhasil!";
            } catch (Exception $e) {
                $this->pdo->rollBack();
                $_SESSION['error'] = "Gagal bayar: " . $e->getMessage();
            }
        }
        
        header('Location: index.php?r=pinjaman&action=detail&id=' . $angsuran['pinjaman_id']);
    }
}
?>