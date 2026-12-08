<?php
$profilSekolah = [
    'nama' => 'Madrasah Tarbiyah Islamiyah (MTI) Paninggahan',
    'jenis' => 'Pondok Pesantren & Lembaga Pendidikan Islam Terpadu',
    'didirikan' => '1969',
    'pendiri' => 'Buya H. Djawaher Arsyad (Tokoh Persatuan Tarbiyah Islamiyah)',
    'lokasi_awal' => 'Surau Tinggi, Jorong Subarang',
    'alamat' => 'Jorong Subarang, Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat',
    'visi' => 'Terwujudnya Generasi Islami, Unggul dalam Prestasi, IMTAQ, dan Peduli Lingkungan',
    'misi' => [
        'Menyelenggarakan pendidikan keislaman dan akademik secara terpadu dan berkelanjutan.',
        'Membina akhlakul karimah, kedisiplinan santri/siswa, serta penghayatan nilai IMTAQ.',
        'Mendorong prestasi akademik maupun non-akademik serta kepedulian terhadap lingkungan.',
        'Memanfaatkan layanan administrasi dan pemantauan kehadiran yang tertib dan terstruktur.'
    ]
];

$katalogLayanan = [
    [
        'kode' => 'JENJANG-01',
        'badge' => 'Tsanawiyah (Kelas 7–9)',
        'judul' => 'Madrasah Tsanawiyah MTI Paninggahan',
        'deskripsi' => 'Pembinaan dasar keislaman, kitab/ilmu agama, dan mata pelajaran umum untuk rombongan belajar VII.1–VII.3, VIII.1–VIII.3, dan IX.1–IX.3.',
        'poin' => '3 Tingkatan • 9 Rombel'
    ],
    [
        'kode' => 'JENJANG-02',
        'badge' => 'Aliyah (Kelas 10–12)',
        'judul' => 'Madrasah Aliyah MTI Paninggahan',
        'deskripsi' => 'Penguatan akademik dan keislaman lanjutan pada peminatan IPA dan IPS untuk kelas X.IPA 1–2, X.IPS 1–2, XI.IPA 1–2, XI.IPS 1–2, XII.IPA 1–2, dan XII.IPS 1–2.',
        'poin' => '3 Tingkatan • 12 Rombel'
    ],
    [
        'kode' => 'LAYANAN-03',
        'badge' => 'Direktori Civitas',
        'judul' => 'Direktori Tingkatan, Kelas & Jabatan',
        'deskripsi' => 'Penelusuran berjenjang seperti struktur folder dan sub-folder untuk melihat nama, foto, kode unik identitas, jabatan/posisi, dan alamat civitas MTI Paninggahan.',
        'poin' => 'Yayasan, Staf, Guru & Siswa'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda &amp; Profil Resmi — MTI Paninggahan</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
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
            color: var(--slate-900);
            background: var(--slate-50);
            line-height: 1.55;
        }
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .nav-brand { display: flex; align-items: center; gap: 10px; font-weight: 800; color: var(--navy-dark); text-decoration: none; }
        .nav-badge {
            background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #a7f3d0;
            font-size: 0.72rem; padding: 3px 9px; border-radius: 999px; font-weight: 700;
        }
        .nav-links { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; font-size: 0.88rem; }
        .nav-links a { text-decoration: none; color: var(--slate-700); font-weight: 600; }
        .nav-links a:hover { color: var(--navy-dark); }
        .btn-login-nav {
            background: linear-gradient(90deg, var(--navy-dark), var(--emerald-main));
            color: #ffffff !important; padding: 8px 15px; border-radius: 9px; font-weight: 700 !important;
        }
        .hero {
            background:
                radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.25), transparent 42%),
                radial-gradient(circle at 85% 80%, rgba(30, 58, 138, 0.42), transparent 45%),
                linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 62%, var(--navy-deep) 100%);
            color: #ffffff;
            padding: 54px 32px;
        }
        .container { max-width: 1120px; margin: 0 auto; }
        .hero-grid { display: grid; grid-template-columns: 1.25fr 0.75fr; gap: 28px; align-items: center; }
        .hero h1 { margin: 8px 0 12px; font-size: clamp(1.7rem, 3vw, 2.45rem); line-height: 1.15; }
        .hero p { margin: 0 0 20px; color: rgba(255, 255, 255, 0.88); font-size: 0.96rem; }
        .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 18px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.9rem;
        }
        .btn-emerald { background: #10b981; color: #052e16; }
        .btn-outline-light { border: 1.5px solid rgba(255, 255, 255, 0.45); color: #ffffff; background: rgba(255, 255, 255, 0.08); }
        .hero-card {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 16px; padding: 20px; font-size: 0.86rem;
        }
        .hero-card h3 { margin: 0 0 10px; font-size: 0.95rem; color: #fde68a; }
        .hero-card dl { margin: 0; display: grid; gap: 8px; }
        .hero-card dt { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px; color: #a7f3d0; font-weight: 700; }
        .hero-card dd { margin: 1px 0 0; color: #ffffff; }
        .section { padding: 44px 32px; }
        .section-title { margin: 0 0 6px; font-size: 1.35rem; font-weight: 800; color: var(--slate-900); }
        .section-sub { margin: 0 0 22px; color: var(--slate-500); font-size: 0.9rem; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .card {
            background: #ffffff; border: 1px solid var(--slate-200); border-radius: 14px;
            padding: 20px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .card-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; }
        .code-chip {
            font-size: 0.72rem; font-weight: 800; color: var(--navy-dark);
            background: #eff6ff; border: 1px solid #bfdbfe; padding: 3px 8px; border-radius: 6px;
        }
        .status-chip {
            font-size: 0.72rem; font-weight: 700; color: var(--emerald-dark);
            background: var(--emerald-soft); border: 1px solid #a7f3d0; padding: 3px 8px; border-radius: 999px;
        }
        .card h3 { margin: 0 0 8px; font-size: 1.03rem; color: var(--slate-900); }
        .card p { margin: 0 0 12px; font-size: 0.88rem; color: var(--slate-500); }
        .card-foot { font-size: 0.8rem; font-weight: 700; color: var(--emerald-main); border-top: 1px solid var(--slate-100); padding-top: 10px; }
        ul.misi-list { margin: 8px 0 0; padding-left: 18px; color: var(--slate-700); font-size: 0.89rem; }
        ul.misi-list li { margin-bottom: 6px; }
        footer {
            background: var(--slate-900); color: rgba(255, 255, 255, 0.78);
            padding: 22px 32px; font-size: 0.82rem;
        }
        .foot-inner {
            max-width: 1120px; margin: 0 auto; display: flex;
            justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;
        }
        @media (max-width: 860px) {
            .hero-grid, .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <a href="beranda.php" class="nav-brand">
            <span>MTI Paninggahan</span>
            <span class="nav-badge">PROFIL &amp; KATALOG</span>
        </a>
        <nav class="nav-links">
            <a href="#profil">Profil Sekolah</a>
            <a href="#visi-misi">Visi &amp; Misi</a>
            <a href="#katalog">Katalog Jenjang &amp; Layanan</a>
            <a href="direktori_civitas.php">Direktori Civitas</a>
            <a href="index.php" class="btn-login-nav">Login Portal</a>
        </nav>
    </header>

    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="nav-badge">LEMBAGA PENDIDIKAN ISLAM • NAGARI PANINGGAHAN</span>
                <h1>Selamat Datang di <?= htmlspecialchars($profilSekolah['nama'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>
                    Didirikan pada tahun <?= htmlspecialchars($profilSekolah['didirikan'], ENT_QUOTES, 'UTF-8') ?> oleh <?= htmlspecialchars($profilSekolah['pendiri'], ENT_QUOTES, 'UTF-8') ?>, berawal dari pengajaran di <?= htmlspecialchars($profilSekolah['lokasi_awal'], ENT_QUOTES, 'UTF-8') ?>, Nagari Paninggahan, Kabupaten Solok, Sumatera Barat.
                </p>
                <div class="hero-actions">
                    <a href="index.php" class="btn btn-emerald">Masuk ke Portal Absensi</a>
                    <a href="direktori_civitas.php" class="btn btn-outline-light">Buka Direktori Tingkatan &amp; Jabatan</a>
                </div>
            </div>
            <div class="hero-card">
                <h3>Identitas Resmi Lembaga</h3>
                <dl>
                    <div><dt>Jenis Lembaga</dt><dd><?= htmlspecialchars($profilSekolah['jenis'], ENT_QUOTES, 'UTF-8') ?></dd></div>
                    <div><dt>Tahun Berdiri &amp; Pendiri</dt><dd><?= htmlspecialchars($profilSekolah['didirikan'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($profilSekolah['pendiri'], ENT_QUOTES, 'UTF-8') ?></dd></div>
                    <div><dt>Alamat Lengkap</dt><dd><?= htmlspecialchars($profilSekolah['alamat'], ENT_QUOTES, 'UTF-8') ?></dd></div>
                </dl>
            </div>
        </div>
    </section>

    <section id="profil" class="section">
        <div class="container">
            <h2 class="section-title">Profil Singkat MTI Paninggahan</h2>
            <p class="section-sub">Informasi kelembagaan dan arah pembinaan pendidikan di Nagari Paninggahan, Kecamatan Junjung Sirih, Kabupaten Solok.</p>
            <div id="visi-misi" class="grid-2">
                <div class="card">
                    <div class="card-top"><span class="code-chip">VISI LEMBAGA</span><span class="status-chip">MTI PANINGGAHAN</span></div>
                    <h3>Visi Pendidikan</h3>
                    <p style="font-size: 0.96rem; font-weight: 700; color: var(--navy-dark);">
                        &ldquo;<?= htmlspecialchars($profilSekolah['visi'], ENT_QUOTES, 'UTF-8') ?>&rdquo;
                    </p>
                </div>
                <div class="card">
                    <div class="card-top"><span class="code-chip">MISI LEMBAGA</span><span class="status-chip">TERPADU</span></div>
                    <h3>Misi Utama</h3>
                    <ul class="misi-list">
                        <?php foreach ($profilSekolah['misi'] as $m): ?>
                            <li><?= htmlspecialchars($m, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="katalog" class="section" style="padding-top: 0;">
        <div class="container">
            <h2 class="section-title">Katalog Jenjang Pendidikan &amp; Layanan Informasi</h2>
            <p class="section-sub">Struktur tingkatan Tsanawiyah dan Aliyah serta akses informasi direktori civitas yang tersedia.</p>
            <div class="grid-3">
                <?php foreach ($katalogLayanan as $item): ?>
                    <article class="card">
                        <div class="card-top">
                            <span class="code-chip"><?= htmlspecialchars($item['kode'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="status-chip"><?= htmlspecialchars($item['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <h3><?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($item['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="card-foot"><?= htmlspecialchars($item['poin'], ENT_QUOTES, 'UTF-8') ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="foot-inner">
            <span><strong>MTI Paninggahan</strong> — Jorong Subarang, Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat</span>
            <span><a href="index.php" style="color:#6ee7b7; text-decoration:none; font-weight:700;">Kembali ke Halaman Login</a></span>
        </div>
    </footer>
</body>
</html>