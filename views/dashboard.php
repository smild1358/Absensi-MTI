<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$namaUser = $_SESSION['nama_lengkap'] ?? 'Petugas Piket';
$roleUser = $_SESSION['role'] ?? 'piket';

$totalSiswa = (int)$pdo->query("SELECT COUNT(*) FROM tb_siswa WHERE status_aktif = 1")->fetchColumn();
$hadirHariIni = (int)$pdo->query("SELECT COUNT(DISTINCT nis) FROM tb_absensi WHERE tanggal = CURDATE() AND status = 'Hadir'")->fetchColumn();
$terlambatHariIni = (int)$pdo->query("SELECT COUNT(DISTINCT nis) FROM tb_absensi WHERE tanggal = CURDATE() AND status = 'Terlambat'")->fetchColumn();
$totalKelas = (int)$pdo->query("SELECT COUNT(*) FROM tb_kelas")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — E-Campus Absensi MTI Paninggahan</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; background: #f1f5f9; color: #1e293b; }
        .topbar { background: linear-gradient(135deg, #064e3b, #0f4c81); color: #fff; padding: 16px 28px; display: flex; justify-content: space-between; align-items: center; }
        .nav { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 0 28px; display: flex; gap: 22px; }
        .nav a { text-decoration: none; color: #334155; padding: 13px 4px; font-weight: 600; font-size: 0.9rem; border-bottom: 3px solid transparent; }
        .nav a.active, .nav a:hover { color: #0f4c81; border-bottom-color: #0f4c81; }
        .wrap { max-width: 1150px; margin: 26px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 4px 12px rgba(15,23,42,0.05); border-top: 4px solid #0f4c81; }
        .stat-card.green { border-top-color: #10b981; }
        .stat-card.amber { border-top-color: #f59e0b; }
        .stat-label { font-size: 0.82rem; color: #64748b; font-weight: 600; }
        .stat-num { font-size: 2rem; font-weight: 800; margin-top: 6px; color: #0f172a; }
        .panel { background: #fff; border-radius: 14px; padding: 22px; box-shadow: 0 4px 12px rgba(15,23,42,0.05); }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; background: #0f4c81; color: #fff; margin-right: 10px; }
        .btn.green { background: #059669; }
    </style>
</head>
<body>
    <div class="topbar">
        <div>
            <strong>E-CAMPUS ABSENSI TERPUSAT — MTI PANINGGAHAN</strong>
            <div style="font-size:0.8rem; opacity:0.85;">Solusi Absensi Berbasis QR Code Kartu Pelajar</div>
        </div>
        <div style="text-align:right; font-size:0.85rem;">
            <div><?= htmlspecialchars($namaUser) ?> (<?= htmlspecialchars(strtoupper($roleUser)) ?>)</div>
            <a href="../controllers/AuthController.php?action=logout" style="color:#fde68a; text-decoration:none; font-size:0.78rem;">Keluar</a>
        </div>
    </div>
    <div class="nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="scanner_absensi.php">Scanner QR Terpusat</a>
        <a href="form_siswa.php">Data Siswa & QR</a>
        <a href="cetak_kartu.php">Cetak Kartu Pelajar</a>
        <a href="laporan_absensi.php">Laporan Kehadiran</a>
    </div>
    <div class="wrap">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">TOTAL SISWA AKTIF</div>
                <div class="stat-num"><?= $totalSiswa ?></div>
            </div>
            <div class="stat-card green">
                <div class="stat-label">HADIR TEPAT WAKTU (HARI INI)</div>
                <div class="stat-num"><?= $hadirHariIni ?></div>
            </div>
            <div class="stat-card amber">
                <div class="stat-label">TERLAMBAT (HARI INI)</div>
                <div class="stat-num"><?= $terlambatHariIni ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">JUMLAH ROMBEL / KELAS</div>
                <div class="stat-num"><?= $totalKelas ?></div>
            </div>
        </div>
        <div class="panel">
            <h3 style="margin-top:0; color:#0f4c81;">Akses Cepat Modul Sistem</h3>
            <p style="color:#475569; font-size:0.92rem;">Gunakan halaman pemindai terpusat di pos piket/gerbang madrasah agar siswa tidak bergantung pada gawai pribadi.</p>
            <a href="scanner_absensi.php" class="btn green">Buka Scanner QR Code</a>
            <a href="form_siswa.php" class="btn">Kelola Siswa & Generate QR</a>
            <a href="laporan_absensi.php" class="btn">Lihat Rekap Laporan</a>
        </div>
    </div>
</body>
</html>
