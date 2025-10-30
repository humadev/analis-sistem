<?php
// File: auth_service_diperbaiki.php

// Memanggil file koneksi. Koneksi $pdo sekarang tersedia.
require_once 'koneksi.php';

/**
 * Melakukan proses autentikasi pengguna ke sistem.
 * Menggunakan PDO, Prepared Statement, dan password_verify().
 *
 * @param PDO    $pdo  Objek koneksi PDO yang aktif.
 * @param string $user Username yang diinput oleh pengguna.
 * @param string $pass Password plain text yang diinput.
 * @return bool True jika login berhasil, False jika gagal.
 *
 * @throws PDOException (Eksepsi) Jika query database gagal.
 */
function prosesLogin($pdo, $user, $pass) {
    
    // 1. Perbaikan SQL Injection: Menggunakan Prepared Statement
    $sql = "SELECT * FROM users WHERE username = ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user]);
        $data = $stmt->fetch();

        // 2. Perbaikan Keamanan: Cek user & password hash
        if ($data && password_verify($pass, $data['password'])) {
            // Jika data ditemukan DAN password cocok dengan hash
            
            // 3. Perbaikan Logika: session_start() di awal file
            // (Idealnya session_start() ada di paling atas skrip)
            session_start();
            $_SESSION['nama_user'] = $data['nama_lengkap'];
            $_SESSION['user_id'] = $data['id']; // Simpan juga ID-nya
            
            return true;
        } else {
            // Jika user tidak ditemukan atau password salah
            return false;
        }

    } catch (PDOException $e) {
        // Menangani jika query gagal
        error_log('Login query failed: ' . $e->getMessage());
        return false;
    }
    
    // 4. Perbaikan Logika: Kode mysql_close() yang 'unreachable' sudah dihapus.
}

// --- Contoh Pemanggilan Baru ---

// Idealnya session_start() dipanggil di sini, di awal skrip
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil data dari POST (tetap harus divalidasi/sanitasi)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($username) && !empty($password)) {
    // Masukkan variabel koneksi $pdo ke dalam fungsi
    if (prosesLogin($pdo, $username, $password)) {
        echo "Login Sukses. Selamat datang, " . htmlspecialchars($_SESSION['nama_user']);
        // Redirect ke halaman dashboard
        // header('Location: dashboard.php');
    } else {
        echo "Login Gagal. Username atau password salah.";
    }
} else {
    // Jangan tampilkan pesan error jika form belum di-submit
    // (Bisa juga ditangani di frontend)
}

?>