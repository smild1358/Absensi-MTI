<?php
$kelasAliyah = [
    'X.IPA 1', 'X.IPA 2', 'X.IPS 1', 'X.IPS 2',
    'XI.IPA 1', 'XI.IPA 2', 'XI.IPS 1', 'XI.IPS 2',
    'XII.IPA 1', 'XII.IPA 2', 'XII.IPS 1', 'XII.IPS 2',
];

$kelasTsanawiyah = [
    'VII.1', 'VII.2', 'VII.3',
    'VIII.1', 'VIII.2', 'VIII.3',
    'IX.1', 'IX.2', 'IX.3',
];

function buatDaftarSepuluh(string $prefixKode, string $jenisKode, array $jabatanList, array $namaList, string $alamatDasar): array {
    $hasil = [];
    for ($i = 0; $i < 10; $i++) {
        $nama = $namaList[$i] ?? ('Civitas MTI #' . ($i + 1));
        $jabatan = $jabatanList[$i] ?? ('Anggota Jajaran ' . ($i + 1));
        $parts = preg_split('/\s+/', trim($nama));
        $inisial = strtoupper(
            substr($parts[0] ?? 'M', 0, 1) .
            substr($parts[count($parts) - 1] ?? 'T', 0, 1)
        );
        $nomorUrut = str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
        $hasil[] = [
            'id' => $prefixKode . '-' . $nomorUrut,
            'nama' => $nama,
            'kode_unik' => $jenisKode . '-' . $prefixKode . '-' . $nomorUrut,
            'jabatan' => $jabatan,
            'alamat' => $alamatDasar . ' (Jorong ' . (($i % 2 === 0) ? 'Subarang' : 'Paninggahan') . ', Nagari Paninggahan, Kab. Solok)',
            'inisial' => $inisial,
        ];
    }
    return $hasil;
}

function buatSiswaKelasSepuluh(string $kodeKelas, array $namaSiswa): array {
    $jabatanKelas = [
        'Ketua Kelas ' . $kodeKelas,
        'Wakil Ketua Kelas ' . $kodeKelas,
        'Sekretaris I ' . $kodeKelas,
        'Sekretaris II ' . $kodeKelas,
        'Bendahara I ' . $kodeKelas,
        'Bendahara II ' . $kodeKelas,
        'Seksi Keamanan & Ketertiban ' . $kodeKelas,
        'Seksi Kebersihan & Lingkungan ' . $kodeKelas,
        'Seksi Keagamaan & Tahfiz ' . $kodeKelas,
        'Seksi Perlengkapan & Humas ' . $kodeKelas,
    ];
    $slug = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $kodeKelas));
    $hasil = [];
    for ($i = 0; $i < 10; $i++) {
        $nama = $namaSiswa[$i] ?? ('Santri/Siswa ' . $kodeKelas . ' #' . ($i + 1));
        $parts = preg_split('/\s+/', trim($nama));
        $inisial = strtoupper(
            substr($parts[0] ?? 'S', 0, 1) .
            substr($parts[count($parts) - 1] ?? 'M', 0, 1)
        );
        $urut = str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
        $hasil[] = [
            'id' => $slug . '-' . $urut,
            'nama' => $nama,
            'kode_unik' => 'NIS-' . $slug . '-' . $urut,
            'jabatan' => $jabatanKelas[$i],
            'alamat' => 'Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat',
            'inisial' => $inisial,
        ];
    }
    return $hasil;
}

// Susunan berkas untuk folder Wali Kelas Aliyah (1 kelas = 1 guru wali kelas)
$berkasWaliKelasAliyah = [];
$namaWaliAliyah = [
    'Ustadz Abdul Hamid, S.Pd.', 'Ustadzah Nuraini, S.Pd.', 'Ustadz Fajrianto, S.Sos.', 'Ustadzah Yulia Fitri, S.Pd.',
    'Ustadz Hendra Gunawan, M.Pd.', 'Ustadzah Desmawati, S.Pd.I', 'Ustadz Roni Saputra, S.Si.', 'Ustadzah Melia Sari, S.Pd.',
    'Ustadz Irfan Hakim, S.Ag.', 'Ustadzah Fitria Ningsih, S.Pd.', 'Ustadz Arif Budiman, S.Pd.', 'Ustadzah Rahmiati, M.Pd.I',
];
foreach ($kelasAliyah as $idx => $kls) {
    $nm = $namaWaliAliyah[$idx] ?? ('Wali Kelas ' . $kls);
    $pt = preg_split('/\s+/', trim($nm));
    $ini = strtoupper(substr($pt[0] ?? 'W', 0, 1) . substr($pt[count($pt) - 1] ?? 'K', 0, 1));
    $no = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
    $berkasWaliKelasAliyah[] = [
        'id' => 'WKA-' . $no,
        'nama' => $nm,
        'kode_unik' => 'GTK-MA-WK-' . $no,
        'jabatan' => 'Wali Kelas ' . $kls . ' (Aliyah)',
        'alamat' => 'Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat',
        'inisial' => $ini,
    ];
}

