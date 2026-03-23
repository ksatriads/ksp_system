<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createUser($data) {
        $sql = "INSERT INTO users (username, password, role, is_active) VALUES (?, MD5(?), 'anggota', 0)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$data['username'], $data['password']]);
    }

    public function activateUser($id) {
        $stmt = $this->pdo->prepare("UPDATE users SET is_active = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function deactivateUser($id) {
        $stmt = $this->pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function changePassword($id, $newPassword) {
        $stmt = $this->pdo->prepare("UPDATE users SET password = MD5(?) WHERE id = ?");
        return $stmt->execute([$newPassword, $id]);
    }
}
?>