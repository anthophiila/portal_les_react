<?php
require 'koneksi.php';

$user = wajib_login();
$metode = $_SERVER['REQUEST_METHOD'];

if ($metode === 'GET') {
    $sql = 'SELECT p.*, u.nama AS nama_siswa,
                   a.nama_kelas AS kelas_lama, b.nama_kelas AS kelas_pengganti
            FROM pengajuan p
            JOIN users u ON u.id = p.siswa_id
            JOIN kelas a ON a.id = p.kelas_lama_id
            JOIN kelas b ON b.id = p.kelas_pengganti_id';

    // Siswa hanya melihat miliknya, admin melihat semua
    if ($user['role'] === 'siswa') {
        $stmt = $db->prepare($sql . ' WHERE p.siswa_id = ? ORDER BY p.id DESC');
        $stmt->bind_param('i', $user['id']);
    } else {
        $stmt = $db->prepare($sql . ' ORDER BY p.id DESC');
    }
    $stmt->execute();
    kirim($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
}

// Edit alasan atau batalkan: hanya milik sendiri dan masih Pending
if ($metode === 'PUT' || $metode === 'DELETE') {
    wajib_login('siswa');
    $id = (int) ($_GET['id'] ?? 0);

    if ($metode === 'DELETE') {
        $stmt = $db->prepare("DELETE FROM pengajuan WHERE id = ? AND siswa_id = ? AND status = 'Pending'");
        $stmt->bind_param('ii', $id, $user['id']);
        $stmt->execute();
        if ($stmt->affected_rows === 0) kirim(['pesan' => 'Pengajuan tidak bisa dibatalkan'], 409);
        kirim(['pesan' => 'Pengajuan dibatalkan']);
    }

    $alasan = trim(input()['alasan'] ?? '');
    if ($alasan === '') kirim(['pesan' => 'Alasan wajib diisi'], 422);

    $stmt = $db->prepare("SELECT id FROM pengajuan WHERE id = ? AND siswa_id = ? AND status = 'Pending'");
    $stmt->bind_param('ii', $id, $user['id']);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) kirim(['pesan' => 'Pengajuan tidak bisa diubah'], 409);

    $stmt = $db->prepare("UPDATE pengajuan SET alasan = ? WHERE id = ? AND status = 'Pending'");
    $stmt->bind_param('si', $alasan, $id);
    $stmt->execute();
    kirim(['pesan' => 'Pengajuan diubah']);
}

if ($metode !== 'POST') kirim(['pesan' => 'Metode tidak didukung'], 405);

wajib_login('siswa');

// Pakai $_POST (FormData) supaya nanti bisa ditambah upload file
$kelas_id = (int) ($_POST['kelas_id'] ?? 0);
$alasan = trim($_POST['alasan'] ?? '');
if ($alasan === '') kirim(['pesan' => 'Alasan wajib diisi'], 422);

$stmt = $db->prepare('SELECT k.id, k.level FROM users u JOIN kelas k ON k.id = u.kelas_id WHERE u.id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$asal = $stmt->get_result()->fetch_assoc();
if (!$asal) kirim(['pesan' => 'Kamu belum punya kelas'], 422);

$stmt = $db->prepare('SELECT k.id, k.level, k.kuota_maksimal - COUNT(u.id) AS sisa
                      FROM kelas k LEFT JOIN users u ON u.kelas_id = k.id
                      WHERE k.id = ? GROUP BY k.id');
$stmt->bind_param('i', $kelas_id);
$stmt->execute();
$tujuan = $stmt->get_result()->fetch_assoc();

if (!$tujuan || $tujuan['id'] === $asal['id']
    || $tujuan['level'] !== $asal['level'] || $tujuan['sisa'] < 1) {
    kirim(['pesan' => 'Kelas pengganti tidak tersedia'], 422);
}

// Satu siswa hanya boleh punya satu pengajuan Pending
$stmt = $db->prepare("SELECT id FROM pengajuan WHERE siswa_id = ? AND status = 'Pending'");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) {
    kirim(['pesan' => 'Masih ada pengajuan yang menunggu persetujuan'], 409);
}

$stmt = $db->prepare('INSERT INTO pengajuan (siswa_id, kelas_lama_id, kelas_pengganti_id, alasan) VALUES (?, ?, ?, ?)');
$stmt->bind_param('iiis', $user['id'], $asal['id'], $kelas_id, $alasan);
$stmt->execute();
kirim(['pesan' => 'Pengajuan terkirim', 'id' => $db->insert_id], 201);
