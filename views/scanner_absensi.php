<?php
require_once __DIR__ . '/../config/database.php';
$sesiList = $pdo->query("SELECT * FROM tb_jadwal_sesi ORDER BY id_sesi ASC")->fetchAll();
$riwayat  = $pdo->query("
    SELECT a.waktu_scan, a.status, s.nis, s.nama_siswa, k.nama_kelas 
    FROM tb_absensi a
    JOIN tb_siswa s ON a.nis = s.nis
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    WHERE a.tanggal = CURDATE()
    ORDER BY a.id_absensi DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner QR — E-Campus Absensi MTI Paninggahan</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; margin: 0; color: #1e293b; }
        .topbar { background: linear-gradient(135deg, #0f4c81, #1e3a8a); color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-size: 0.85rem; background: rgba(255,255,255,0.16); padding: 6px 12px; border-radius: 8px; }
        .container { max-width: 1200px; margin: 24px auto; padding: 0 20px; display: grid; grid-template-columns: 1.4fr 1fr; gap: 22px; }
        .card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 4px 14px rgba(15,23,42,0.06); border: 1px solid #e2e8f0; }
        .card-title { font-weight: 700; font-size: 1rem; color: #0f4c81; margin-bottom: 14px; display: flex; justify-content: space-between; }
        select { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.95rem; margin-bottom: 14px; background: #f8fafc; }
        #reader { width: 100%; border-radius: 10px; overflow: hidden; border: 2px dashed #94a3b8; }
        .status-box { padding: 18px; border-radius: 12px; background: #f8fafc; border-left: 5px solid #0f4c81; margin-bottom: 18px; }
        .status-box.success { background: #ecfdf5; border-left-color: #10b981; }
        .status-box.warning { background: #fffbeb; border-left-color: #f59e0b; }
        .status-box.error { background: #fef2f2; border-left-color: #ef4444; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; color: #fff; }
        .pill-hadir { background: #10b981; }
        .pill-terlambat { background: #f59e0b; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 9px 10px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #475569; }
    </style>
</head>
<body>
    <div class="topbar">
        <strong>PORTAL ABSENSI TERPUSAT — MTI PANINGGAHAN</strong>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>
    <div class="container">
        <div class="card">
            <div class="card-title">
                <span>1. Pemindai Kartu Pelajar QR Code</span>
                <span id="clock" style="font-family: monospace;"></span>
            </div>
            <label for="id_sesi" style="font-size:0.85rem; font-weight:600; display:block; margin-bottom:6px;">Pilih Sesi Absensi Aktif:</label>
            <select id="id_sesi">
                <?php foreach ($sesiList as $s): ?>
                    <option value="<?= $s['id_sesi'] ?>">
                        <?= htmlspecialchars($s['nama_sesi']) ?> (Batas: <?= substr($s['batas_terlambat'], 0, 5) ?> WIB)
                    </option>
                <?php endforeach; ?>
            </select>
            <div id="reader"></div>
        </div>

        <div class="card">
            <div class="card-title">2. Hasil Pemindaian Terakhir</div>
            <div id="resultBox" class="status-box">
                <strong>Siap Memindai...</strong>
                <p style="margin:6px 0 0; font-size:0.9rem; color:#475569;">Arahkan QR Code pada Kartu Pelajar siswa ke depan kamera.</p>
            </div>
            <div class="card-title">5 Siswa Terakhir Tercatat Hari Ini</div>
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th></tr>
                </thead>
                <tbody id="logTable">
                    <?php foreach ($riwayat as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['waktu_scan']) ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_siswa']) ?></strong><br><small><?= $r['nis'] ?></small></td>
                            <td><?= htmlspecialchars($r['nama_kelas']) ?></td>
                            <td><span class="pill <?= $r['status'] === 'Hadir' ? 'pill-hadir' : 'pill-terlambat' ?>"><?= $r['status'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        setInterval(() => { document.getElementById('clock').textContent = new Date().toLocaleTimeString('id-ID'); }, 1000);
        let isProcessing = false;
        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;
            const formData = new FormData();
            formData.append('kode_qr', decodedText);
            formData.append('id_sesi', document.getElementById('id_sesi').value);
            fetch('../controllers/AbsensiController.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(res => {
                    const box = document.getElementById('resultBox');
                    box.className = 'status-box ' + res.status;
                    if (res.status === 'success') {
                        const d = res.data;
                        const badgeClass = d.kehadiran === 'Hadir' ? 'pill-hadir' : 'pill-terlambat';
                        box.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;"><strong style="font-size:1.05rem;">${d.nama_siswa}</strong><span class="pill ${badgeClass}">${d.kehadiran}</span></div><p style="margin:6px 0 0;font-size:0.9rem;">NIS: <b>${d.nis}</b> • Kelas: <b>${d.kelas}</b> • Pukul: <b>${d.waktu_scan}</b></p>`;
                        document.getElementById('logTable').insertAdjacentHTML('afterbegin', `<tr><td>${d.waktu_scan}</td><td><strong>${d.nama_siswa}</strong><br><small>${d.nis}</small></td><td>${d.kelas}</td><td><span class="pill ${badgeClass}">${d.kehadiran}</span></td></tr>`);
                    } else {
                        box.innerHTML = `<strong>Perhatian</strong><p style="margin:6px 0 0;font-size:0.9rem;">${res.message}</p>`;
                    }
                    setTimeout(() => { isProcessing = false; }, 2200);
                })
                .catch(() => { isProcessing = false; });
        }
        const scanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: { width: 240, height: 240 } }, false);
        scanner.render(onScanSuccess);
    </script>
</body>
</html>
