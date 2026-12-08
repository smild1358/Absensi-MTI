<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$namaUser    = $_SESSION['nama_lengkap'] ?? 'Petugas Piket';
$roleUser    = strtolower((string)($_SESSION['role'] ?? 'piket'));
$isAdmin     = ($roleUser === 'admin');
$isOrtuSiswa = in_array($roleUser, ['ortu', 'siswa'], true);
$nisTerkunci = (string)($_SESSION['nis_terkait'] ?? '20261001');

$bulanInput = trim($_GET['bulan'] ?? date('Y-m'));
$bulan = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulanInput) ? $bulanInput : date('Y-m');

if ($isOrtuSiswa) {
    $stmt = $pdo->prepare("
        SELECT s.nis, s.nama_siswa, k.nama_kelas,
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) AS jml_hadir,
            SUM(CASE WHEN a.status = 'Terlambat' THEN 1 ELSE 0 END) AS jml_terlambat,
            SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) AS jml_sakit,
            SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) AS jml_izin,
            SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) AS jml_alpa
        FROM tb_siswa s
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        LEFT JOIN tb_absensi a ON s.nis = a.nis AND DATE_FORMAT(a.tanggal, '%Y-%m') = ?
        WHERE s.status_aktif = 1 AND s.nis = ?
        GROUP BY s.nis, s.nama_siswa, k.nama_kelas
        ORDER BY s.nis ASC
    ");
    $stmt->execute([$bulan, $nisTerkunci]);
} else {
    $stmt = $pdo->prepare("
        SELECT s.nis, s.nama_siswa, k.nama_kelas,
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) AS jml_hadir,
            SUM(CASE WHEN a.status = 'Terlambat' THEN 1 ELSE 0 END) AS jml_terlambat,
            SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) AS jml_sakit,
            SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) AS jml_izin,
            SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) AS jml_alpa
        FROM tb_siswa s
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        LEFT JOIN tb_absensi a ON s.nis = a.nis AND DATE_FORMAT(a.tanggal, '%Y-%m') = ?
        WHERE s.status_aktif = 1
        GROUP BY s.nis, s.nama_siswa, k.nama_kelas
        ORDER BY s.nis ASC
    ");
    $stmt->execute([$bulan]);
}
$rekap = $stmt->fetchAll();

