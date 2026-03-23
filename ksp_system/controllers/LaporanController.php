<?php
require_once __DIR__ . '/../models/Simpanan.php';
require_once __DIR__ . '/../models/Pinjaman.php';

class LaporanController {
    private $pdo;
    private $simpananModel;
    private $pinjamanModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->simpananModel = new Simpanan($pdo);
        $this->pinjamanModel = new Pinjaman($pdo);
        
        if (!isLoggedIn() || !isAdmin()) {
            header('Location: index.php?r=login');
            exit;
        }
    }

    public function index() {
        $tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
        $tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');
        
        // Data Simpanan
        $stmt = $this->pdo->prepare("
            SELECT s.*, a.nama_lengkap, a.no_anggota 
            FROM simpanan s 
            JOIN anggota a ON s.anggota_id = a.id 
            WHERE DATE(s.tanggal_setor) BETWEEN ? AND ?
            ORDER BY s.tanggal_setor DESC
        ");
        $stmt->execute([$tanggal_awal, $tanggal_akhir]);
        $simpanan = $stmt->fetchAll();
        
        // Data Pinjaman
        $stmt = $this->pdo->prepare("
            SELECT p.*, a.nama_lengkap, a.no_anggota 
            FROM pinjaman p 
            JOIN anggota a ON p.anggota_id = a.id 
            WHERE DATE(p.tanggal_pengajuan) BETWEEN ? AND ?
            AND p.status = 'disetujui'
            ORDER BY p.tanggal_pengajuan DESC
        ");
        $stmt->execute([$tanggal_awal, $tanggal_akhir]);
        $pinjaman = $stmt->fetchAll();
        
        // Data Angsuran
        $stmt = $this->pdo->prepare("
            SELECT a.*, p.no_pinjaman, ag.nama_lengkap 
            FROM angsuran a 
            JOIN pinjaman p ON a.pinjaman_id = p.id 
            JOIN anggota ag ON p.anggota_id = ag.id 
            WHERE DATE(a.tanggal_bayar) BETWEEN ? AND ?
            AND a.status_bayar = 'lunas'
            ORDER BY a.tanggal_bayar DESC
        ");
        $stmt->execute([$tanggal_awal, $tanggal_akhir]);
        $angsuran = $stmt->fetchAll();
        
        $totalSimpanan = array_sum(array_column($simpanan, 'jumlah'));
        $totalPinjaman = array_sum(array_column($pinjaman, 'jumlah_pinjaman'));
        $totalAngsuran = array_sum(array_column($angsuran, 'jumlah_bayar'));
        
        include __DIR__ . '/../views/laporan/index.php';
    }
}
?>