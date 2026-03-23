<?php
session_start();
require_once 'config/database.php';

// Fungsi helper
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserLevel() {
    return $_SESSION['level'] ?? 'anggota';
}

function isSuperAdmin() {
    return isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin';
}

function isAdmin() {
    return isset($_SESSION['level']) && ($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin');
}

function isStaff() {
    return isset($_SESSION['level']) && ($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin' || $_SESSION['level'] == 'staff');
}

function canManageAnggota() {
    return isset($_SESSION['level']) && ($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin');
}

function rupiah($angka) {
    if (!$angka) return 'Rp 0';
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Ambil request dan action
$request = isset($_GET['r']) ? $_GET['r'] : (isLoggedIn() ? 'dashboard' : 'login');
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// ============================================
// ROUTING LOGIN
// ============================================
if ($request == 'login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = md5($_POST['password']);
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ? AND is_active = 1");
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['level'] = $user['level'];
            $_SESSION['show_in_list'] = $user['show_in_list'];
            header('Location: index.php?r=dashboard');
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
    include 'views/auth/login.php';
    exit;
}

// ============================================
// ROUTING REGISTER (hanya untuk anggota biasa)
// ============================================
if ($request == 'register') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($_POST['password'] != $_POST['confirm_password']) {
            $error = "Password tidak cocok!";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$_POST['username']]);
            if ($stmt->fetch()) {
                $error = "Username sudah digunakan!";
            } else {
                $stmt = $pdo->prepare("SELECT id FROM anggota WHERE nik = ?");
                $stmt->execute([$_POST['nik']]);
                if ($stmt->fetch()) {
                    $error = "NIK sudah terdaftar!";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO users (username, password, level, is_active, show_in_list) VALUES (?, MD5(?), 'anggota', 0, 1)");
                    if ($stmt->execute([$_POST['username'], $_POST['password']])) {
                        $userId = $pdo->lastInsertId();
                        $no_anggota = 'AG' . date('Ymd') . rand(1000, 9999);
                        
                        $stmt = $pdo->prepare("INSERT INTO anggota (user_id, no_anggota, nik, nama_lengkap, alamat, no_telepon, email) 
                                             VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([
                            $userId, $no_anggota, $_POST['nik'], $_POST['nama_lengkap'],
                            $_POST['alamat'] ?? '', $_POST['no_telepon'] ?? '', $_POST['email'] ?? ''
                        ]);
                        
                        $success = "Pendaftaran berhasil! Silakan tunggu aktivasi dari admin.";
                        header("refresh:3;url=index.php?r=login");
                    }
                }
            }
        }
    }
    include 'views/auth/register.php';
    exit;
}

// ============================================
// ROUTING LOGOUT
// ============================================
if ($request == 'logout') {
    session_destroy();
    header('Location: index.php?r=login');
    exit;
}

// ============================================
// ROUTING PROFILE (ubah password)
// ============================================
if ($request == 'profile') {
    if (!isLoggedIn()) {
        header('Location: index.php?r=login');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $current_password = md5($_POST['current_password']);
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Cek password lama
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user['password'] != $current_password) {
            $error = "Password saat ini salah!";
        } elseif ($new_password != $confirm_password) {
            $error = "Password baru tidak cocok!";
        } elseif (strlen($new_password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET password = MD5(?) WHERE id = ?");
            if ($stmt->execute([$new_password, $_SESSION['user_id']])) {
                $success = "Password berhasil diubah!";
            } else {
                $error = "Gagal mengubah password!";
            }
        }
    }
    
    include 'views/profile/index.php';
    exit;
}

// ============================================
// ROUTING DASHBOARD
// ============================================
if ($request == 'dashboard') {
    if (!isLoggedIn()) {
        header('Location: index.php?r=login');
        exit;
    }
    
    $totalAnggota = 0;
    $totalSimpanan = 0;
    $totalPinjaman = 0;
    $sisaAngsuran = 0;
    
    if (isStaff() || isAdmin() || isSuperAdmin()) {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM anggota");
        $totalAnggota = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT SUM(jumlah) as total FROM simpanan");
        $totalSimpanan = $stmt->fetch()['total'] ?? 0;
        
        $stmt = $pdo->query("SELECT SUM(jumlah_pinjaman) as total FROM pinjaman WHERE status = 'disetujui'");
        $totalPinjaman = $stmt->fetch()['total'] ?? 0;
    } else {
        $stmt = $pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $stmt = $pdo->prepare("SELECT SUM(jumlah) as total FROM simpanan WHERE anggota_id = ?");
            $stmt->execute([$anggota['id']]);
            $totalSimpanan = $stmt->fetch()['total'] ?? 0;
            
            // Hitung sisa angsuran
            $stmt = $pdo->prepare("
                SELECT SUM(a.jumlah_bayar) as total 
                FROM angsuran a 
                JOIN pinjaman p ON a.pinjaman_id = p.id 
                WHERE p.anggota_id = ? AND a.status_bayar = 'belum'
            ");
            $stmt->execute([$anggota['id']]);
            $sisaAngsuran = $stmt->fetch()['total'] ?? 0;
        }
    }
    
    include 'views/dashboard/index.php';
    exit;
}

// ============================================
// ROUTING ANGGOTA (hanya Admin dan SuperAdmin)
// ============================================
if ($request == 'anggota') {
    if (!isLoggedIn() || !canManageAnggota()) {
        header('Location: index.php?r=dashboard');
        exit;
    }
    
    // TAMBAH ANGGOTA / STAFF / ADMIN
    if ($action == 'tambah') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $no_anggota = 'AG' . date('Ymd') . rand(1000, 9999);
            $level = $_POST['level'];
            $show_in_list = ($level == 'superadmin') ? 0 : 1;
            
            $stmt = $pdo->prepare("INSERT INTO users (username, password, level, is_active, show_in_list) VALUES (?, MD5(?), ?, 1, ?)");
            if ($stmt->execute([$_POST['username'], $_POST['password'], $level, $show_in_list])) {
                $userId = $pdo->lastInsertId();
                $stmt = $pdo->prepare("INSERT INTO anggota (user_id, no_anggota, nik, nama_lengkap, alamat, no_telepon, email, pekerjaan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$userId, $no_anggota, $_POST['nik'], $_POST['nama_lengkap'], $_POST['alamat'] ?? '', $_POST['no_telepon'] ?? '', $_POST['email'] ?? '', $_POST['pekerjaan'] ?? '']);
                $_SESSION['success'] = "User berhasil ditambahkan!";
                header('Location: index.php?r=anggota');
                exit;
            }
        }
        
        // Ambil data level yang tersedia (superadmin tidak ditampilkan di form)
        $levels = [
            'admin' => 'Admin',
            'staff' => 'Staff',
            'anggota' => 'Anggota'
        ];
        include 'views/anggota/tambah.php';
        exit;
    }
    
    // EDIT ANGGOTA
    if ($action == 'edit') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT a.*, u.username, u.level, u.is_active FROM anggota a JOIN users u ON a.user_id = u.id WHERE a.id = ? AND u.show_in_list = 1");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        
        if (!$anggota && !isSuperAdmin()) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header('Location: index.php?r=anggota');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Update data anggota
            $stmt = $pdo->prepare("UPDATE anggota SET nik=?, nama_lengkap=?, alamat=?, no_telepon=?, email=?, pekerjaan=? WHERE id=?");
            $stmt->execute([
                $_POST['nik'], $_POST['nama_lengkap'], $_POST['alamat'] ?? '', 
                $_POST['no_telepon'] ?? '', $_POST['email'] ?? '', $_POST['pekerjaan'] ?? '', $id
            ]);
            
            // Update username dan level di tabel users
            $stmt = $pdo->prepare("UPDATE users SET username = ?, level = ? WHERE id = (SELECT user_id FROM anggota WHERE id = ?)");
            $stmt->execute([$_POST['username'], $_POST['level'], $id]);
            
            $_SESSION['success'] = "Data berhasil diupdate!";
            header('Location: index.php?r=anggota');
            exit;
        }
        
        $levels = [
            'admin' => 'Admin',
            'staff' => 'Staff',
            'anggota' => 'Anggota'
        ];
        include 'views/anggota/edit.php';
        exit;
    }
    
    // HAPUS ANGGOTA
    if ($action == 'hapus') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT user_id FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$anggota['user_id']]);
            $pdo->prepare("DELETE FROM anggota WHERE id = ?")->execute([$id]);
        }
        $_SESSION['success'] = "User berhasil dihapus!";
        header('Location: index.php?r=anggota');
        exit;
    }
    
    // AKTIVASI/DEAKTIVASI
    if ($action == 'aktivasi') {
        $id = $_GET['id'] ?? 0;
        $status = $_GET['status'] ?? 1;
        $stmt = $pdo->prepare("SELECT user_id FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?")->execute([$status, $anggota['user_id']]);
        }
        $_SESSION['success'] = $status == 1 ? "Akun diaktifkan!" : "Akun dinonaktifkan!";
        header('Location: index.php?r=anggota');
        exit;
    }
    
    // RESET PASSWORD
    if ($action == 'resetpassword') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT user_id FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $pdo->prepare("UPDATE users SET password = MD5('123456') WHERE id = ?")->execute([$anggota['user_id']]);
            $_SESSION['success'] = "Password berhasil direset menjadi 123456";
        }
        header('Location: index.php?r=anggota');
        exit;
    }
    
    // DETAIL ANGGOTA
    if ($action == 'detail') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT a.*, u.username, u.level, u.is_active FROM anggota a JOIN users u ON a.user_id = u.id WHERE a.id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT * FROM simpanan WHERE anggota_id = ? ORDER BY tanggal_setor DESC");
        $stmt->execute([$id]);
        $simpanan = $stmt->fetchAll();
        
        $stmt = $pdo->prepare("SELECT * FROM pinjaman WHERE anggota_id = ? ORDER BY tanggal_pengajuan DESC");
        $stmt->execute([$id]);
        $pinjaman = $stmt->fetchAll();
        
        include 'views/anggota/detail.php';
        exit;
    }
    
    // INDEX ANGGOTA (default) - hanya tampilkan user dengan show_in_list = 1
    $stmt = $pdo->query("SELECT a.*, u.is_active, u.username, u.level FROM anggota a JOIN users u ON a.user_id = u.id WHERE u.show_in_list = 1 ORDER BY a.id DESC");
    $anggota = $stmt->fetchAll();
    include 'views/anggota/index.php';
    exit;
}

