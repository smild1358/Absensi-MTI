<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: text/html; charset=UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Endpoint Absensi QR — Portal Absensi Terpusat MTI Paninggahan</title>
        <style>
            :root {
                --emerald-dark: #064e3b;
                --emerald-main: #059669;
                --emerald-soft: #ecfdf5;
                --navy-dark: #0f4c81;
                --navy-deep: #1e3a8a;
                --slate-900: #0f172a;
                --slate-500: #64748b;
                --slate-200: #e2e8f0;
            }
            *, *::before, *::after { box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 24px 16px;
                color: var(--slate-900);
                background:
                    radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.28), transparent 42%),
                    radial-gradient(circle at 85% 85%, rgba(30, 58, 138, 0.45), transparent 45%),
                    linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 58%, var(--navy-deep) 100%);
            }
            .status-card {
                width: 100%;
                max-width: 450px;
                background: rgba(255, 255, 255, 0.98);
                border-radius: 20px;
                padding: 32px 28px;
                box-shadow: 0 24px 50px rgba(2, 12, 27, 0.35);
                position: relative;
                overflow: hidden;
            }
            .status-card::before {
                content: "";
                position: absolute;
                top: 0; left: 0; right: 0;
                height: 5px;
                background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark), var(--navy-deep));
            }
            .badge {
                display: inline-block;
                background: var(--emerald-soft);
                color: var(--emerald-dark);
                border: 1px solid #a7f3d0;
                font-weight: 700;
                font-size: 0.72rem;
                padding: 4px 10px;
                border-radius: 999px;
                margin-bottom: 12px;
            }
            h1 { margin: 0 0 8px; font-size: 1.35rem; font-weight: 800; color: var(--slate-900); }
            p { margin: 0 0 20px; font-size: 0.9rem; color: var(--slate-500); line-height: 1.55; }
            .actions { display: flex; gap: 10px; flex-wrap: wrap; }
            .btn {
                display: inline-block;
                text-decoration: none;
                padding: 10px 16px;
                border-radius: 10px;
                font-size: 0.88rem;
                font-weight: 700;
            }
            .btn-primary {
                background: linear-gradient(90deg, var(--navy-dark), var(--emerald-main));
                color: #ffffff;
            }
            .btn-outline {
                background: #ffffff;
                color: var(--navy-dark);
                border: 1.5px solid var(--slate-200);
            }
            .meta {
                margin-top: 20px;
                padding-top: 12px;
                border-top: 1px solid var(--slate-200);
                font-size: 0.75rem;
                color: #94a3b8;
                display: flex;
                justify-content: space-between;
            }
        </style>
    </head>
    <body>
        <div class="status-card">
            <span class="badge">E-CAMPUS STYLE • MTI PANINGGAHAN</span>
            <h1>Endpoint Pemrosesan QR Absensi</h1>
            <p>Endpoint ini menerima permintaan <strong>POST</strong> berisi <code>kode_qr</code> dan <code>id_sesi</code> dari pemindai QR Code untuk mencatat kehadiran siswa.</p>
            <div class="actions">
                <a href="../views/scanner_absensi.php" class="btn btn-primary">Buka Scanner QR</a>
                <a href="../views/dashboard.php" class="btn btn-outline">Ke Dashboard</a>
            </div>
            <div class="meta">
                <span>AbsensiController</span>
                <span>MTI Paninggahan</span>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$kode_qr = strtoupper(trim($_POST['kode_qr'] ?? ''));
$id_sesi = (int)($_POST['id_sesi'] ?? 1);
$id_user = (int)($_SESSION['id_user'] ?? 2);
$tanggal = date('Y-m-d');
$waktu   = date('H:i:s');

if ($kode_qr === '') {
    echo json_encode(['status' => 'error', 'message' => 'QR Code kosong atau tidak terbaca.']);
    exit;
}

// Pastikan id_user valid di tb_user (fallback ke id_user yang tersedia jika session kosong/tidak cocok)
$cekUser = $pdo->prepare("SELECT id_user FROM tb_user WHERE id_user = ?");
$cekUser->execute([$id_user]);
if (!$cekUser->fetchColumn()) {
    $fallbackUser = (int)$pdo->query("SELECT id_user FROM tb_user ORDER BY id_user ASC LIMIT 1")->fetchColumn();
    if ($fallbackUser > 0) {
        $id_user = $fallbackUser;
    }
}

// 1. Cari data siswa berdasarkan kode_qr
$stmt = $pdo->prepare("
    SELECT s.nis, s.nama_siswa, s.jenis_kelamin, k.nama_kelas 
    FROM tb_siswa s 
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
    WHERE UPPER(s.kode_qr) = ? AND s.status_aktif = 1
");
$stmt->execute([$kode_qr]);
$siswa = $stmt->fetch();

if (!$siswa) {
    echo json_encode(['status' => 'error', 'message' => 'Kartu Pelajar tidak terdaftar atau nonaktif!']);
    exit;
}

// Pastikan id_sesi valid pada tb_jadwal_sesi
$sesiStmt = $pdo->prepare("SELECT id_sesi, nama_sesi, batas_terlambat FROM tb_jadwal_sesi WHERE id_sesi = ?");
$sesiStmt->execute([$id_sesi]);
$sesi = $sesiStmt->fetch();
if (!$sesi) {
    $sesi = $pdo->query("SELECT id_sesi, nama_sesi, batas_terlambat FROM tb_jadwal_sesi ORDER BY id_sesi ASC LIMIT 1")->fetch();
    if ($sesi) {
        $id_sesi = (int)$sesi['id_sesi'];
    }
}

// 2. Cek duplikasi absensi pada sesi dan tanggal yang sama
$cek = $pdo->prepare("SELECT waktu_scan, status FROM tb_absensi WHERE nis = ? AND id_sesi = ? AND tanggal = ?");
$cek->execute([$siswa['nis'], $id_sesi, $tanggal]);
if ($existing = $cek->fetch()) {
    echo json_encode([
        'status'  => 'warning',
        'message' => "{$siswa['nama_siswa']} sudah tercatat ({$existing['status']}) pukul {$existing['waktu_scan']}."
    ]);
    exit;
}

// 3. Evaluasi batas keterlambatan berdasarkan jadwal sesi
$status_hadir = ($sesi && $waktu > $sesi['batas_terlambat']) ? 'Terlambat' : 'Hadir';

// 4. Simpan transaksi absensi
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
        'kehadiran'  => $status_hadir,
        'sesi'       => $sesi['nama_sesi'] ?? 'Sesi Aktif',
        'tanggal'    => $tanggal
    ]
]);