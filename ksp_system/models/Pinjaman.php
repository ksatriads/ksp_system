<?php
class Pinjaman {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPinjaman() {
        $stmt = $this->pdo->query("SELECT p.*, a.nama_lengkap FROM pinjaman p JOIN anggota a ON p.anggota_id = a.id ORDER BY p.tanggal_pengajuan DESC");
        return $stmt->fetchAll();
    }

    public function getPinjamanByAnggotaId($anggotaId) {
        $stmt = $this->pdo->prepare("SELECT * FROM pinjaman WHERE anggota_id = ? ORDER BY tanggal_pengajuan DESC");
        $stmt->execute([$anggotaId]);
        return $stmt->fetchAll();
    }

    public function getPinjamanById($id) {
        $stmt = $this->pdo->prepare("SELECT p.*, a.nama_lengkap FROM pinjaman p JOIN anggota a ON p.anggota_id = a.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createPinjaman($data) {
        $sql = "INSERT INTO pinjaman (anggota_id, no_pinjaman, jumlah_pinjaman, bunga_persen, lama_angsuran, total_pinjaman, tanggal_pengajuan, keterangan) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$data['anggota_id'], $data['no_pinjaman'], $data['jumlah_pinjaman'], $data['bunga_persen'], $data['lama_angsuran'], $data['total_pinjaman'], $data['tanggal_pengajuan'], $data['keterangan']]);
    }

    public function updateStatus($id, $status, $tanggalAcc = null) {
        if ($tanggalAcc) {
            $stmt = $this->pdo->prepare("UPDATE pinjaman SET status = ?, tanggal_acc = ? WHERE id = ?");
            return $stmt->execute([$status, $tanggalAcc, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE pinjaman SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        }
    }

    public function getTotalPinjaman() {
        $stmt = $this->pdo->query("SELECT SUM(jumlah_pinjaman) as total FROM pinjaman WHERE status = 'disetujui'");
        return $stmt->fetch()['total'] ?? 0;
    }
}
?>