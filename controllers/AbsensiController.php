<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan']);
    exit;
}

$kode_qr = trim($_POST['kode_qr'] ?? '');
$id_sesi = (int)($_POST['id_sesi'] ?? 1);
$id_user = (int)($_SESSION['id_user'] ?? 2);
$tanggal = date('Y-m-d');
$waktu   = date('H:i:s');

if ($kode_qr === '') {
    echo json_encode(['status' => 'error', 'message' => 'QR Code kosong atau tidak terbaca.']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT s.nis, s.nama_siswa, s.jenis_kelamin, k.nama_kelas 
    FROM tb_siswa s 
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
    WHERE s.kode_qr = ? AND s.status_aktif = 1
");
$stmt->execute([$kode_qr]);
$siswa = $stmt->fetch();

if (!$siswa) {
    echo json_encode(['status' => 'error', 'message' => 'Kartu Pelajar tidak terdaftar atau nonaktif!']);
    exit;
}

$cek = $pdo->prepare("SELECT waktu_scan, status FROM tb_absensi WHERE nis = ? AND id_sesi = ? AND tanggal = ?");
$cek->execute([$siswa['nis'], $id_sesi, $tanggal]);
if ($existing = $cek->fetch()) {
    echo json_encode([
        'status'  => 'warning',
        'message' => "{$siswa['nama_siswa']} sudah tercatat ({$existing['status']}) pukul {$existing['waktu_scan']}."
    ]);
    exit;
}

$sesiStmt = $pdo->prepare("SELECT batas_terlambat FROM tb_jadwal_sesi WHERE id_sesi = ?");
$sesiStmt->execute([$id_sesi]);
$sesi = $sesiStmt->fetch();

$status_hadir = ($sesi && $waktu > $sesi['batas_terlambat']) ? 'Terlambat' : 'Hadir';

$insert = $pdo->prepare("
    INSERT INTO tb_absensi (nis, id_sesi, id_user, tanggal, waktu_scan, status) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$insert->execute([$siswa['nis'], $id_sesi, $id_user, $tanggal, $waktu, $status_hadir]);

echo json_encode([
    'status'  => 'success',
    'message' => 'Absensi berhasil dicatat!',
    'data'    => [
        'nis'        => $siswa['nis'],
        'nama_siswa' => $siswa['nama_siswa'],
        'kelas'      => $siswa['nama_kelas'],
        'waktu_scan' => $waktu,
        'kehadiran'  => $status_hadir
    ]
]);
