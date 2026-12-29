<?php
require 'koneksi.php';

$user = wajib_login();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT siswa_id, file_bukti FROM pengajuan WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

// Hanya admin atau pemilik pengajuan
if (!$p || ($user['role'] !== 'admin' && $p['siswa_id'] !== $user['id'])) {
    kirim(['pesan' => 'Bukti tidak ditemukan'], 404);
}
$path = __DIR__ . '/uploads/' . basename($p['file_bukti'] ?? '');
if (!$p['file_bukti'] || !is_file($path)) kirim(['pesan' => 'Bukti tidak ditemukan'], 404);

header('Content-Type: ' . mime_content_type($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
