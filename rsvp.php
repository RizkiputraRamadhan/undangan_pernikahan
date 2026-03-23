<?php
include 'koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$nama      = trim(mysqli_real_escape_string($conn, $_POST['nama'] ?? ''));
$kehadiran = trim(mysqli_real_escape_string($conn, $_POST['kehadiran'] ?? ''));
$ucapan    = trim(mysqli_real_escape_string($conn, $_POST['ucapan'] ?? ''));

if (empty($nama) || empty($kehadiran) || empty($ucapan)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

if (!in_array($kehadiran, ['Hadir', 'Tidak Hadir'])) {
    echo json_encode(['status' => 'error', 'message' => 'Konfirmasi kehadiran tidak valid']);
    exit;
}

$sql = "INSERT INTO rsvp (nama, kehadiran, ucapan) VALUES ('$nama', '$kehadiran', '$ucapan')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Ucapan berhasil dikirim']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data']);
}
