<?php
require 'koneksi.php';

$user = wajib_login();

$sql = 'SELECT k.*, k.kuota_maksimal - COUNT(u.id) AS sisa_kuota
        FROM kelas k
        LEFT JOIN users u ON u.kelas_id = k.id
        GROUP BY k.id';

// Admin melihat semua kelas
if ($user['role'] === 'admin') {
    $stmt = $db->prepare($sql . ' ORDER BY k.tanggal');
    $stmt->execute();
    kirim($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
}

// Siswa: cari kelas asalnya
$stmt = $db->prepare('SELECT k.* FROM users u JOIN kelas k ON k.id = u.kelas_id WHERE u.id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$asal = $stmt->get_result()->fetch_assoc();

if (!$asal) {
    kirim(['kelas_asli' => null, 'tersedia' => []]);
}

// Kelas selevel, bukan kelas sendiri, dan masih ada kuota
$stmt = $db->prepare("SELECT * FROM ($sql) AS t
                      WHERE level = ? AND id <> ? AND sisa_kuota > 0
                      ORDER BY tanggal");
$stmt->bind_param('si', $asal['level'], $asal['id']);
$stmt->execute();

kirim([
    'kelas_asli' => $asal,
    'tersedia' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC),
]);
