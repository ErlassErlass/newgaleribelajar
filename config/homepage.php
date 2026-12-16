<?php

/*
|--------------------------------------------------------------------------
| Homepage content (defaults)
|--------------------------------------------------------------------------
| Edited in the admin panel: Sistem › Pengaturan Beranda. Saved values are stored
| in the settings table (key "homepage") and merged over these defaults at boot.
*/

return [
    'hero' => [
        'badge' => 'Erlass Academy · Coding & Robotika untuk Sekolah',
        'title' => 'Membangun Generasi Kreatif Melalui',
        'title_highlight' => 'Teknologi',
        'description' => 'Erlass Academy menghadirkan pembelajaran Coding, Robotika, Micro:bit, Python, dan Web Development yang terstruktur dan menyenangkan — lengkap dengan instruktur profesional, LMS, dan pendampingan program untuk sekolah jenjang SD, SMP, hingga SMA.',
        'cta_primary' => 'Jelajahi Produk',
        'cta_primary_url' => '/katalog',
        'cta_secondary' => 'Konsultasi Sekarang',
        'cta_secondary_url' => '#contact',
        // Photo on the first banner slide (the one with the main title above)
        'image' => 'img/gallery/teamwork.webp',
        'slides' => [
            ['image' => 'img/gallery/coding-class.webp', 'tag' => 'Coding & Programming', 'title' => 'Belajar Coding Jadi Seru Sejak SD', 'caption' => 'Siswa SD belajar logika pemrograman visual bersama guru.'],
            ['image' => 'img/gallery/robotics-class.webp', 'tag' => 'Robotika', 'title' => 'Rakit & Program Robot Sendiri', 'caption' => 'Merakit robot dan sensor di laboratorium sekolah.'],
            ['image' => 'img/gallery/presentation.webp', 'tag' => 'Asesmen', 'title' => 'Asesmen Potensi Minat dan Bakat', 'caption' => 'Kenali potensi, minat, dan bakat siswa kelas 1–12 untuk panduan penjurusan dan karier.'],
        ],
    ],

    // Number boxes right under the banner. "value" may hold tokens that are counted live:
    // {sekolah} = partner schools, {kontrak} = total programs (SP), {kategori} = active product categories.
    // "color" is a key of App\Filament\Pages\HomepageSettings::STAT_COLORS.
    'stats' => [
        'visible' => true,
        'items' => [
            ['value' => '{sekolah}+', 'label' => 'Sekolah Mitra Terverifikasi', 'color' => 'sky'],
            ['value' => '{kontrak}+', 'label' => 'Kontrak SP Terlaksana', 'color' => 'yellow'],
            ['value' => '{kategori} Pilar', 'label' => 'Solusi Edukasi Digital', 'color' => 'orange'],
            ['value' => '100%', 'label' => 'Kurikulum Merdeka & P5', 'color' => 'blue'],
        ],
    ],

    // Order here = order in the admin form. "visible" hides the whole section.
    'sections' => [
        'partners' => [
            'label' => 'Sekolah Mitra (logo berjalan)',
            'visible' => true,
            'title' => 'Telah Dipercaya oleh {jumlah}+ Sekolah Unggulan di Seluruh Indonesia',
            'loop_seconds' => 45,
        ],
        'produk' => [
            'label' => 'Produk LMS Erlass Academy',
            'visible' => true,
            'badge' => 'Platform LMS Erlass Academy',
            'title' => 'Produk Digital di LMS Erlass Academy',
            'subtitle' => 'Intrakurikuler, course, dan asesmen yang dijalankan langsung di platform erlass.academy, lengkap dengan materi, tugas, dan pemantauan progres siswa.',
        ],
        'solutions' => [
            'label' => 'Solusi Sekolah',
            'visible' => true,
            'badge' => 'Solusi Sekolah',
            'title' => 'Solusi Pendidikan Terintegrasi untuk Sekolah Anda',
            'subtitle' => 'Dirancang spesifik untuk mendukung peningkatan mutu akademik, literasi teknologi, dan pemetaan potensi siswa secara menyeluruh.',
            'items' => [
                [
                    'label' => 'Solusi 01',
                    'title' => 'Coding & Informatika',
                    'desc' => 'Kurikulum koding visual Scratch, Python tingkat lanjut, dan buku kerja informatika berjenjang dari kelas 1 SD hingga SMA.',
                    'points' => ['Ekskul Coding Scratch & Python', 'Modul Belajar LKPD TIK Jilid 1–6', 'Projek Portofolio & Game Coding'],
                    'cta_text' => 'Minta Penawaran Program',
                    'cta_url' => '#contact',
                    'icon' => 'code',
                    'color' => 'cyan',
                ],
                [
                    'label' => 'Solusi 02',
                    'title' => 'Robotic & Micro:bit',
                    'desc' => 'Eksplorasi rekayasa robotika praktis dengan Micro:bit Learning Kit, Erboblox, Jimu Robot, dan mikrokontroler sensor IoT.',
                    'points' => ['Paket Kit Micro:bit & Aksesoris', 'Robotik Explorer & Erboblox', 'Praktik Sensor & Mekatronika'],
                    'cta_text' => 'Minta Penawaran Program',
                    'cta_url' => '#contact',
                    'icon' => 'cpu',
                    'color' => 'orange',
                ],
                [
                    'label' => 'Solusi 03',
                    'title' => 'Erlass Academy LMS',
                    'desc' => 'Platform manajemen pembelajaran modern untuk monitoring kemajuan belajar siswa, tugas, bank soal digital, dan rapor berkala.',
                    'points' => ['Manajemen Kelas & Materi Digital', 'Bank Soal & Ujian CBT Sekolah', 'Dashboard Analitik Kepala Sekolah'],
                    'cta_text' => 'Minta Penawaran Program',
                    'cta_url' => '#contact',
                    'icon' => 'lms',
                    'color' => 'navy',
                ],
                [
                    'label' => 'Solusi 04',
                    'title' => 'Student Assessment',
                    'desc' => 'Asesmen Potensi, Minat, dan Bakat (PMB) siswa dari kelas 1 hingga 12 untuk panduan penjurusan akademik dan karier masa depan.',
                    'points' => ['Pemetaan Psikometrik Ilmiah', 'Laporan Individual per Siswa', 'Rekomendasi Konseling & Penjurusan'],
                    'cta_text' => 'Minta Penawaran Program',
                    'cta_url' => '#contact',
                    'icon' => 'shield',
                    'color' => 'yellow',
                ],
            ],
        ],
        'tentang' => [
            'label' => 'Tentang Kami',
            'visible' => true,
            'badge' => 'Tentang Kami',
            'title' => 'Erlass Academy, Mitra Sekolah dalam Pendidikan Teknologi',
            'subtitle' => 'Erlass Academy adalah lini pendidikan dari PT Erlass Prokreatif Indonesia yang berfokus pada pembelajaran Coding, Robotika, Micro:bit, Python, dan Web Development. Kami memadukan kurikulum, perangkat praktik, platform LMS, dan pendampingan instruktur agar program teknologi di sekolah berjalan konsisten dan terukur.',
            'image' => 'img/gallery/teamwork.webp',
            'cta_text' => 'Jadwalkan Konsultasi Sekolah',
            'cta_url' => '#contact',
            'items' => [
                [
                    'title' => 'Kurikulum Terstruktur',
                    'desc' => 'Materi berjenjang dari dasar logika hingga proyek nyata, selaras dengan capaian Kurikulum Merdeka dan P5.',
                    'icon' => 'clipboard',
                ],
                [
                    'title' => 'Instruktur Profesional',
                    'desc' => 'Pengajar berpengalaman dan tersertifikasi yang hadir langsung di sekolah maupun secara daring.',
                    'icon' => 'user',
                ],
                [
                    'title' => 'Pembelajaran Interaktif',
                    'desc' => 'Belajar sambil praktik: membuat game, merakit robot, dan memprogram perangkat secara langsung.',
                    'icon' => 'play',
                ],
                [
                    'title' => 'Sertifikat Pembelajaran',
                    'desc' => 'Setiap siswa yang menuntaskan program mendapatkan sertifikat sebagai bukti kompetensi dan portofolio.',
                    'icon' => 'badge',
                ],
                [
                    'title' => 'Pendampingan Program Sekolah',
                    'desc' => 'Tim Erlass mendampingi sekolah mulai dari perencanaan, pelaksanaan, hingga evaluasi program secara berkala.',
                    'icon' => 'calendar',
                ],
            ],
        ],
        'why-erlass' => [
            'label' => 'Why Erlass? (5 Pilar & Video)',
            'visible' => true,
            'badge' => 'Why Erlass?',
            'title' => 'Bukan Sekadar Produk, Tetapi Solusi Pendidikan',
            'subtitle' => 'Erlass memadukan kurikulum berstandar Kurikulum Merdeka, perangkat praktikum teruji, dan pendampingan instruktur berpengalaman agar program teknologi di sekolah Anda berjalan konsisten dan terukur.',
            'items' => [
                [
                    'title' => 'Kurikulum Adaptif',
                    'desc' => 'Terstruktur dari dasar logika hingga implementasi nyata, selaras dengan capaian pembelajaran Kurikulum Merdeka dan P5.',
                ],
                [
                    'title' => 'Platform Digital Terintegrasi',
                    'desc' => 'Dilengkapi LMS Erlass Academy untuk memantau kehadiran, progres materi, submission tugas, dan asesmen secara real-time.',
                ],
                [
                    'title' => 'Perangkat Pembelajaran Lengkap',
                    'desc' => 'Penyediaan learning kit Micro:bit, robotik Erboblox/Jimu, serta modul cetak dan panduan praktikum resmi tanpa membebani sekolah.',
                ],
                [
                    'title' => 'Pendampingan & Pembinaan Guru',
                    'desc' => 'Instruktur berpengalaman mengajar langsung ke sekolah didampingi sertifikasi dan pelatihan ToT (Training of Trainer) berkala bagi guru.',
                ],
                [
                    'title' => 'Ekosistem Belajar Berkelanjutan',
                    'desc' => 'Menghubungkan sekolah dengan kompetisi koding & robotika nasional, pameran karya siswa, seminar edukasi, dan jejaring komunitas sekolah se-Indonesia.',
                ],
            ],
        ],
        'program' => [
            'label' => 'Program Pendidikan',
            'visible' => true,
            'badge' => 'Program Pendidikan',
            'title' => 'Program untuk Seluruh Ekosistem Sekolah',
            'subtitle' => 'Dari kepala sekolah, guru, hingga siswa — setiap program dirancang fleksibel untuk jalur ekstrakurikuler maupun intrakurikuler.',
            'items' => [
                [
                    'audience' => 'Kepala Sekolah & Yayasan',
                    'title' => 'Program untuk Sekolah',
                    'desc' => 'Paket implementasi pembelajaran teknologi menyeluruh: kurikulum, perangkat, LMS, dan evaluasi program.',
                    'points' => ['Perencanaan program tahunan', 'Pengadaan kit & modul', 'Laporan capaian berkala'],
                    'cta_text' => 'Konsultasikan Program',
                    'cta_url' => '#contact',
                    'color' => 'cyan',
                    'span' => 'lg:col-span-2',
                ],
                [
                    'audience' => 'Guru TIK & Mapel',
                    'title' => 'Program untuk Guru',
                    'desc' => 'Pelatihan dan sertifikasi guru agar mampu mengajarkan coding dan robotika secara mandiri.',
                    'points' => ['Training of Trainer (ToT)', 'Workshop & webinar rutin', 'Sertifikat pelatihan'],
                    'cta_text' => 'Konsultasikan Program',
                    'cta_url' => '#contact',
                    'color' => 'orange',
                    'span' => 'lg:col-span-2',
                ],
                [
                    'audience' => 'Siswa SD – SMA',
                    'title' => 'Program untuk Siswa',
                    'desc' => 'Kelas pengembangan keterampilan digital, proyek portofolio, dan persiapan kompetisi teknologi.',
                    'points' => ['Kelas berjenjang', 'Proyek & portofolio', 'Pembinaan kompetisi'],
                    'cta_text' => 'Konsultasikan Program',
                    'cta_url' => '#contact',
                    'color' => 'yellow',
                    'span' => 'lg:col-span-2',
                ],
                [
                    'audience' => 'Di luar jam pelajaran',
                    'title' => 'Program Ekstrakurikuler',
                    'desc' => 'Ekskul Coding & Robotika mingguan dengan instruktur Erlass, lengkap dengan perangkat praktik dan showcase karya di akhir semester.',
                    'points' => ['Instruktur datang ke sekolah', 'Perangkat praktik disediakan', 'Showcase & sertifikat'],
                    'cta_text' => 'Konsultasikan Program',
                    'cta_url' => '#contact',
                    'color' => 'cyan',
                    'span' => 'lg:col-span-3',
                ],
                [
                    'audience' => 'Mata Pelajaran',
                    'title' => 'Program Intrakurikuler',
                    'desc' => 'Integrasi materi Informatika & Koding-KA ke dalam Mata Pelajaran sesuai Kurikulum Merdeka, didukung buku digital dan LMS.',
                    'points' => ['Modul Ajar Guru', 'Materi Siswa', 'Asesmen (Tugas, Kuis, dan Refleksi) terintegrasi LMS', 'Progress Siswa Terpantau', 'Sistem Penilaian Mudah'],
                    'cta_text' => 'Konsultasikan Program',
                    'cta_url' => '#contact',
                    'color' => 'orange',
                    'span' => 'lg:col-span-3',
                ],
            ],
        ],
        'products' => [
            'label' => 'Katalog Unggulan (carousel)',
            'visible' => true,
            'badge' => 'Katalog Unggulan',
            'title' => 'Program & Perangkat Paling Banyak Diminati Sekolah',
            'subtitle' => 'Modul, learning kit, dan program ekskul yang paling sering dipilih sekolah mitra Erlass.',
        ],
        'aktivitas' => [
            'label' => 'Aktivitas & Informasi',
            'visible' => true,
            'badge' => 'Aktivitas & Informasi',
            'title' => 'Kabar Terbaru dari Erlass',
            'subtitle' => 'Kompetisi, dokumentasi kegiatan, artikel, dan informasi program terbaru untuk sekolah mitra.',
        ],
        'collaborate' => [
            'label' => 'Kemitraan',
            'visible' => true,
            'badge' => "Let's Collaborate",
            'title' => 'Mari Wujudkan Transformasi Pendidikan Bersama Erlass',
            'subtitle' => 'Kami siap berkolaborasi merancang skema kerja sama yang fleksibel, akuntabel, dan berdampak nyata bagi ekosistem pendidikan Anda.',
            'items' => [
                [
                    'title' => 'Sekolah & Madrasah',
                    'desc' => 'Penyelenggaraan ekstrakurikuler koding & robotik, pengadaan modul TIK, dan workshop teknologi terjadwal.',
                    'cta_text' => 'Ajukan Kerja Sama Sekolah →',
                    'cta_url' => '#contact',
                    'icon' => 'building',
                    'color' => 'cyan',
                ],
                [
                    'title' => 'Yayasan Pendidikan',
                    'desc' => 'Standardisasi kurikulum digital multi-cabang sekolah, pemetaan potensi siswa massal, dan LMS terpusat.',
                    'cta_text' => 'Konsultasi Skala Yayasan →',
                    'cta_url' => '#contact',
                    'icon' => 'landmark',
                    'color' => 'yellow',
                ],
                [
                    'title' => 'Dinas Pendidikan',
                    'desc' => 'Program literasi komputasi wilayah, pelatihan kompetensi guru TIK, dan kompetisi inovasi teknologi daerah.',
                    'cta_text' => 'Program Kemitraan Dinas →',
                    'cta_url' => '#contact',
                    'icon' => 'scale',
                    'color' => 'orange',
                ],
                [
                    'title' => 'Mitra Bisnis & CSR',
                    'desc' => 'Penyaluran CSR edukasi teknologi, distributor perangkat belajar, dan kolaborasi strategis industri EdTech.',
                    'cta_text' => 'Hubungi Kemitraan Bisnis →',
                    'cta_url' => '#contact',
                    'icon' => 'users',
                    'color' => 'sky',
                ],
            ],
        ],
        'contact' => [
            'label' => 'Formulir Konsultasi',
            'visible' => true,
            'badge' => 'Konsultasi & Penawaran',
            'title' => 'Mulai Kolaborasi Bersama Tim Ahli Erlass',
            'subtitle' => 'Isi formulir di bawah ini. Tim konsultan pendidikan kami akan menghubungi Anda untuk memberikan penjelasan kurikulum, demonstrasi sistem, dan proposal penawaran resmi.',
        ],
    ],
];
