<?php
class Simpanan {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllSimpanan() {
        $stmt = $this->pdo->query("SELECT s.*, a.nama_lengkap FROM simpanan s JOIN anggota a ON s.anggota_id = a.id ORDER BY s.tanggal_setor DESC");
        return $stmt->fetchAll();
    }

    public function getSimpananByAnggotaId($anggotaId) {
        $stmt = $this->pdo->prepare("SELECT * FROM simpanan WHERE anggota_id = ? ORDER BY tanggal_setor DESC");
        $stmt->execute([$anggotaId]);
        return $stmt->fetchAll();
    }

    public function createSimpanan($data) {
        $sql = "INSERT INTO simpanan (anggota_id, jenis_simpanan, jumlah, tanggal_setor, keterangan) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$data['anggota_id'], $data['jenis_simpanan'], $data['jumlah'], $data['tanggal_setor'], $data['keterangan']]);
    }

    public function deleteSimpanan($id) {
        $stmt = $this->pdo->prepare("DELETE FROM simpanan WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getTotalSimpanan() {
        $stmt = $this->pdo->query("SELECT SUM(jumlah) as total FROM simpanan");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getTotalSimpananByAnggotaId($anggotaId) {
        $stmt = $this->pdo->prepare("SELECT SUM(jumlah) as total FROM simpanan WHERE anggota_id = ?");
        $stmt->execute([$anggotaId]);
        return $stmt->fetch()['total'] ?? 0;
    }
}
?>