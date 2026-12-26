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
    return  $_SESSION['user'];
}

