<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kirim(['pesan' => 'Gunakan metode POST'], 405);
}

$_SESSION = [];
session_destroy();
kirim(['pesan' => 'Logout berhasil']);