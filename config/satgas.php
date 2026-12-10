<?php

return [
    'kategori' => [
        'Kekerasan seksual',
        'Pelecehan seksual verbal',
        'Pelecehan seksual fisik',
        'Perundungan',
        'Diskriminasi',
        'Kekerasan berbasis daring',
        'Lainnya',
    ],

    'kategori_artikel' => [
        'Pengumuman',
        'Berita',
        'Edukasi',
        'Panduan',
        'Pendampingan',
        'Layanan',
        'Privasi',
        'Prosedur',
    ],

    'kontak' => [
        'telepon' => env('SATGAS_TELEPON', '0812-3456-7890'),
        'email'   => env('SATGAS_EMAIL', 'satgassakti@sakti.ac.id'),
    ],

    'chatbot' => [
        'batas_harian' => (int) env('CHATBOT_BATAS_HARIAN', 500),
    ],

    'darurat' => [
        'diri' => [
            'bunuh diri',
            'ingin mati',
            'mau mati',
            'pengen mati',
            'mengakhiri hidup',
            'menyakiti diri',
            'melukai diri',
            'self harm',
            'tidak ingin hidup',
            'tidak mau hidup lagi',
            'lebih baik mati',
        ],
        'bahaya' => [
            'sedang diperkosa',
            'lagi diperkosa',
            'akan diperkosa',
            'mau diperkosa',
            'sedang dipaksa',
            'lagi dipaksa',
            'sedang diancam',
            'lagi diancam',
            'dalam bahaya',
            'tolong saya',
            'tolong aku',
            'minta tolong',
            'darurat',
            'sedang dipukul',
            'lagi dipukul',
            'sedang dikejar',
            'lagi dikejar',
            'disekap',
        ],
    ],
    
    'retensi_bulan' => (int) env('RETENSI_BULAN', 12),

    'quick_exit_url' => env('QUICK_EXIT_URL', 'https://www.google.com'),
];
