<?php
// Konfigurasi database + fungsi autentikasi (login, register, session)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ====== Pengaturan MySQL (XAMPP default) ======
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'tugaspertemuan9';

function db() {
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        } catch (mysqli_sql_exception $e) {
            die('Tidak bisa terhubung ke database. Cek DB_USER dan DB_PASS di auth.php, dan pastikan MySQL di XAMPP sudah Start.');
        }
        $conn->set_charset('utf8mb4');
        $conn->query('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '`');
        $conn->select_db(DB_NAME);
        // Tabel dibuat otomatis jika belum ada
        $conn->query("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            nama VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,
            dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }
    return $conn;
}

function sudahLogin() {
    return isset($_SESSION['user']);
}

// Dipanggil di halaman yang wajib login
function wajibLogin() {
    if (!sudahLogin()) {
        header('Location: login.php');
        exit;
    }
}

// Dipanggil di login/register: jika sudah login, langsung ke beranda
function hanyaTamu() {
    if (sudahLogin()) {
        header('Location: index.php');
        exit;
    }
}

function userSaatIni() {
    return $_SESSION['user'] ?? null;
}

function registerUser($username, $nama, $password) {
    $stmt = db()->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return false; // username sudah dipakai
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (username, nama, password) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $username, $nama, $hash);
    $stmt->execute();
    return true;
}

function loginUser($username, $password) {
    $stmt = db()->prepare('SELECT id, username, nama, password FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user'] = ['id' => (int)$u['id'], 'username' => $u['username'], 'nama' => $u['nama']];
        return true;
    }
    return false;
}

function logoutUser() {
    unset($_SESSION['user']);
    session_regenerate_id(true);
}