// ============================================
// ROUTING SIMPANAN (Staff & Admin & Anggota bisa lihat)
// ============================================
if ($request == 'simpanan') {
    if (!isLoggedIn()) {
        header('Location: index.php?r=login');
        exit;
    }
    
    // TAMBAH SIMPANAN (hanya Admin & Staff)
    if ($action == 'tambah' && isStaff()) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $stmt = $pdo->prepare("INSERT INTO simpanan (anggota_id, jenis_simpanan, jumlah, tanggal_setor, keterangan) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['anggota_id'], $_POST['jenis_simpanan'], $_POST['jumlah'], $_POST['tanggal_setor'], $_POST['keterangan'] ?? '']);
            $_SESSION['success'] = "Simpanan berhasil ditambahkan!";
            header('Location: index.php?r=simpanan');
            exit;
        }
        $stmt = $pdo->query("SELECT id, nama_lengkap, no_anggota FROM anggota");
        $anggota = $stmt->fetchAll();
        include 'views/simpanan/tambah.php';
        exit;
    }
    
    // HAPUS SIMPANAN (hanya Admin & Staff)
    if ($action == 'hapus' && isStaff()) {
        $id = $_GET['id'] ?? 0;
        $pdo->prepare("DELETE FROM simpanan WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = "Simpanan berhasil dihapus!";
        header('Location: index.php?r=simpanan');
        exit;
    }
    
    // RIWAYAT SIMPANAN
    if ($action == 'riwayat') {
        $id = $_GET['id'] ?? 0;
        if (!isStaff()) {
            $stmt = $pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $anggotaUser = $stmt->fetch();
            $id = $anggotaUser['id'];
        }
        $stmt = $pdo->prepare("SELECT * FROM anggota WHERE id = ?");
        $stmt->execute([$id]);
        $anggota = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT * FROM simpanan WHERE anggota_id = ? ORDER BY tanggal_setor DESC");
        $stmt->execute([$id]);
        $simpanan = $stmt->fetchAll();
        $total = array_sum(array_column($simpanan, 'jumlah'));
        
        include 'views/simpanan/riwayat.php';
        exit;
    }
    
    // INDEX SIMPANAN (default)
    if (isStaff()) {
        $stmt = $pdo->query("SELECT s.*, a.nama_lengkap FROM simpanan s JOIN anggota a ON s.anggota_id = a.id ORDER BY s.tanggal_setor DESC");
    } else {
        $stmt = $pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $stmt = $pdo->prepare("SELECT * FROM simpanan WHERE anggota_id = ? ORDER BY tanggal_setor DESC");
            $stmt->execute([$anggota['id']]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM simpanan WHERE 1=0");
            $stmt->execute();
        }
    }
    $simpanan = $stmt->fetchAll();
    include 'views/simpanan/index.php';
    exit;
}

