<?php
class Anggota {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllAnggota() {
        $stmt = $this->pdo->query("SELECT a.*, u.is_active, u.username FROM anggota a JOIN users u ON a.user_id = u.id ORDER BY a.id DESC");
        return $stmt->fetchAll();
    }

    public function getAnggotaById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAnggotaByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM anggota WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function createAnggota($data) {
        $sql = "INSERT INTO anggota (user_id, no_anggota, nik, nama_lengkap, alamat, no_telepon, email, pekerjaan) 
                VALUES (:user_id, :no_anggota, :nik, :nama_lengkap, :alamat, :no_telepon, :email, :pekerjaan)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function updateAnggota($id, $data) {
        $sql = "UPDATE anggota SET nik=:nik, nama_lengkap=:nama_lengkap, alamat=:alamat, no_telepon=:no_telepon, email=:email, pekerjaan=:pekerjaan WHERE id=:id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteAnggota($id) {
        $anggota = $this->getAnggotaById($id);
        if ($anggota) {
            $this->pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$anggota['user_id']]);
            $stmt = $this->pdo->prepare("DELETE FROM anggota WHERE id = ?");
            return $stmt->execute([$id]);
        }
        return false;
    }

    public function getTotalAnggota() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM anggota");
        return $stmt->fetch()['total'];
    }
}
?>