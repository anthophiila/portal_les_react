<?php
require 'koneksi.php';

wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') kirim(['pesan' => 'Gunakan metode POST'], 405);

$id = (int) ($_GET['id'] ?? 0);
$data = input();
$aksi = $data['aksi'] ?? '';
$alasan = trim($data['alasan'] ?? '');

if ($aksi !== 'terima' && $aksi !== 'tolak') kirim(['pesan' => 'Aksi tidak dikenal'], 422);
if ($aksi === 'tolak' && $alasan === '') kirim(['pesan' => 'Alasan penolakan wajib diisi'], 422);

// Transaksi: semua perubahan jadi, atau tidak sama sekali
$db->begin_transaction();

$stmt = $db->prepare('SELECT * FROM pengajuan WHERE id = ? FOR UPDATE');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) kirim(['pesan' => 'Pengajuan tidak ditemukan'], 404);
if ($p['status'] !== 'Pending') kirim(['pesan' => 'Pengajuan sudah diproses'], 409);

if ($aksi === 'tolak') {
    $stmt = $db->prepare("UPDATE pengajuan SET status = 'Rejected', alasan_penolakan = ? WHERE id = ?");
    $stmt->bind_param('si', $alasan, $id);
    $stmt->execute();
    $db->commit();
    kirim(['pesan' => 'Pengajuan ditolak']);
}

// Kunci kelas tujuan, lalu cek kuota
$stmt = $db->prepare('SELECT kuota_maksimal FROM kelas WHERE id = ? FOR UPDATE');
$stmt->bind_param('i', $p['kelas_pengganti_id']);
$stmt->execute();
$kuota = $stmt->get_result()->fetch_assoc()['kuota_maksimal'];

$stmt = $db->prepare('SELECT COUNT(*) AS terisi FROM users WHERE kelas_id = ? FOR UPDATE');
$stmt->bind_param('i', $p['kelas_pengganti_id']);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()['terisi'] >= $kuota) kirim(['pesan' => 'Kelas pengganti sudah penuh'], 409);

// Pindahkan siswa, hanya kalau masih di kelas lamanya
$stmt = $db->prepare('UPDATE users SET kelas_id = ? WHERE id = ? AND kelas_id = ?');
$stmt->bind_param('iii', $p['kelas_pengganti_id'], $p['siswa_id'], $p['kelas_lama_id']);
$stmt->execute();
if ($stmt->affected_rows === 0) kirim(['pesan' => 'Kelas siswa sudah berubah, tolak pengajuan ini'], 409);

$stmt = $db->prepare("UPDATE pengajuan SET status = 'Accepted' WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$db->commit();
kirim(['pesan' => 'Pengajuan diterima']);
