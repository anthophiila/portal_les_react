<?php
require 'koneksi.php';

wajib_login('admin');
$metode = $_SERVER['REQUEST_METHOD'];
$id = (int) ($_GET['id'] ?? 0);

if ($metode === 'GET') {
    $stmt = $db->prepare("SELECT u.id, u.nama, u.username, u.kelas_id, k.nama_kelas
                        FROM users u LEFT JOIN kelas k ON k.id = u.kelas_id
                        WHERE u.role = 'siswa' ORDER BY u.nama");
    $stmt->execute();
    kirim($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
}

// Untuk ubah dan hapus, pastikan siswanya ada
if ($metode === 'PUT' || $metode === 'DELETE') {
    $stmt = $db->prepare("SELECT kelas_id FROM users WHERE id = ? AND role = 'siswa'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $lama = $stmt->get_result()->fetch_assoc();
    if (!$lama) kirim(['pesan' => 'Siswa tidak ditemukan'], 404);
}

if ($metode === 'DELETE') {
    // Pengajuan milik siswa ini ikut terhapus (ON DELETE CASCADE)
    $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    kirim(['pesan' => 'Siswa dihapus']);
}

if ($metode !== 'POST' && $metode !== 'PUT') kirim(['pesan' => 'Metode tidak didukung'], 405);

$data = input();
$nama = trim($data['nama'] ?? '');
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$kelas_id = empty($data['kelas_id']) ? null : (int) $data['kelas_id'];

if ($nama === '' || $username === '') kirim(['pesan' => 'Nama dan username wajib diisi'], 422);

// Password wajib saat tambah, boleh kosong saat ubah
if (($metode === 'POST' || $password !== '') && strlen($password) < 6) {
    kirim(['pesan' => 'Password minimal 6 karakter'], 422);
}

// Cek kuota kalau siswa masuk ke kelas baru
if ($kelas_id !== null && ($metode === 'POST' || $lama['kelas_id'] !== $kelas_id)) {
    $stmt = $db->prepare('SELECT k.kuota_maksimal - COUNT(u.id) AS sisa FROM kelas k
                        LEFT JOIN users u ON u.kelas_id = k.id WHERE k.id = ? GROUP BY k.id');
    $stmt->bind_param('i', $kelas_id);
    $stmt->execute();
    $kelas = $stmt->get_result()->fetch_assoc();
    if (!$kelas || $kelas['sisa'] < 1) kirim(['pesan' => 'Kelas tidak ada atau sudah penuh'], 422);
}

try {
    if ($metode === 'POST') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (nama, username, password, role, kelas_id) VALUES (?, ?, ?, 'siswa', ?)");
        $stmt->bind_param('sssi', $nama, $username, $hash, $kelas_id);
        $stmt->execute();
        kirim(['pesan' => 'Siswa ditambahkan', 'id' => $db->insert_id], 201);
    }

    $stmt = $db->prepare('UPDATE users SET nama = ?, username = ?, kelas_id = ? WHERE id = ?');
    $stmt->bind_param('ssii', $nama, $username, $kelas_id, $id);
    $stmt->execute();

    if ($password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $id);
        $stmt->execute();
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() !== 1062) throw $e;
    kirim(['pesan' => 'Username sudah dipakai'], 409);
}
kirim(['pesan' => 'Siswa diubah']);