// ============================================
// ROUTING PINJAMAN
// ============================================
if ($request == 'pinjaman') {
    if (!isLoggedIn()) {
        header('Location: index.php?r=login');
        exit;
    }
    
    // AJUKAN PINJAMAN (Anggota saja)
    if ($action == 'ajukan' && getUserLevel() == 'anggota') {
        $stmt = $pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $anggota = $stmt->fetch();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jumlah = str_replace('.', '', $_POST['jumlah_pinjaman']);
            $bunga = $_POST['bunga_persen'];
            $lama = $_POST['lama_angsuran'];
            $total = $jumlah + ($jumlah * $bunga / 100);
            $no_pinjaman = 'PJ' . date('Ymd') . rand(100, 999);
            
            $stmt = $pdo->prepare("INSERT INTO pinjaman (anggota_id, no_pinjaman, jumlah_pinjaman, bunga_persen, lama_angsuran, total_pinjaman, tanggal_pengajuan, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$anggota['id'], $no_pinjaman, $jumlah, $bunga, $lama, $total, date('Y-m-d'), $_POST['keterangan'] ?? ''])) {
                $_SESSION['success'] = "Pengajuan pinjaman berhasil dikirim!";
                header('Location: index.php?r=pinjaman');
                exit;
            }
        }
        include 'views/pinjaman/ajukan.php';
        exit;
    }
    
    // DETAIL PINJAMAN
    if ($action == 'detail') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT p.*, a.nama_lengkap, a.no_anggota, a.alamat, a.no_telepon FROM pinjaman p JOIN anggota a ON p.anggota_id = a.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $pinjaman = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT * FROM angsuran WHERE pinjaman_id = ? ORDER BY angsuran_ke");
        $stmt->execute([$id]);
        $angsuran = $stmt->fetchAll();
        
        include 'views/pinjaman/detail.php';
        exit;
    }
    
    // BAYAR ANGSURAN
    if ($action == 'bayar') {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT * FROM angsuran WHERE id = ?");
        $stmt->execute([$id]);
        $angsuran = $stmt->fetch();
        
        if ($angsuran && $angsuran['status_bayar'] == 'belum') {
            $pdo->prepare("UPDATE angsuran SET status_bayar = 'lunas', tanggal_bayar = ? WHERE id = ?")->execute([date('Y-m-d'), $id]);
            
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM angsuran WHERE pinjaman_id = ? AND status_bayar = 'belum'");
            $stmt->execute([$angsuran['pinjaman_id']]);
            $sisa = $stmt->fetch()['total'];
            
            if ($sisa == 0) {
                $pdo->prepare("UPDATE pinjaman SET status = 'lunas' WHERE id = ?")->execute([$angsuran['pinjaman_id']]);
            }
            $_SESSION['success'] = "Pembayaran angsuran berhasil!";
        }
        header('Location: index.php?r=pinjaman&action=detail&id=' . $angsuran['pinjaman_id']);
        exit;
    }
    
    // VERIFIKASI PINJAMAN (Staff & Admin)
    if ($action == 'verifikasi' && isStaff()) {
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT * FROM pinjaman WHERE id = ?");
        $stmt->execute([$id]);
        $pinjaman = $stmt->fetch();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            
            if ($status == 'disetujui') {
                $pdo->prepare("UPDATE pinjaman SET status = 'disetujui', tanggal_acc = ? WHERE id = ?")->execute([date('Y-m-d'), $id]);
                
                $jumlahAngsuran = $pinjaman['total_pinjaman'] / $pinjaman['lama_angsuran'];
                for ($i = 1; $i <= $pinjaman['lama_angsuran']; $i++) {
                    $jatuhTempo = date('Y-m-d', strtotime("+{$i} month", strtotime($pinjaman['tanggal_pengajuan'])));
                    $pdo->prepare("INSERT INTO angsuran (pinjaman_id, angsuran_ke, jatuh_tempo, jumlah_bayar) VALUES (?, ?, ?, ?)")->execute([$id, $i, $jatuhTempo, $jumlahAngsuran]);
                }
                $_SESSION['success'] = "Pinjaman disetujui! Angsuran telah digenerate.";
            } else {
                $pdo->prepare("UPDATE pinjaman SET status = ? WHERE id = ?")->execute([$status, $id]);
                $_SESSION['success'] = "Status pinjaman diperbarui.";
            }
            header('Location: index.php?r=pinjaman');
            exit;
        }
        include 'views/pinjaman/verifikasi.php';
        exit;
    }
    
    // INDEX PINJAMAN (default)
    if (isStaff()) {
        $stmt = $pdo->query("SELECT p.*, a.nama_lengkap FROM pinjaman p JOIN anggota a ON p.anggota_id = a.id ORDER BY p.tanggal_pengajuan DESC");
    } else {
        $stmt = $pdo->prepare("SELECT id FROM anggota WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $anggota = $stmt->fetch();
        if ($anggota) {
            $stmt = $pdo->prepare("SELECT * FROM pinjaman WHERE anggota_id = ? ORDER BY tanggal_pengajuan DESC");
            $stmt->execute([$anggota['id']]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM pinjaman WHERE 1=0");
            $stmt->execute();
        }
    }
    $pinjaman = $stmt->fetchAll();
    include 'views/pinjaman/index.php';
    exit;
}

// ============================================
// ROUTING LAPORAN (Staff & Admin)
// ============================================
if ($request == 'laporan') {
    if (!isLoggedIn() || !isStaff()) {
        header('Location: index.php?r=dashboard');
        exit;
    }
    
    $tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
    $tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');
    
    $stmt = $pdo->prepare("SELECT s.*, a.nama_lengkap, a.no_anggota FROM simpanan s JOIN anggota a ON s.anggota_id = a.id WHERE DATE(s.tanggal_setor) BETWEEN ? AND ? ORDER BY s.tanggal_setor DESC");
    $stmt->execute([$tanggal_awal, $tanggal_akhir]);
    $simpanan = $stmt->fetchAll();
    
    $stmt = $pdo->prepare("SELECT p.*, a.nama_lengkap, a.no_anggota FROM pinjaman p JOIN anggota a ON p.anggota_id = a.id WHERE DATE(p.tanggal_pengajuan) BETWEEN ? AND ? AND p.status = 'disetujui' ORDER BY p.tanggal_pengajuan DESC");
    $stmt->execute([$tanggal_awal, $tanggal_akhir]);
    $pinjaman = $stmt->fetchAll();
    
    $stmt = $pdo->prepare("SELECT a.*, p.no_pinjaman, ag.nama_lengkap FROM angsuran a JOIN pinjaman p ON a.pinjaman_id = p.id JOIN anggota ag ON p.anggota_id = ag.id WHERE DATE(a.tanggal_bayar) BETWEEN ? AND ? AND a.status_bayar = 'lunas' ORDER BY a.tanggal_bayar DESC");
    $stmt->execute([$tanggal_awal, $tanggal_akhir]);
    $angsuran = $stmt->fetchAll();
    
    $totalSimpanan = array_sum(array_column($simpanan, 'jumlah'));
    $totalPinjaman = array_sum(array_column($pinjaman, 'jumlah_pinjaman'));
    $totalAngsuran = array_sum(array_column($angsuran, 'jumlah_bayar'));
    
    include 'views/laporan/index.php';
    exit;
}

// ============================================
// DEFAULT REDIRECT
// ============================================
if (isLoggedIn()) {
    header('Location: index.php?r=dashboard');
} else {
    header('Location: index.php?r=login');
}
exit;
?>