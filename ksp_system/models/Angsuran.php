<?php
class Angsuran {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAngsuranByPinjamanId($pinjamanId) {
        $stmt = $this->pdo->prepare("SELECT * FROM angsuran WHERE pinjaman_id = ? ORDER BY angsuran_ke");
        $stmt->execute([$pinjamanId]);
        return $stmt->fetchAll();
    }

    public function getAngsuranById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM angsuran WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createAngsuran($data) {
        $sql = "INSERT INTO angsuran (pinjaman_id, angsuran_ke, jatuh_tempo, jumlah_bayar) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$data['pinjaman_id'], $data['angsuran_ke'], $data['jatuh_tempo'], $data['jumlah_bayar']]);
    }

    public function bayarAngsuran($id, $tanggalBayar) {
        $stmt = $this->pdo->prepare("UPDATE angsuran SET status_bayar = 'lunas', tanggal_bayar = ? WHERE id = ?");
        return $stmt->execute([$tanggalBayar, $id]);
    }

    public function countSisaAngsuran($pinjamanId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM angsuran WHERE pinjaman_id = ? AND status_bayar = 'belum'");
        $stmt->execute([$pinjamanId]);
        return $stmt->fetch()['total'];
    }

    public function getTotalAngsuranLunas() {
        $stmt = $this->pdo->query("SELECT SUM(jumlah_bayar) as total FROM angsuran WHERE status_bayar = 'lunas'");
        return $stmt->fetch()['total'] ?? 0;
    }
}
?>