$totalH = 0;
$totalT = 0;
$totalS = 0;
$totalI = 0;
$totalA = 0;
foreach ($rekap as $rowItem) {
    $totalH += (int)($rowItem['jml_hadir'] ?? 0);
    $totalT += (int)($rowItem['jml_terlambat'] ?? 0);
    $totalS += (int)($rowItem['jml_sakit'] ?? 0);
    $totalI += (int)($rowItem['jml_izin'] ?? 0);
    $totalA += (int)($rowItem['jml_alpa'] ?? 0);
}
$grandTotal = $totalH + $totalT + $totalS + $totalI + $totalA;
$grandPersen = $grandTotal > 0 ? round((($totalH + $totalT) / $grandTotal) * 100) . '%' : '0%';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Kehadiran — MTI Paninggahan</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
            --amber-main: #d97706;
            --amber-soft: #fffbeb;
            --danger-main: #dc2626;
            --danger-soft: #fef2f2;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-300: #cbd5e1;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            background:
                radial-gradient(circle at 12% 0%, rgba(5, 150, 105, 0.08), transparent 36%),
                radial-gradient(circle at 88% 10%, rgba(15, 76, 129, 0.08), transparent 40%),
                var(--slate-100);
            color: var(--slate-900);
            line-height: 1.5;
        }
        .topbar {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 62%, var(--navy-deep) 100%);
            color: #ffffff;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16);
            position: relative;
        }
        .topbar::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #38bdf8, #059669);
        }
        .brand-title {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.2px;
        }
        .brand-pill {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .brand-sub { font-size: 0.8rem; opacity: 0.88; margin-top: 2px; }
        .user-box { text-align: right; font-size: 0.85rem; }
        .logout-link {
            display: inline-block;
            margin-top: 4px;
            color: #fde68a;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 2px 9px;
            border-radius: 6px;
            background: rgba(0, 0, 0, 0.22);
            transition: background-color 0.15s ease;
        }
        .logout-link:hover { background: rgba(0, 0, 0, 0.38); }
        .nav {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 0 28px;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .nav a {
            text-decoration: none;
            color: var(--slate-700);
            padding: 13px 14px;
            font-weight: 600;
            font-size: 0.88rem;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
            transition: all 0.18s ease;
        }
        .nav a:hover { color: var(--navy-dark); background: var(--slate-50); }
        .nav a.active {
            color: var(--navy-dark);
            border-bottom-color: var(--emerald-main);
            background: linear-gradient(180deg, transparent 70%, rgba(5, 150, 105, 0.08) 100%);
        }
        .wrap { max-width: 1180px; margin: 26px auto; padding: 0 20px; }
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--slate-200);
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }
        .card-accent::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark));
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
            border: none;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid rgba(15, 76, 129, 0.3); outline-offset: 2px; }
        .btn-primary {
            background: linear-gradient(90deg, var(--navy-dark), var(--navy-deep));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 76, 129, 0.22);
        }
        .btn-emerald {
            background: linear-gradient(90deg, var(--emerald-dark), var(--emerald-main));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
        }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; }
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--slate-200);
        }
        .filter-form { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .filter-form input[type="month"] {
            padding: 7px 12px;
            border: 1.5px solid var(--slate-300);
            border-radius: 9px;
            font-size: 0.9rem;
            font-family: inherit;
            background: var(--slate-50);
            color: var(--slate-900);
        }
        .filter-form input[type="month"]:focus {
            outline: none;
            border-color: var(--navy-dark);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.12);
        }
        .kop {
            text-align: center;
            border-bottom: 3px double var(--slate-900);
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .kop h2 { margin: 0; font-size: 1.25rem; color: var(--slate-900); letter-spacing: 0.3px; }
        .kop p { margin: 4px 0 0; font-size: 0.86rem; color: var(--slate-500); font-weight: 600; }
        .table-responsive { width: 100%; overflow-x: auto; }
        table.rekap { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        table.rekap th, table.rekap td {
            border: 1px solid var(--slate-300);
            padding: 9px 10px;
            text-align: center;
        }
        table.rekap td.left { text-align: left; }
        table.rekap th {
            background: linear-gradient(90deg, var(--emerald-dark), var(--navy-dark));
            color: #ffffff;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }
        table.rekap tbody tr:hover td { background: var(--slate-50); }
        table.rekap tfoot td {
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            font-weight: 700;
        }
        .legend-note {
            margin-top: 10px;
            font-size: 0.78rem;
            color: var(--slate-500);
        }
        .ttd { margin-top: 38px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 250px; text-align: center; font-size: 0.88rem; color: var(--slate-900); }
        @media (max-width: 640px) {
            .topbar { padding: 14px 18px; }
            .nav { padding: 0 14px; }
            .user-box { text-align: left; }
            .card { padding: 18px 16px; }
        }
        @media print {
            body { background: #ffffff !important; }
            .topbar, .nav, .no-print { display: none !important; }
            .wrap { margin: 0; padding: 0; max-width: 100%; }
            .card { box-shadow: none; border: none; padding: 8px; }
            .card-accent::before { display: none; }
            .table-responsive { overflow: visible; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div>
            <div class="brand-title">
                <span>LAPORAN REKAPITULASI KEHADIRAN</span>
                <span class="brand-pill"><?= $isOrtuSiswa ? 'LAMPIRAN SISWA / ORTU' : 'CETAK & EXPORT PDF' ?></span>
            </div>
            <div class="brand-sub">MTI Paninggahan • Rekapitulasi Kehadiran Bulanan Siswa</div>
        </div>
        <div class="user-box">
            <div><strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars(strtoupper($roleUser), ENT_QUOTES, 'UTF-8') ?>)</div>
            <a href="../controllers/AuthController.php?action=logout" class="logout-link">Keluar Sistem</a>
        </div>
    </header>
    <nav class="nav">
        <a href="dashboard.php">Dashboard</a>
        <?php if (!$isOrtuSiswa): ?>
            <a href="scanner_absensi.php">Scanner QR Terpusat</a>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <a href="form_siswa.php">Data Siswa &amp; QR</a>
        <?php endif; ?>
        <a href="cetak_kartu.php">Cetak Kartu Pelajar</a>
        <a href="laporan_absensi.php" class="active">Laporan Kehadiran</a>
    </nav>

    <main class="wrap">
        <section class="card card-accent">
            <div class="filter-bar no-print">
                <strong style="color: var(--navy-dark);">
                    <?= $isOrtuSiswa ? 'Unduh / Cetak Lampiran Laporan Kehadiran Siswa' : 'Filter Periode & Cetak Laporan' ?>
                </strong>
                <form method="GET" class="filter-form">
                    <label for="bulan" style="font-size: 0.85rem; font-weight: 600;">Periode Bulan:</label>
                    <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                    <button type="button" onclick="window.print()" class="btn btn-emerald btn-sm">Cetak / Export PDF</button>
                </form>
            </div>

            <div class="kop">
                <h2>MADRASAH TARBIYAH ISLAMIYAH (MTI) PANINGGAHAN</h2>
                <p>LAPORAN REKAPITULASI KEHADIRAN SISWA — PERIODE: <?= htmlspecialchars($bulan, ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div class="table-responsive">
                <table class="rekap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>H</th>
                            <th>T</th>
                            <th>S</th>
                            <th>I</th>
                            <th>A</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr><td colspan="10" style="text-align:center; color:var(--slate-500); padding:20px;">Belum ada data siswa aktif untuk direkap.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($rekap as $r):
                                $h = (int)$r['jml_hadir']; $t = (int)$r['jml_terlambat'];
                                $s = (int)$r['jml_sakit']; $i = (int)$r['jml_izin']; $a = (int)$r['jml_alpa'];
                                $total = $h + $t + $s + $i + $a;
                                $persen = $total > 0 ? round((($h + $t) / $total) * 100) . '%' : '0%';
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars((string)$r['nis'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td class="left"><?= htmlspecialchars((string)$r['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$r['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $h ?></td>
                                <td><?= $t ?></td>
                                <td><?= $s ?></td>
                                <td><?= $i ?></td>
                                <td><?= $a ?></td>
                                <td><strong><?= $persen ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($rekap)): ?>
                    <tfoot>
                        <tr>
                            <td colspan="4">TOTAL KESELURUHAN</td>
                            <td><?= $totalH ?></td>
                            <td><?= $totalT ?></td>
                            <td><?= $totalS ?></td>
                            <td><?= $totalI ?></td>
                            <td><?= $totalA ?></td>
                            <td><?= $grandPersen ?></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <div class="legend-note no-print">
                Keterangan: <strong>H</strong> = Hadir, <strong>T</strong> = Terlambat, <strong>S</strong> = Sakit, <strong>I</strong> = Izin, <strong>A</strong> = Alpa.
            </div>

            <div class="ttd">
                <div class="ttd-box">
                    <div>Paninggahan, <?= date('d F Y') ?></div>
                    <div>Kepala Madrasah,</div>
                    <div style="height: 64px;"></div>
                    <div><strong><u>Kepala MTI Paninggahan</u></strong></div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>