// Susunan folder siswa per kelas Aliyah (masing-masing 10 orang mulai dari ketua kelas & jajaran)
$folderSiswaAliyah = [];
$bankNamaSiswa = [
    'Muhammad Zaki Pratama', 'Aisyah Nurul Hidayah', 'Farhan Maulana', 'Nadia Putri Ramadhani',
    'Rizky Ramadhan', 'Salsabila Zahra', 'Daffa Al-Ghifari', 'Zahra Aulia Putri',
    'Alif Rahman Hakim', 'Khairunnisa Azzahra',
];
foreach ($kelasAliyah as $kIdx => $kls) {
    $rotasi = [];
    for ($n = 0; $n < 10; $n++) {
        $baseName = $bankNamaSiswa[($n + $kIdx) % count($bankNamaSiswa)];
        $rotasi[] = $baseName . ' (' . $kls . ')';
    }
    $folderSiswaAliyah[$kls] = [
        'judul' => 'Kelas ' . $kls,
        'subjudul' => '10 Siswa/Santri (Ketua Kelas & Jajaran)',
        'files' => buatSiswaKelasSepuluh($kls, $rotasi),
    ];
}

// Susunan folder siswa per kelas Tsanawiyah (masing-masing 10 orang mulai dari ketua kelas & jajaran)
$folderSiswaTsanawiyah = [];
foreach ($kelasTsanawiyah as $tIdx => $kls) {
    $rotasi = [];
    for ($n = 0; $n < 10; $n++) {
        $baseName = $bankNamaSiswa[($n + $tIdx + 3) % count($bankNamaSiswa)];
        $rotasi[] = $baseName . ' (' . $kls . ')';
    }
    $folderSiswaTsanawiyah[$kls] = [
        'judul' => 'Kelas ' . $kls,
        'subjudul' => '10 Siswa/Santri (Ketua Kelas & Jajaran)',
        'files' => buatSiswaKelasSepuluh($kls, $rotasi),
    ];
}

