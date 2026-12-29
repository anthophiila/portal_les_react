<?php
require 'koneksi.php';

$user = wajib_login();
$metode = $_SERVER['REQUEST_METHOD'];
$id = (int) ($_GET['id'] ?? 0);

// Tambah, ubah, dan hapus kelas: khusus admin
if ($metode !== 'GET') {
    wajib_login('admin');

    if ($metode === 'DELETE') {
        try {
            $stmt = $db->prepare('DELETE FROM kelas WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1451) throw $e;
            kirim(['pesan' => 'Kelas masih punya siswa atau riwayat pengajuan'], 409);
        }
        if ($stmt->affected_rows === 0) kirim(['pesan' => 'Kelas tidak ditemukan'], 404);
        kirim(['pesan' => 'Kelas dihapus']);
    }

    if ($metode !== 'POST' && $metode !== 'PUT') kirim(['pesan' => 'Metode tidak didukung'], 405);

    $data = input();
    $nama = trim($data['nama_kelas'] ?? '');
    $level = $data['level'] ?? '';
    $tanggal = $data['tanggal'] ?? '';
    $waktu = trim($data['waktu_sesi'] ?? '');
    $kuota = (int) ($data['kuota_maksimal'] ?? 0);

    if ($nama === '' || $waktu === '' || $kuota < 1
        || !in_array($level, ['Basic', 'Intermediate', 'Advanced'], true)
        || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        kirim(['pesan' => 'Data kelas belum lengkap atau tidak valid'], 422);
    }

    if ($metode === 'POST') {
        $stmt = $db->prepare('INSERT INTO kelas (nama_kelas, level, tanggal, waktu_sesi, kuota_maksimal) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $nama, $level, $tanggal, $waktu, $kuota);
        $stmt->execute();
        kirim(['pesan' => 'Kelas ditambahkan', 'id' => $db->insert_id], 201);
    }

    $stmt = $db->prepare('SELECT COUNT(u.id) AS terisi FROM kelas k LEFT JOIN users u ON u.kelas_id = k.id WHERE k.id = ? GROUP BY k.id');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $lama = $stmt->get_result()->fetch_assoc();
    if (!$lama) kirim(['pesan' => 'Kelas tidak ditemukan'], 404);
    if ($kuota < $lama['terisi']) kirim(['pesan' => 'Kuota lebih kecil dari jumlah siswa'], 422);

    $stmt = $db->prepare('UPDATE kelas SET nama_kelas = ?, level = ?, tanggal = ?, waktu_sesi = ?, kuota_maksimal = ? WHERE id = ?');
    $stmt->bind_param('ssssii', $nama, $level, $tanggal, $waktu, $kuota, $id);
    $stmt->execute();
    kirim(['pesan' => 'Kelas diubah']);
}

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