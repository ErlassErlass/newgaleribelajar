<?php

/*
|--------------------------------------------------------------------------
| Public Satisfaction Survey Configuration (defaults)
|--------------------------------------------------------------------------
| Edited in the admin panel: Survey › Pengaturan Pertanyaan Survey.
| Saved values are stored in the settings table (key "survey") and merged
| over these defaults at boot.
*/

return [
    'header' => [
        'badge' => 'PT Erlass Prokreatif Indonesia',
        'title' => 'Survey Kepuasan Pelanggan',
        'subtitle' => 'Masukan Bapak/Ibu sangat berarti bagi kami untuk terus meningkatkan kualitas program ekstrakurikuler, pembelajaran, dan pelayanan tim Erlass Academy.',
    ],

    'identity' => [
        'jabatan_options' => ['Kepala Sekolah', 'PIC Ekskul', 'Wakil Kepala Sekolah', 'Lainnya'],
        'program_options' => ['Coding', 'Robotik', 'Bahasa Inggris', 'Lainnya'],
        'lama_kerjasama_options' => ['Kurang dari 3 bulan', '3–6 bulan', '6–12 bulan', 'Lebih dari 1 tahun'],
    ],

    'likert_sections' => [
        [
            'key' => 'program',
            'title' => '1. Program Ekstrakurikuler',
            'subtitle' => 'Menilai kualitas dan kesesuaian program dengan kebutuhan sekolah.',
            'items' => [
                'Program ekskul sesuai dengan kebutuhan dan visi sekolah.',
                'Materi pembelajaran sesuai dengan jenjang dan kemampuan siswa.',
                'Program memiliki tujuan dan capaian pembelajaran yang jelas.',
                'Program memberikan nilai tambah bagi pengembangan kompetensi siswa.',
                'Materi dan aktivitas pembelajaran menarik bagi siswa.',
            ],
        ],
        [
            'key' => 'marketing',
            'title' => '2. Pelayanan Marketing',
            'subtitle' => 'Menilai kualitas pelayanan tim marketing dalam menjalin hubungan dan memberikan dukungan kepada sekolah.',
            'items' => [
                'Tim marketing memberikan informasi program dengan jelas dan lengkap.',
                'Tim marketing responsif dalam menanggapi pertanyaan atau kebutuhan sekolah.',
                'Tim marketing bersikap ramah, sopan, dan profesional.',
                'Tim marketing memberikan solusi terhadap kendala yang dihadapi sekolah.',
                'Tim marketing melakukan kunjungan atau follow-up secara berkala.',
            ],
        ],
        [
            'key' => 'instruktur',
            'title' => '3. Performa Instruktur',
            'subtitle' => 'Menilai kompetensi, kedisiplinan, dan profesionalisme instruktur.',
            'items' => [
                'Instruktur menguasai materi pembelajaran dengan baik.',
                'Instruktur mampu menyampaikan materi secara jelas dan mudah dipahami.',
                'Instruktur memiliki sikap ramah, sabar, dan komunikatif kepada siswa.',
                'Instruktur hadir tepat waktu dan menjalankan tugas secara disiplin.',
                'Instruktur mampu mengelola kelas dan menjaga antusiasme siswa.',
            ],
        ],
        [
            'key' => 'pembayaran',
            'title' => '4. Pelayanan Pembayaran',
            'subtitle' => 'Menilai kemudahan dan profesionalisme proses administrasi pembayaran.',
            'items' => [
                'Informasi biaya program disampaikan secara transparan.',
                'Proses pembayaran mudah dan tidak menyulitkan sekolah.',
                'Tagihan atau invoice disampaikan dengan jelas dan tepat waktu.',
                'Konfirmasi pembayaran dan bukti transaksi ditangani dengan baik.',
                'Tim administrasi pembayaran responsif dalam menangani pertanyaan atau kendala.',
            ],
        ],
        [
            'key' => 'pembelajaran',
            'title' => '5. Pelayanan Pembelajaran di Kelas',
            'subtitle' => 'Menilai kualitas pelaksanaan kegiatan belajar mengajar di kelas.',
            'items' => [
                'Kegiatan pembelajaran berjalan sesuai silabus atau kurikulum program.',
                'Proses pembelajaran berlangsung aktif, interaktif, dan menyenangkan.',
                'Siswa mendapatkan kesempatan untuk praktik dan mengembangkan kreativitas.',
                'Sarana, media, atau perangkat pembelajaran tersedia dengan baik.',
                'Perkembangan dan hasil belajar siswa dapat terlihat atau terukur.',
            ],
        ],
        [
            'key' => 'komunikasi',
            'title' => '6. Komunikasi dan Penjadwalan Ekskul',
            'subtitle' => 'Menilai koordinasi antara penyelenggara program dan pihak sekolah.',
            'items' => [
                'Jadwal kegiatan ekskul dikomunikasikan dengan jelas sejak awal.',
                'Penjadwalan kegiatan sesuai dengan kesepakatan bersama sekolah.',
                'Perubahan jadwal diinformasikan dengan cepat dan jelas.',
                'Koordinasi antara pihak sekolah dan tim penyelenggara berjalan lancar.',
                'Tim penyelenggara memberikan solusi apabila terjadi kendala jadwal.',
            ],
        ],
    ],

    'evaluation' => [
        'apresiasi_label' => '1. Apa hal yang paling Bapak/Ibu apresiasi dari penyelenggaraan program ekstrakurikuler kami?',
        'kendala_label' => '2. Apa kendala atau kekurangan yang selama ini Bapak/Ibu rasakan dalam pelaksanaan program?',
        'aspek_peningkatan_label' => '3. Aspek pelayanan apa yang menurut Bapak/Ibu paling perlu kami tingkatkan?',
        'kesediaan_lanjut_label' => '4. Apakah Bapak/Ibu bersedia melanjutkan kerja sama program ekstrakurikuler untuk periode berikutnya?',
        'kesediaan_lanjut_options' => ['Ya', 'Ya, dengan beberapa perbaikan', 'Masih mempertimbangkan', 'Tidak'],
        'saran_harapan_label' => '5. Apa saran atau harapan Bapak/Ibu untuk pengembangan program ke depannya?',
    ],
];
