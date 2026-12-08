<?php
session_start();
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
    <title>E-Campus Absensi QR — MTI Paninggahan</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
            --accent: #10b981;
            --warn: #d97706;
            --warn-soft: #fffbeb;
            --danger: #dc2626;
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
            background:
                radial-gradient(circle at 12% 0%, rgba(5, 150, 105, 0.08), transparent 36%),
                radial-gradient(circle at 88% 10%, rgba(15, 76, 129, 0.08), transparent 40%),
                var(--slate-100);
            margin: 0;
            color: var(--slate-900);
            line-height: 1.5;
        }
        .topbar {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 62%, var(--navy-deep) 100%);
            color: #fff;
            padding: 15px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16);
            position: relative;
        }
        .topbar::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), #38bdf8, var(--emerald-main));
        }
        .topbar h1 { font-size: 1.12rem; font-weight: 800; margin: 0; letter-spacing: 0.3px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .badge-campus {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .nav-pill {
            text-decoration: none;
            color: #ffffff;
            background: rgba(0, 0, 0, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            transition: background-color 0.15s ease;
        }
        .nav-pill:hover { background: rgba(0, 0, 0, 0.36); }
        .container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 22px;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--slate-200);
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark));
        }
        .card-title {
            font-weight: 800;
            font-size: 1rem;
            color: var(--navy-dark);
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .clock-badge {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.88rem;
            font-weight: 700;
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid #a7f3d0;
            padding: 3px 10px;
            border-radius: 8px;
        }
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1.5px solid var(--slate-300);
            font-size: 0.94rem;
            font-family: inherit;
            margin-bottom: 14px;
            background: var(--slate-50);
            color: var(--slate-900);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        select:focus {
            outline: none;
            border-color: var(--navy-dark);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.12);
        }
        #reader {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 2px dashed var(--slate-300);
            background: var(--slate-50);
        }
        .status-box {
            padding: 16px 18px;
            border-radius: 12px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-left: 5px solid var(--navy-dark);
            margin-bottom: 18px;
        }
        .status-box.success {
            background: var(--emerald-soft);
            border-color: #a7f3d0;
            border-left-color: var(--emerald-main);
        }
        .status-box.warning {
            background: var(--warn-soft);
            border-color: #fde68a;
            border-left-color: var(--warn);
        }
        .status-box.error {
            background: var(--danger-soft);
            border-color: #fecaca;
            border-left-color: var(--danger);
        }
        .pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            color: #fff;
        }
        .pill-hadir { background: var(--emerald-main); }
        .pill-terlambat { background: var(--warn); }
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 9px 10px; text-align: left; border-bottom: 1px solid var(--slate-200); }
        th {
            background: var(--slate-50);
            color: var(--slate-700);
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        tr:hover td { background: var(--slate-50); }
        @media (max-width: 900px) {
            .container { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .topbar { padding: 14px 18px; }
            .card { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>PORTAL ABSENSI TERPUSAT — MTI PANINGGAHAN</h1>
        <div class="topbar-right">
            <span class="badge-campus">E-Campus Kiosk Mode • <?= date('d M Y') ?></span>
            <a href="dashboard.php" class="nav-pill">Dashboard</a>
        </div>
    </div>

    <div class="container">
        <!-- Panel Kiri: Kamera Scanner QR -->
        <div class="card">
            <div class="card-title">
                <span>1. Pemindai Kartu Pelajar QR Code</span>
                <span id="clock" class="clock-badge"></span>
            </div>
            <label for="id_sesi" style="font-size:0.85rem; font-weight:700; color:var(--slate-700); display:block; margin-bottom:6px;">Pilih Sesi Absensi Aktif:</label>
            <select id="id_sesi">
                <?php foreach ($sesiList as $s): ?>
                    <option value="<?= (int)$s['id_sesi'] ?>">
                        <?= htmlspecialchars((string)$s['nama_sesi'], ENT_QUOTES, 'UTF-8') ?> (Batas: <?= htmlspecialchars(substr((string)$s['batas_terlambat'], 0, 5), ENT_QUOTES, 'UTF-8') ?> WIB)
                    </option>
                <?php endforeach; ?>
            </select>
            <div id="reader"></div>
        </div>

        <!-- Panel Kanan: Umpan Balik Visual & Riwayat Scan -->
        <div class="card">
            <div class="card-title">2. Hasil Pemindaian Terakhir</div>
            <div id="resultBox" class="status-box">
                <strong>Siap Memindai...</strong>
                <p style="margin:6px 0 0; font-size:0.9rem; color:var(--slate-500);">Arahkan QR Code pada Kartu Pelajar siswa ke depan kamera.</p>
            </div>

            <div class="card-title" style="margin-top: 10px;">5 Siswa Terakhir Tercatat Hari Ini</div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="logTable">
                        <?php if (empty($riwayat)): ?>
                            <tr><td colspan="4" style="text-align:center; color:var(--slate-500); padding:16px;">Belum ada data scan hari ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$r['waktu_scan'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><strong><?= htmlspecialchars((string)$r['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></strong><br><small><?= htmlspecialchars((string)$r['nis'], ENT_QUOTES, 'UTF-8') ?></small></td>
                                    <td><?= htmlspecialchars((string)$r['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="pill <?= $r['status'] === 'Hadir' ? 'pill-hadir' : 'pill-terlambat' ?>"><?= htmlspecialchars((string)$r['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function updateClock() {
            const el = document.getElementById('clock');
            if (el) el.textContent = new Date().toLocaleTimeString('id-ID');
        }
        updateClock();
        setInterval(updateClock, 1000);

        let isProcessing = false;
        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;

            const idSesi = document.getElementById('id_sesi').value;
            const formData = new FormData();
            formData.append('kode_qr', decodedText);
            formData.append('id_sesi', idSesi);

            fetch('../controllers/AbsensiController.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(res => {
                    const box = document.getElementById('resultBox');
                    const statusClass = ['success', 'warning', 'error'].includes(res.status) ? res.status : '';
                    box.className = 'status-box' + (statusClass ? ' ' + statusClass : '');

                    if (res.status === 'success') {
                        const d = res.data || {};
                        const badgeClass = d.kehadiran === 'Hadir' ? 'pill-hadir' : 'pill-terlambat';
                        box.innerHTML = `
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                                <strong style="font-size:1.05rem;">${escapeHtml(d.nama_siswa)}</strong>
                                <span class="pill ${badgeClass}">${escapeHtml(d.kehadiran)}</span>
                            </div>
                            <p style="margin:6px 0 0; font-size:0.9rem;">NIS: <b>${escapeHtml(d.nis)}</b> • Kelas: <b>${escapeHtml(d.kelas)}</b> • Pukul: <b>${escapeHtml(d.waktu_scan)}</b></p>
                        `;
                        const tbody = document.getElementById('logTable');
                        const emptyRow = tbody.querySelector('td[colspan="4"]');
                        if (emptyRow) emptyRow.parentElement.remove();

                        tbody.insertAdjacentHTML('afterbegin', `
                            <tr>
                                <td>${escapeHtml(d.waktu_scan)}</td>
                                <td><strong>${escapeHtml(d.nama_siswa)}</strong><br><small>${escapeHtml(d.nis)}</small></td>
                                <td>${escapeHtml(d.kelas)}</td>
                                <td><span class="pill ${badgeClass}">${escapeHtml(d.kehadiran)}</span></td>
                            </tr>
                        `);
                        while (tbody.children.length > 5) {
                            tbody.removeElement ? tbody.removeElement(tbody.lastElementChild) : tbody.lastElementChild.remove();
                        }
                    } else {
                        box.innerHTML = `<strong>Perhatian</strong><p style="margin:6px 0 0; font-size:0.9rem;">${escapeHtml(res.message)}</p>`;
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