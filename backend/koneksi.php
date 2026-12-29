<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('Content-Type: application/json');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'portal_les_react');
$db -> set_charset('utf8mb4');

function kirim($data, $kode = 200) {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

function input() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function wajib_login($role = null) {
    if (!isset($_SESSION['user'])) {
        kirim(['pesan' => 'Silakan login dulu'], 401);
    }
    if ($role && $_SESSION['user']['role'] !== $role) {
        kirim(['pesan' => 'Akses Ditolak'], 403);
    }
    // Cek ulang ke database: akun yang sudah dihapus tidak boleh tetap masuk
    global $db;
    $stmt = $db -> prepare('SELECT id, nama, role FROM users WHERE id = ?');
    $stmt -> bind_param('i',$_SESSION['user']['id']);
    $stmt -> execute();
    $akun = $stmt -> get_result() -> fetch_assoc();
    if(!$akun) {
        session_destroy();
        kirim(['pesan' => 'Akun sudah tidak ada, silakan login lagi'], 401);
    }
    $_SESSION['user'] = $akun;

    if($role && $_SESSION['user']['id'] !== $role) {
        kirim(['pesan' => 'Akses ditolak'], 403);
    }
    return  $_SESSION['user'];
}

