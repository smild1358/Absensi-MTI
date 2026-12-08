<?php
require_once __DIR__ . '/../config/database.php';
$bulan = $_GET['bulan'] ?? date('Y-m');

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
$rekap = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Kehadiran — MTI Paninggahan</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; background: #f1f5f9; color: #1e293b; }
        .wrap { max-width: 1050px; margin: 24px auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .kop { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .kop h2 { margin: 0; font-size: 1.2rem; }
        .kop p { margin: 2px 0 0; font-size: 0.85rem; color: #475569; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; margin-top: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: center; }
        td.left { text-align: left; }
        th { background: #0f4c81; color: #fff; }
        .ttd { margin-top: 36px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 240px; text-align: center; font-size: 0.88rem; }
        @media print { body { background: #fff; } .no-print { display: none; } .wrap { box-shadow: none; margin: 0; padding: 10px; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <a href="dashboard.php" style="text-decoration:none; color:#0f4c81; font-weight:600;">&larr; Kembali ke Dashboard</a>
            <form method="GET" style="display:flex; gap:8px; align-items:center;">
                <label style="font-size:0.85rem;">Periode:</label>
                <input type="month" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
                <button type="submit" style="padding:6px 12px; background:#0f4c81; color:#fff; border:none; border-radius:6px; cursor:pointer;">Filter</button>
                <button type="button" onclick="window.print()" style="padding:6px 12px; background:#059669; color:#fff; border:none; border-radius:6px; cursor:pointer;">Cetak / Export PDF</button>
            </form>
        </div>
        <div class="kop">
            <h2>MADRASAH TARBIYAH ISLAMIYAH (MTI) PANINGGAHAN</h2>
            <p>LAPORAN REKAPITULASI KEHADIRAN SISWA — PERIODE: <?= htmlspecialchars($bulan) ?></p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th>
                    <th>H</th><th>T</th><th>S</th><th>I</th><th>A</th><th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rekap as $r):
                    $h = (int)$r['jml_hadir']; $t = (int)$r['jml_terlambat'];
                    $s = (int)$r['jml_sakit']; $i = (int)$r['jml_izin']; $a = (int)$r['jml_alpa'];
                    $total = $h + $t + $s + $i + $a;
                    $persen = $total > 0 ? round((($h + $t) / $total) * 100) . '%' : '0%';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['nis']) ?></td>
                    <td class="left"><?= htmlspecialchars($r['nama_siswa']) ?></td>
                    <td><?= htmlspecialchars($r['nama_kelas']) ?></td>
                    <td><?= $h ?></td><td><?= $t ?></td><td><?= $s ?></td><td><?= $i ?></td><td><?= $a ?></td>
                    <td><strong><?= $persen ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="ttd">
            <div class="ttd-box">
                <div>Paninggahan, <?= date('d F Y') ?></div>
                <div>Kepala Madrasah,</div>
                <div style="height:60px;"></div>
                <div><strong><u>Kepala MTI Paninggahan</u></strong></div>
            </div>
        </div>
    </div>
</body>
</html>
