<?php
require 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kirim(['pesan' => 'Gunakan metode POST'], 405);
}

$data = input();
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$stmt = $db -> prepare('SELECT * FROM users WHERE username = ?');
$stmt -> bind_param('s', $username);
$stmt -> execute();
$user = $stmt -> get_result() -> fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    kirim(['pesan' => 'Username atau password salah'], 401);
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => $user['id'],
    'nama' => $user['nama'],
    'role' => $user['role'],
];
kirim($_SESSION['user']);