$strukturPohon = [
    'yayasan' => [
        'judul' => '1. YAYASAN',
        'badge' => 'Folder Utama',
        'deskripsi' => 'Struktur pengurus dan jajaran Yayasan MTI Paninggahan (10 orang lengkap mulai dari Ketua/Pimpinan Yayasan dan jajaran).',
        'children' => [
            'struktur_yayasan' => [
                'judul' => 'Struktur Yayasan',
                'badge' => 'Sub-Folder • 10 Personel',
                'deskripsi' => 'Pimpinan/Ketua/Kepala Yayasan, Sekretaris, Bendahara, dan jajaran pengurus yayasan.',
                'files' => buatDaftarSepuluh('YYS', 'ID', [
                    'Ketua / Pimpinan Yayasan',
                    'Wakil Ketua Yayasan',
                    'Sekretaris Yayasan',
                    'Wakil Sekretaris Yayasan',
                    'Bendahara Yayasan',
                    'Wakil Bendahara Yayasan',
                    'Bidang Pendidikan & Kurikulum Yayasan',
                    'Bidang Sarana, Prasarana & Wakaf Yayasan',
                    'Bidang Sosial, Keagamaan & Humas Yayasan',
                    'Anggota Pengawas / Pembina Yayasan',
                ], [
                    'H. Ahmad Dt. Rajo',
                    'H. Ibrahim Malin Kayo',
                    'H. Syamsul Bahri, S.Ag.',
                    'Mulyadi, S.Pd.',
                    'Hj. Rosmawati',
                    'Yusnita, S.E.',
                    'Drs. H. Zulfikar, M.Pd.',
                    'H. Kamaruzzaman',
                    'Ustadz Ridwan Karim',
                    'H. Mukhtar Dt. Bagindo',
                ], 'MTI Paninggahan'),
            ],
        ],
    ],
    'pondok' => [
        'judul' => '2. PONDOK',
        'badge' => 'Folder Utama',
        'deskripsi' => 'Struktur Pondok, Jenjang Aliyah, Jenjang Tsanawiyah, Guru Piket/Mapel/Staf Lintas Tingkatan, serta Organisasi Siswa MPK & IPPTI.',
        'children' => [
            'struktur_pondok' => [
                'judul' => 'Struktur Pondok',
                'badge' => 'Sub-Folder • 10 Personel',
                'deskripsi' => 'Pimpinan Pondok / Presiden Pondok dan jajaran kepengurusan pondok pesantren.',
                'files' => buatDaftarSepuluh('PND', 'ID', [
                    'Pimpinan Pondok / Presiden Pondok',
                    'Wakil Pimpinan Pondok I',
                    'Wakil Pimpinan Pondok II',
                    'Sekretaris Pondok',
                    'Bendahara Pondok',
                    'Kepala Pengasuhan Santri/Siswa',
                    'Kepala Bidang Tahfiz & Kitab',
                    'Kepala Bidang Asrama & Kebersihan',
                    'Kepala Bidang Keamanan & Ketertiban Pondok',
                    'Koordinator Humas & Keasramaan Pondok',
                ], [
                    'Buya H. Muhammad Nasir, Lc.',
                    'Ustadz H. Fauzi Rahman',
                    'Ustadz Ali Imran, S.Pd.I',
                    'Ustadz Zulkifli, M.Ag.',
                    'Ustadzah Halimah',
                    'Ustadz Darwis',
                    'Ustadz Hafizuddin, S.Pd.I',
                    'Ustadzah Mardiah',
                    'Ustadz Salman Alfarisi',
                    'Ustadz Taufik Hidayat',
                ], 'Komplek Pondok MTI Paninggahan'),
            ],
            'aliyah' => [
                'judul' => 'Aliyah',
                'badge' => 'Jenjang MA',
                'deskripsi' => 'Struktur tingkatan Kepsek & jajaran, Wali Kelas per kelas Aliyah, Staf/TU, dan Siswa per rombel.',
                'children' => [
                    'kepsek_jajaran_ma' => [
                        'judul' => 'Struktur Tingkatan Kepsek & Jajaran',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Kepala Madrasah Aliyah dan jajaran pimpinan tingkatan Aliyah (10 orang).',
                        'files' => buatDaftarSepuluh('KMA', 'NIP', [
                            'Kepala Madrasah Aliyah (Kepsek)',
                            'Wakil Kepala Bidang Kurikulum MA',
                            'Wakil Kepala Bidang Kesiswaan MA',
                            'Wakil Kepala Bidang Sarana & Prasarana MA',
                            'Wakil Kepala Bidang Humas MA',
                            'Koordinator BK & Pembinaan Karakter MA',
                            'Koordinator Laboratorium & Perpustakaan MA',
                            'Koordinator Penjaminan Mutu & Evaluasi MA',
                            'Koordinator Ekstrakurikuler MA',
                            'Anggota Jajaran Pimpinan Tingkatan MA',
                        ], [
                            'Drs. H. Zulfikar, M.Pd.',
                            'Abdul Hamid, S.Pd.',
                            'Roni Saputra, S.Si.',
                            'Irfan Hakim, S.Ag.',
                            'Yulia Fitri, S.Pd.',
                            'Desmawati, S.Pd.I',
                            'Melia Sari, S.Pd.',
                            'Arif Budiman, S.Pd.',
                            'Fitria Ningsih, S.Pd.',
                            'Rahmiati, M.Pd.I',
                        ], 'Aliyah MTI Paninggahan'),
                    ],
                    'wali_kelas_ma' => [
                        'judul' => 'Wali Kelas',
                        'badge' => '1 Kelas = 1 Wali Kelas',
                        'deskripsi' => 'Daftar wali kelas sesuai banyaknya rombel Aliyah (masing-masing kelas memiliki 1 wali kelas).',
                        'files' => $berkasWaliKelasAliyah,
                    ],
                    'staf_tu_ma' => [
                        'judul' => 'Staf / TU',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Staf Tata Usaha dan administrasi tingkatan Aliyah (10 orang).',
                        'files' => buatDaftarSepuluh('TMA', 'ID', [
                            'Kepala Tata Usaha Aliyah',
                            'Staf Administrasi Kesiswaan & Dapodik MA',
                            'Staf Administrasi Keuangan & Bos MA',
                            'Staf Persuratan & Arsip MA',
                            'Staf Administrasi Kurikulum & Jadwal MA',
                            'Staf Sarana & Inventaris MA',
                            'Staf Perpustakaan & Layanan Dokumen MA',
                            'Staf Operator Sistem Informasi MA',
                            'Staf Pelayanan Umum TU MA',
                            'Staf Pendukung Administrasi MA',
                        ], [
                            'Hendri Saputra, A.Md.',
                            'Wulandari, S.AP.',
                            'Novita Sari, S.E.',
                            'Wahyu Hidayat',
                            'Dian Pertiwi, A.Md.',
                            'Reza Pahlevi',
                            'Laila Safitri',
                            'Fadliansyah, S.Kom.',
                            'Sri Wahyuni',
                            'Bima Pratama',
                        ], 'TU Aliyah MTI Paninggahan'),
                    ],
                    'siswa_ma' => [
                        'judul' => 'Siswa',
                        'badge' => '12 Sub-Folder Kelas',
                        'deskripsi' => 'Pilih sub-folder kelas Aliyah (X.IPA 1 s.d. XII.IPS 2); setiap kelas berisi 10 siswa mulai dari Ketua Kelas dan jajaran.',
                        'children' => $folderSiswaAliyah,
                    ],
                ],
            ],
            'tsanawiyah' => [
                'judul' => 'Tsanawiyah',
                'badge' => 'Jenjang MTs',
                'deskripsi' => 'Struktur tingkatan Kepsek & jajaran, Wali Kelas, Staf/TU, dan Siswa per rombel Tsanawiyah.',
                'children' => [
                    'kepsek_jajaran_mts' => [
                        'judul' => 'Struktur Tingkatan Kepsek & Jajaran',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Kepala Madrasah Tsanawiyah dan jajaran pimpinan tingkatan Tsanawiyah (10 orang).',
                        'files' => buatDaftarSepuluh('KMT', 'NIP', [
                            'Kepala Madrasah Tsanawiyah (Kepsek)',
                            'Wakil Kepala Bidang Kurikulum MTs',
                            'Wakil Kepala Bidang Kesiswaan MTs',
                            'Wakil Kepala Bidang Sarana & Prasarana MTs',
                            'Wakil Kepala Bidang Humas MTs',
                            'Koordinator BK & Bimbingan Santri MTs',
                            'Koordinator Tahfiz & Ibadah MTs',
                            'Koordinator Perpustakaan & Media MTs',
                            'Koordinator Kegiatan & Lomba MTs',
                            'Anggota Jajaran Pimpinan Tingkatan MTs',
                        ], [
                            'H. Syamsul Bahri, S.Ag.',
                            'Rahmawati, S.Pd.I',
                            'Ustadz Hafizuddin, S.Pd.I',
                            'Mulyadi, S.Pd.',
                            'Ustadzah Mardiah',
                            'Siti Aminah, S.Pd.',
                            'Ustadz Salman Alfarisi',
                            'Nurhayati, S.Pd.',
                            'Ustadz Taufik Hidayat',
                            'Yusnita, S.E.',
                        ], 'Tsanawiyah MTI Paninggahan'),
                    ],
                    'wali_kelas_mts' => [
                        'judul' => 'Wali Kelas',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Daftar wali kelas lingkup Tsanawiyah (10 orang).',
                        'files' => buatDaftarSepuluh('WKT', 'GTK', [
                            'Wali Kelas VII.1',
                            'Wali Kelas VII.2',
                            'Wali Kelas VII.3',
                            'Wali Kelas VIII.1',
                            'Wali Kelas VIII.2',
                            'Wali Kelas VIII.3',
                            'Wali Kelas IX.1',
                            'Wali Kelas IX.2',
                            'Wali Kelas IX.3',
                            'Wali Kelas Pendamping Tsanawiyah',
                        ], [
                            'Rahmawati, S.Pd.I',
                            'Siti Aminah, S.Pd.',
                            'Nurhayati, S.Pd.',
                            'Ustadz Hafizuddin, S.Pd.I',
                            'Ustadzah Mardiah',
                            'Ustadz Salman Alfarisi',
                            'Ustadz Taufik Hidayat',
                            'Ustadzah Halimah',
                            'Ustadz Darwis',
                            'Ustadzah Zakia Rahman',
                        ], 'Tsanawiyah MTI Paninggahan'),
                    ],
                    'staf_tu_mts' => [
                        'judul' => 'Staf / TU',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Staf Tata Usaha dan administrasi tingkatan Tsanawiyah (10 orang).',
                        'files' => buatDaftarSepuluh('TMT', 'ID', [
                            'Kepala Tata Usaha Tsanawiyah',
                            'Staf Administrasi Kesiswaan MTs',
                            'Staf Administrasi Keuangan MTs',
                            'Staf Persuratan & Kearsipan MTs',
                            'Staf Administrasi Akademik MTs',
                            'Staf Sarana & Perlengkapan MTs',
                            'Staf Perpustakaan MTs',
                            'Staf Pendataan & Operator MTs',
                            'Staf Pelayanan Umum TU MTs',
                            'Staf Pendukung Administrasi MTs',
                        ], [
                            'Dian Pertiwi, A.Md.',
                            'Wahyu Hidayat',
                            'Laila Safitri',
                            'Reza Pahlevi',
                            'Sri Wahyuni',
                            'Bima Pratama',
                            'Fadliansyah, S.Kom.',
                            'Wulandari, S.AP.',
                            'Novita Sari, S.E.',
                            'Rina Marlina',
                        ], 'TU Tsanawiyah MTI Paninggahan'),
                    ],
                    'siswa_mts' => [
                        'judul' => 'Siswa',
                        'badge' => '9 Sub-Folder Kelas',
                        'deskripsi' => 'Pilih sub-folder kelas Tsanawiyah (VII.1 s.d. IX.3); setiap kelas berisi 10 siswa mulai dari Ketua Kelas dan jajaran.',
                        'children' => $folderSiswaTsanawiyah,
                    ],
                ],
            ],
            'guru_staf_lintas' => [
                'judul' => 'Guru Piket, Guru Mapel & Staf Lainnya',
                'badge' => 'Lintas Aliyah & Tsanawiyah',
                'deskripsi' => 'Merangkup semua tingkatan (Aliyah & Tsanawiyah) untuk Guru Piket, Guru Mapel, dan Staf Lainnya (masing-masing 10 personel).',
                'children' => [
                    'guru_piket' => [
                        'judul' => 'Guru Piket',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Guru Piket lintas tingkatan Aliyah dan Tsanawiyah (10 orang).',
                        'files' => buatDaftarSepuluh('PKT', 'GTK', [
                            'Koordinator Guru Piket (Aliyah & Tsanawiyah)',
                            'Guru Piket Senin (Aliyah & Tsanawiyah)',
                            'Guru Piket Selasa (Aliyah & Tsanawiyah)',
                            'Guru Piket Rabu (Aliyah & Tsanawiyah)',
                            'Guru Piket Kamis (Aliyah & Tsanawiyah)',
                            'Guru Piket Jumat (Aliyah & Tsanawiyah)',
                            'Guru Piket Sabtu (Aliyah & Tsanawiyah)',
                            'Guru Piket Kedisiplinan & Gerbang',
                            'Guru Piket Layanan Izin & Sakit',
                            'Guru Piket Cadangan Lintas Tingkatan',
                        ], [
                            'Abdul Hamid, S.Pd.',
                            'Rahmawati, S.Pd.I',
                            'Roni Saputra, S.Si.',
                            'Siti Aminah, S.Pd.',
                            'Irfan Hakim, S.Ag.',
                            'Nurhayati, S.Pd.',
                            'Yulia Fitri, S.Pd.',
                            'Ustadz Salman Alfarisi',
                            'Desmawati, S.Pd.I',
                            'Arif Budiman, S.Pd.',
                        ], 'Lingkup Aliyah & Tsanawiyah MTI Paninggahan'),
                    ],
                    'guru_mapel' => [
                        'judul' => 'Guru Mapel',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Guru Mata Pelajaran lintas tingkatan Aliyah dan Tsanawiyah (10 orang).',
                        'files' => buatDaftarSepuluh('MPL', 'GTK', [
                            'Guru Fiqh & Ushul Fiqh (Aliyah & Tsanawiyah)',
                            'Guru Al-Qur’an Hadits & Tafsir (Aliyah & Tsanawiyah)',
                            'Guru Bahasa Arab & Nahwu/Sharaf (Aliyah & Tsanawiyah)',
                            'Guru Akidah Akhlak (Aliyah & Tsanawiyah)',
                            'Guru Sejarah Kebudayaan Islam (Aliyah & Tsanawiyah)',
                            'Guru Matematika (Aliyah & Tsanawiyah)',
                            'Guru Bahasa Indonesia & Inggris (Aliyah & Tsanawiyah)',
                            'Guru IPA / Fisika / Biologi / Kimia (Aliyah & Tsanawiyah)',
                            'Guru IPS / Ekonomi / Geografi / Sosiologi',
                            'Guru TIK / Seni / PJOK Lintas Tingkatan',
                        ], [
                            'Rahmawati, S.Pd.I',
                            'Buya H. Muhammad Nasir, Lc.',
                            'Ustadz Hafizuddin, S.Pd.I',
                            'Ustadzah Mardiah',
                            'Yulia Fitri, S.Pd.',
                            'Roni Saputra, S.Si.',
                            'Melia Sari, S.Pd.',
                            'Arif Budiman, S.Pd.',
                            'Fitria Ningsih, S.Pd.',
                            'Fadliansyah, S.Kom.',
                        ], 'Lingkup Aliyah & Tsanawiyah MTI Paninggahan'),
                    ],
                    'staf_lainnya' => [
                        'judul' => 'Staf Lainnya',
                        'badge' => '10 Personel',
                        'deskripsi' => 'Staf pendukung operasional, keamanan, kebersihan, dan layanan umum lintas tingkatan (10 orang).',
                        'files' => buatDaftarSepuluh('STF', 'ID', [
                            'Kepala Staf Operasional & Umum',
                            'Staf Keamanan Kampus & Asrama',
                            'Staf Kebersihan & Taman Madrasah',
                            'Staf Pemeliharaan Gedung & Listrik',
                            'Staf Pustakawan & Arsip Bersama',
                            'Staf Laboratorium & Multimedia',
                            'Staf Koperasi & Konsumsi',
                            'Staf Kesehatan / UKS',
                            'Staf Kendaraan & Logistik',
                            'Staf Layanan Umum Lintas Tingkatan',
                        ], [
                            'Hendri Saputra, A.Md.',
                            'Dian Pertiwi, A.Md.',
                            'Wahyu Hidayat',
                            'Reza Pahlevi',
                            'Laila Safitri',
                            'Fadliansyah, S.Kom.',
                            'Novita Sari, S.E.',
                            'Sri Wahyuni',
                            'Bima Pratama',
                            'Rina Marlina',
                        ], 'Lingkup Aliyah & Tsanawiyah MTI Paninggahan'),
                    ],
                ],
            ],
            'organisasi_siswa' => [
                'judul' => 'Organisasi Siswa (MPK & IPPTI)',
                'badge' => 'Lintas Aliyah & Tsanawiyah',
                'deskripsi' => 'Organisasi siswa lintas tingkatan Aliyah dan Tsanawiyah: MPK dan IPPTI (masing-masing 10 pengurus mulai dari Ketua dan jajaran).',
                'children' => [
                    'mpk' => [
                        'judul' => 'MPK (Majelis Perwakilan Kelas)',
                        'badge' => '10 Pengurus',
                        'deskripsi' => 'Pengurus MPK lintas tingkatan Aliyah & Tsanawiyah mulai dari Ketua Umum MPK dan jajaran (10 orang).',
                        'files' => buatDaftarSepuluh('MPK', 'ORG', [
                            'Ketua Umum MPK',
                            'Wakil Ketua Umum MPK',
                            'Sekretaris Jenderal MPK',
                            'Wakil Sekretaris MPK',
                            'Bendahara Umum MPK',
                            'Komisi A (Aspirasi & Kebijakan Siswa)',
                            'Komisi B (Pengawasan & Evaluasi Program)',
                            'Komisi C (Kedisiplinan & Tata Tertib)',
                            'Komisi D (Media, Dokumentasi & Publikasi)',
                            'Anggota Pleno MPK Lintas Tingkatan',
                        ], [
                            'Muhammad Zaki Pratama (XI.IPA 1)',
                            'Rizky Ramadhan (X.IPA 1)',
                            'Aisyah Nurul Hidayah (XI.IPS 1)',
                            'Salsabila Zahra (X.IPS 1)',
                            'Nadia Putri Ramadhani (IX.1)',
                            'Farhan Maulana (VIII.1)',
                            'Daffa Al-Ghifari (XI.IPA 2)',
                            'Zahra Aulia Putri (XII.IPS 1)',
                            'Alif Rahman Hakim (VIII.2)',
                            'Khairunnisa Azzahra (VII.1)',
                        ], 'MPK MTI Paninggahan'),
                    ],
                    'ippti' => [
                        'judul' => 'IPPTI (Ikatan Pelajar Persatuan Tarbiyah Islamiyah)',
                        'badge' => '10 Pengurus',
                        'deskripsi' => 'Pengurus IPPTI lintas tingkatan Aliyah & Tsanawiyah mulai dari Ketua Umum IPPTI dan jajaran (10 orang).',
                        'files' => buatDaftarSepuluh('IPT', 'ORG', [
                            'Ketua Umum IPPTI',
                            'Wakil Ketua I IPPTI',
                            'Wakil Ketua II IPPTI',
                            'Sekretaris Umum IPPTI',
                            'Wakil Sekretaris IPPTI',
                            'Bendahara Umum IPPTI',
                            'Departemen Dakwah, Ibadah & Tahfiz IPPTI',
                            'Departemen Kaderisasi & Keilmuan IPPTI',
                            'Departemen Seni, Olahraga & Minat Bakat IPPTI',
                            'Departemen Kebersihan, Kesehatan & Humas IPPTI',
                        ], [
                            'Daffa Al-Ghifari (XII.IPA 1)',
                            'Farhan Maulana (IX.2)',
                            'Muhammad Zaki Pratama (XI.IPA 2)',
                            'Nadia Putri Ramadhani (XII.IPS 2)',
                            'Aisyah Nurul Hidayah (VIII.3)',
                            'Zahra Aulia Putri (XI.IPS 2)',
                            'Alif Rahman Hakim (IX.1)',
                            'Salsabila Zahra (XI.IPA 1)',
                            'Rizky Ramadhan (VIII.2)',
                            'Khairunnisa Azzahra (VII.2)',
                        ], 'IPPTI MTI Paninggahan'),
                    ],
                ],
            ],
        ],
    ],
];

