<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$namaUser   = $_SESSION['nama_lengkap'] ?? 'Petugas Piket';
$roleUser   = strtolower((string)($_SESSION['role'] ?? 'piket'));
$nisTerkait = (string)($_SESSION['nis_terkait'] ?? '20261001');

$isAdmin      = ($roleUser === 'admin');
$isOrtuSiswa  = in_array($roleUser, ['ortu', 'siswa'], true);
$isGuruPiket  = !$isAdmin && !$isOrtuSiswa;

$totalSiswa = (int)$pdo->query("SELECT COUNT(*) FROM tb_siswa WHERE status_aktif = 1")->fetchColumn();
$hadirHariIni = (int)$pdo->query("SELECT COUNT(DISTINCT nis) FROM tb_absensi WHERE tanggal = CURDATE() AND status = 'Hadir'")->fetchColumn();
$terlambatHariIni = (int)$pdo->query("SELECT COUNT(DISTINCT nis) FROM tb_absensi WHERE tanggal = CURDATE() AND status = 'Terlambat'")->fetchColumn();
$totalKelas = (int)$pdo->query("SELECT COUNT(*) FROM tb_kelas")->fetchColumn();

if ($isOrtuSiswa) {
    $stmtRiwayat = $pdo->prepare("
        SELECT a.waktu_scan, a.status, s.nis, s.nama_siswa, k.nama_kelas, j.nama_sesi
        FROM tb_absensi a
        JOIN tb_siswa s ON a.nis = s.nis
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        JOIN tb_jadwal_sesi j ON a.id_sesi = j.id_sesi
        WHERE a.tanggal = CURDATE() AND a.nis = ?
        ORDER BY a.id_absensi DESC LIMIT 6
    ");
    $stmtRiwayat->execute([$nisTerkait]);
    $riwayatTerbaru = $stmtRiwayat->fetchAll();
} else {
    $riwayatTerbaru = $pdo->query("
        SELECT a.waktu_scan, a.status, s.nis, s.nama_siswa, k.nama_kelas, j.nama_sesi
        FROM tb_absensi a
        JOIN tb_siswa s ON a.nis = s.nis
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        JOIN tb_jadwal_sesi j ON a.id_sesi = j.id_sesi
        WHERE a.tanggal = CURDATE()
        ORDER BY a.id_absensi DESC LIMIT 6
    ")->fetchAll();
}

$hariIndo = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
];
$bulanIndo = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];
$tanggalLabel = ($hariIndo[date('l')] ?? date('l')) . ', ' . date('d') . ' ' . ($bulanIndo[(int)date('n')] ?? date('M')) . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — E-Campus Absensi MTI Paninggahan</title>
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
        .role-banner {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-left: 5px solid var(--emerald-main);
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .role-banner.admin-mode { border-left-color: var(--navy-deep); }
        .role-banner.viewer-mode { border-left-color: var(--amber-main); }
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
        .card-title {
            margin: 0 0 14px;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--navy-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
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
        .btn-outline {
            background: #ffffff;
            color: var(--navy-dark);
            border: 1.5px solid var(--slate-300);
        }
        .btn-outline:hover { background: var(--slate-50); }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; }
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid var(--slate-200); }
        th {
            background: var(--slate-50);
            color: var(--slate-700);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        tr:hover td { background: var(--slate-50); }
        .pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .pill-hadir { background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #a7f3d0; }
        .pill-terlambat { background: var(--amber-soft); color: #92400e; border: 1px solid #fde68a; }
        .pill-izin { background: #eff6ff; color: var(--navy-dark); border: 1px solid #bfdbfe; }
        .pill-alpa { background: var(--danger-soft); color: var(--danger-main); border: 1px solid #fecaca; }
        .pill-info { background: #eff6ff; color: var(--navy-dark); border: 1px solid #bfdbfe; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--slate-200);
            border-top: 4px solid var(--navy-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08); }
        .stat-card.green { border-top-color: var(--emerald-main); }
        .stat-card.amber { border-top-color: var(--amber-main); }
        .stat-card.deep { border-top-color: var(--navy-deep); }
        .stat-label { font-size: 0.78rem; color: var(--slate-500); font-weight: 700; letter-spacing: 0.3px; }
        .stat-num { font-size: 2rem; font-weight: 800; margin-top: 4px; color: var(--slate-900); line-height: 1.1; }
        .stat-sub { font-size: 0.76rem; color: var(--slate-500); margin-top: 4px; }
        .stat-badge {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.9rem;
            background: #eff6ff; color: var(--navy-dark);
            flex-shrink: 0;
        }
        .stat-card.green .stat-badge { background: var(--emerald-soft); color: var(--emerald-dark); }
        .stat-card.amber .stat-badge { background: var(--amber-soft); color: #92400e; }
        .action-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div>
            <div class="brand-title">
                <span>E-CAMPUS ABSENSI TERPUSAT — MTI PANINGGAHAN</span>
                <span class="brand-pill">
                    <?php if ($isAdmin): ?>
                        ADMINISTRATOR FULL ACCESS
                    <?php elseif ($isOrtuSiswa): ?>
                        PORTAL ORTU &amp; SISWA (READ-ONLY)
                    <?php else: ?>
                        PORTAL UTAMA
                    <?php endif; ?>
                </span>
            </div>
            <div class="brand-sub">Sistem Informasi Absensi Siswa Berbasis QR Code Kartu Pelajar</div>
        </div>
        <div class="user-box">
            <div><strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars(strtoupper($roleUser), ENT_QUOTES, 'UTF-8') ?>)</div>
            <a href="../controllers/AuthController.php?action=logout" class="logout-link">Keluar Sistem</a>
        </div>
    </header>

    <nav class="nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <?php if (!$isOrtuSiswa): ?>
            <a href="scanner_absensi.php">Scanner QR Terpusat</a>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <a href="form_siswa.php">Data Siswa &amp; QR</a>
        <?php endif; ?>
        <a href="cetak_kartu.php?nis=<?= urlencode($nisTerkait) ?>"><?= $isOrtuSiswa ? 'Unduh / Cetak Kartu Pelajar' : 'Cetak Kartu Pelajar' ?></a>
        <a href="laporan_absensi.php"><?= $isOrtuSiswa ? 'Unduh / Cetak Laporan Absensi' : 'Laporan Kehadiran' ?></a>
    </nav>

    <main class="wrap">
        <?php if ($isAdmin): ?>
            <div class="role-banner admin-mode">
                <div>
                    <strong>Mode Administrator Aktif:</strong> Anda memiliki kendali penuh atas data master siswa, pembuatan token QR, pemantauan pemindaian, serta laporan kehadiran madrasah.
                </div>
                <span class="pill pill-info">Akses Penuh Admin</span>
            </div>
        <?php elseif ($isOrtuSiswa): ?>
            <div class="role-banner viewer-mode">
                <div>
                    <strong>Mode Pelihat (Ortu / Siswa):</strong> Tampilan terbatas untuk memantau kehadiran dan mengunduh/mencetak lampiran (Kartu Pelajar jika hilang/rusak &amp; Laporan Absensi). Perubahan data master tidak diizinkan.
                </div>
                <span class="pill pill-terlambat">Read-Only + Lampiran</span>
            </div>
        <?php else: ?>
            <div class="role-banner">
                <div>
                    <strong>Mode Guru Piket / Petugas:</strong> Anda dapat melakukan pemindaian absensi QR dan melihat rekap kehadiran, namun tidak memiliki kendali penuh terhadap pengaturan master sistem.
                </div>
                <span class="pill pill-hadir">Akses Operasional</span>
            </div>
        <?php endif; ?>

        <section class="stats">
            <div class="stat-card">
                <div>
                    <div class="stat-label">TOTAL SISWA AKTIF</div>
                    <div class="stat-num"><?= $totalSiswa ?></div>
                    <div class="stat-sub">Terdaftar dengan QR Code</div>
                </div>
                <div class="stat-badge">SIS</div>
            </div>
            <div class="stat-card green">
                <div>
                    <div class="stat-label">HADIR TEPAT WAKTU</div>
                    <div class="stat-num"><?= $hadirHariIni ?></div>
                    <div class="stat-sub">Tanggal <?= date('d/m/Y') ?></div>
                </div>
                <div class="stat-badge">HDR</div>
            </div>
            <div class="stat-card amber">
                <div>
                    <div class="stat-label">TERLAMBAT HARI INI</div>
                    <div class="stat-num"><?= $terlambatHariIni ?></div>
                    <div class="stat-sub">Melewati batas sesi</div>
                </div>
                <div class="stat-badge">TRL</div>
            </div>
            <div class="stat-card deep">
                <div>
                    <div class="stat-label">JUMLAH ROMBEL / KELAS</div>
                    <div class="stat-num"><?= $totalKelas ?></div>
                    <div class="stat-sub">Tingkat Madrasah</div>
                </div>
                <div class="stat-badge">KLS</div>
            </div>
        </section>

        <section class="card card-accent">
            <h2 class="card-title">
                <span>Akses Cepat Modul Sistem</span>
                <span class="pill pill-info"><?= htmlspecialchars($tanggalLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </h2>

            <?php if ($isOrtuSiswa): ?>
                <p style="color: var(--slate-500); font-size: 0.92rem; margin: 0;">
                    Sebagai Ortu/Siswa, Anda dapat melihat status kehadiran dan mengunduh/mencetak lampiran <strong>Kartu Pelajar</strong> (bila kartu hilang atau rusak tanpa harus melapor atau cetak ulang oleh sekolah) serta <strong>Laporan Absensi</strong>. Data master tidak dapat diunduh atau diubah.
                </p>
                <div class="action-grid">
                    <a href="cetak_kartu.php?nis=<?= urlencode($nisTerkait) ?>" class="btn btn-emerald">Unduh / Cetak Kartu Pelajar</a>
                    <a href="laporan_absensi.php" class="btn btn-primary">Unduh / Cetak Laporan Absensi</a>
                </div>
            <?php else: ?>
                <p style="color: var(--slate-500); font-size: 0.92rem; margin: 0;">
                    Gunakan mode pemindai terpusat di pos piket atau gerbang madrasah agar pencatatan kehadiran berlangsung cepat tanpa bergantung pada ponsel siswa.
                </p>
                <div class="action-grid">
                    <a href="scanner_absensi.php" class="btn btn-emerald">Buka Scanner QR Code</a>
                    <?php if ($isAdmin): ?>
                        <a href="form_siswa.php" class="btn btn-primary">Kelola Siswa &amp; Generate QR</a>
                    <?php endif; ?>
                    <a href="cetak_kartu.php" class="btn btn-outline">Cetak Kartu Pelajar</a>
                    <a href="laporan_absensi.php" class="btn btn-outline">Lihat Rekap Laporan</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2 class="card-title">
                <span><?= $isOrtuSiswa ? 'Aktivitas Kehadiran Siswa Hari Ini' : 'Aktivitas Pemindaian Hari Ini' ?></span>
                <?php if (!$isOrtuSiswa): ?>
                    <a href="scanner_absensi.php" class="btn btn-sm btn-outline">Mode Layar Penuh</a>
                <?php endif; ?>
            </h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Sesi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayatTerbaru)): ?>
                            <tr><td colspan="6" style="text-align:center; color:var(--slate-500); padding:20px;">Belum ada aktivitas pemindaian hari ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($riwayatTerbaru as $r): ?>
                                <?php
                                    $statusVal = (string)($r['status'] ?? '');
                                    $pillClass = match ($statusVal) {
                                        'Hadir'         => 'pill-hadir',
                                        'Terlambat'     => 'pill-terlambat',
                                        'Sakit', 'Izin' => 'pill-izin',
                                        'Alpa'          => 'pill-alpa',
                                        default         => 'pill-info',
                                    };
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars((string)$r['waktu_scan'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td><?= htmlspecialchars((string)$r['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><strong><?= htmlspecialchars((string)$r['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td><?= htmlspecialchars((string)$r['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string)$r['nama_sesi'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="pill <?= $pillClass ?>"><?= htmlspecialchars($statusVal, ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>