// Baca jalur folder bertahap dari parameter ?path=seg1/seg2/seg3
$rawPath = trim((string)($_GET['path'] ?? ''), '/');
$segments = $rawPath === '' ? [] : explode('/', $rawPath);

$currentNode = [
    'judul' => 'Direktori Utama MTI Paninggahan',
    'badge' => 'Root Folder',
    'deskripsi' => 'Silakan klik folder utama di bawah ini (1. YAYASAN atau 2. PONDOK) untuk membuka sub-folder secara bertahap.',
    'children' => $strukturPohon,
    'files' => [],
];

$validSegments = [];
foreach ($segments as $seg) {
    if ($seg === '' || !isset($currentNode['children'][$seg])) {
        break;
    }
    $currentNode = $currentNode['children'][$seg];
    $validSegments[] = $seg;
}

$selectedFileId = trim((string)($_GET['berkas'] ?? ''));
$selectedFile = null;
if ($selectedFileId !== '' && !empty($currentNode['files'])) {
    foreach ($currentNode['files'] as $f) {
        if ($f['id'] === $selectedFileId) {
            $selectedFile = $f;
            break;
        }
    }
}

// Bangun breadcrumb bertahap
$crumbs = [
    ['label' => 'MTI Paninggahan (Root)', 'path' => '']
];
$acc = [];
$walker = $strukturPohon;
foreach ($validSegments as $seg) {
    $acc[] = $seg;
    $label = $walker[$seg]['judul'] ?? $seg;
    $crumbs[] = ['label' => $label, 'path' => implode('/', $acc)];
    $walker = $walker[$seg]['children'] ?? [];
}
$currentPathStr = implode('/', $validSegments);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Folder Civitas — MTI Paninggahan</title>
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
            margin: 0; color: var(--slate-900);
            background:
                radial-gradient(circle at 10% 0%, rgba(5, 150, 105, 0.07), transparent 36%),
                radial-gradient(circle at 90% 10%, rgba(15, 76, 129, 0.08), transparent 40%),
                var(--slate-100);
            line-height: 1.5;
        }
        .topbar {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 62%, var(--navy-deep) 100%);
            color: #ffffff; padding: 16px 28px; display: flex; justify-content: space-between;
            align-items: center; gap: 14px; flex-wrap: wrap;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.14);
        }
        .topbar a {
            color: #ffffff; text-decoration: none; font-weight: 700; font-size: 0.84rem;
            padding: 7px 13px; border-radius: 9px; background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25); transition: all 0.15s ease;
        }
        .topbar a:hover { background: rgba(255, 255, 255, 0.24); }
        .wrap { max-width: 1180px; margin: 24px auto; padding: 0 20px; }
        .panel {
            background: #ffffff; border: 1px solid var(--slate-200); border-radius: 16px;
            padding: 22px 24px; margin-bottom: 18px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            position: relative; overflow: hidden;
        }
        .panel::before {
            content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark));
        }
        .breadcrumb {
            display: flex; flex-wrap: wrap; gap: 6px; align-items: center;
            font-size: 0.84rem; font-weight: 700; color: var(--navy-dark);
            background: var(--slate-50); border: 1px solid var(--slate-200);
            padding: 10px 14px; border-radius: 10px; margin-bottom: 16px;
        }
        .breadcrumb a { color: var(--emerald-main); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .node-head {
            display: flex; justify-content: space-between; align-items: flex-start;
            gap: 12px; flex-wrap: wrap; margin-bottom: 16px;
        }
        .node-title { margin: 0 0 4px; font-size: 1.3rem; font-weight: 800; color: var(--slate-900); }
        .node-desc { margin: 0; font-size: 0.88rem; color: var(--slate-500); }
        .badge-chip {
            background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #a7f3d0;
            font-size: 0.75rem; font-weight: 800; padding: 5px 11px; border-radius: 999px;
        }
        .folder-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px; }
        .folder-card {
            display: flex; flex-direction: column; gap: 6px; text-decoration: none;
            padding: 16px; border-radius: 13px; background: var(--slate-50);
            border: 1.5px solid var(--slate-200); color: var(--slate-900);
            transition: all 0.16s ease;
        }
        .folder-card:hover {
            border-color: var(--emerald-main); background: var(--emerald-soft);
            transform: translateY(-2px); box-shadow: 0 8px 18px rgba(5, 150, 105, 0.1);
        }
        .folder-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .folder-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border-radius: 9px;
            background: linear-gradient(135deg, var(--emerald-dark), var(--navy-dark)); color: #ffffff;
        }
        .folder-tag {
            font-size: 0.7rem; font-weight: 700; color: var(--navy-dark);
            background: #eff6ff; border: 1px solid #bfdbfe; padding: 2px 8px; border-radius: 999px;
        }
        .folder-name { font-weight: 800; font-size: 0.98rem; color: var(--slate-900); margin-top: 4px; }
        .folder-sub { font-size: 0.8rem; color: var(--slate-500); }
        .file-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(265px, 1fr)); gap: 14px; }
        .file-card {
            border: 1px solid var(--slate-200); border-radius: 13px; padding: 15px; background: #ffffff;
            display: flex; flex-direction: column; gap: 8px;
        }
        .file-head { display: flex; align-items: center; gap: 12px; }
        .avatar-box {
            width: 52px; height: 52px; border-radius: 12px;
            background: linear-gradient(135deg, var(--emerald-dark), var(--navy-dark));
            color: #ffffff; font-weight: 800; font-size: 1rem;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .file-name { font-weight: 800; font-size: 0.95rem; color: var(--slate-900); }
        .file-code { font-size: 0.75rem; font-weight: 700; color: var(--navy-dark); }
        .file-meta { font-size: 0.82rem; color: var(--slate-700); }
        .file-meta span { color: var(--slate-500); }
        .btn-detail {
            margin-top: auto; display: inline-flex; justify-content: center; text-decoration: none;
            padding: 8px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 700;
            background: var(--slate-100); color: var(--navy-dark); border: 1px solid var(--slate-300);
        }
        .btn-detail:hover { background: #eff6ff; border-color: var(--navy-dark); }
        .detail-box {
            border: 2px solid var(--emerald-main); background: var(--emerald-soft);
            border-radius: 14px; padding: 18px 20px; margin-bottom: 18px;
            display: flex; gap: 18px; align-items: center; flex-wrap: wrap;
        }
        .detail-photo {
            width: 80px; height: 96px; border-radius: 12px;
            background: linear-gradient(135deg, var(--emerald-dark), var(--navy-dark));
            color: #ffffff; font-weight: 800; font-size: 1.3rem;
            display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div>
            <div style="font-weight:800; font-size:1.05rem;">DIREKTORI BERTAHAP CIVITAS — MTI PANINGGAHAN</div>
            <div style="font-size:0.8rem; opacity:0.88;">Penelusuran folder &rarr; sub-folder &rarr; sub-sub-folder &rarr; berkas profil (tanpa data absen &amp; tanpa ortu/wali)</div>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="beranda.php">Beranda &amp; Katalog</a>
            <a href="index.php">Login Portal</a>
        </div>
    </header>

    <main class="wrap">
        <section class="panel">
            <nav class="breadcrumb" aria-label="Jalur Folder">
                <?php foreach ($crumbs as $idx => $c): ?>
                    <?php if ($idx > 0): ?><span>/</span><?php endif; ?>
                    <?php if ($idx < count($crumbs) - 1): ?>
                        <a href="direktori_civitas.php<?= $c['path'] !== '' ? '?path=' . urlencode($c['path']) : '' ?>">
                            <?= htmlspecialchars($c['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php else: ?>
                        <span><?= htmlspecialchars($c['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <div class="node-head">
                <div>
                    <h1 class="node-title"><?= htmlspecialchars($currentNode['judul'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="node-desc"><?= htmlspecialchars($currentNode['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <span class="badge-chip"><?= htmlspecialchars($currentNode['badge'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <?php if (!empty($currentNode['children'])): ?>
                <div class="folder-grid">
                    <?php foreach ($currentNode['children'] as $childKey => $childNode):
                        $nextPath = ($currentPathStr !== '' ? $currentPathStr . '/' : '') . $childKey;
                        $hasSub = !empty($childNode['children']);
                        $fileCount = !empty($childNode['files']) ? count($childNode['files']) : 0;
                    ?>
                        <a href="direktori_civitas.php?path=<?= urlencode($nextPath) ?>" class="folder-card">
                            <div class="folder-top">
                                <span class="folder-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
                                    </svg>
                                </span>
                                <span class="folder-tag">
                                    <?= htmlspecialchars($childNode['badge'] ?? ($hasSub ? 'Buka Sub-Folder' : $fileCount . ' Berkas'), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <div class="folder-name"><?= htmlspecialchars($childNode['judul'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="folder-sub">
                                <?= htmlspecialchars($childNode['subjudul'] ?? ($hasSub ? 'Klik untuk membuka sub-folder di dalamnya' : 'Klik untuk membuka daftar berkas profil'), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($selectedFile !== null): ?>
            <section class="detail-box">
                <div class="detail-photo" aria-hidden="true">
                    <span><?= htmlspecialchars($selectedFile['inisial'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span style="font-size:0.62rem; letter-spacing:0.6px; opacity:0.85;">FOTO</span>
                </div>
                <div style="flex:1; min-width:240px;">
                    <div style="font-size:0.74rem; font-weight:800; color:var(--emerald-dark); text-transform:uppercase;">Berkas Profil Terbuka</div>
                    <h2 style="margin:2px 0 6px; font-size:1.22rem;"><?= htmlspecialchars($selectedFile['nama'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <div style="font-size:0.88rem; color:var(--slate-700);">
                        <div><strong>Kode Unik (Identitas):</strong> <?= htmlspecialchars($selectedFile['kode_unik'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div><strong>Jabatan / Posisi:</strong> <?= htmlspecialchars($selectedFile['jabatan'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div><strong>Alamat:</strong> <?= htmlspecialchars($selectedFile['alamat'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($currentNode['files'])): ?>
            <section class="panel">
                <h2 style="margin:0 0 14px; font-size:1.06rem; color:var(--navy-dark);">
                    Berkas dalam Folder: <?= htmlspecialchars($currentNode['judul'], ENT_QUOTES, 'UTF-8') ?> (<?= count($currentNode['files']) ?> Orang)
                </h2>
                <div class="file-grid">
                    <?php foreach ($currentNode['files'] as $person): ?>
                        <article class="file-card">
                            <div class="file-head">
                                <div class="avatar-box" aria-hidden="true"><?= htmlspecialchars($person['inisial'], ENT_QUOTES, 'UTF-8') ?></div>
                                <div>
                                    <div class="file-name"><?= htmlspecialchars($person['nama'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="file-code"><?= htmlspecialchars($person['kode_unik'], ENT_QUOTES, 'UTF-8') ?></div>
                                </div>
                            </div>
                            <div class="file-meta"><span>Jabatan:</span> <strong><?= htmlspecialchars($person['jabatan'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                            <div class="file-meta"><span>Alamat:</span> <?= htmlspecialchars($person['alamat'], ENT_QUOTES, 'UTF-8') ?></div>
                            <a href="direktori_civitas.php?path=<?= urlencode($currentPathStr) ?>&amp;berkas=<?= urlencode($person['id']) ?>" class="btn-detail">
                                Buka Berkas (Foto &amp; Identitas)
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>