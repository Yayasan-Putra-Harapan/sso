<?php

return [
    'apps' => [
        'mdm' => [
            'name' => 'Master Data',
            'url' => 'https://mdm.putraharapan.my.id',
            'logo' => 'img/logo-yayasan.jpg',
            'description' => 'Pusat data induk siswa, guru, karyawan, dan unit pendidikan.',
        ],
        'siakre' => [
            'name' => 'Akreditasi',
            'url' => 'https://siakre.putraharapan.my.id',
            'description' => 'Sistem informasi akreditasi sekolah.',
        ],
        'walimurid' => [
            'name' => 'Wali Murid',
            'url' => 'https://walimurid.putraharapan.my.id',
            'description' => 'Portal informasi dan komunikasi wali murid.',
        ],
        'lms' => [
            'name' => 'LMS',
            'url' => 'https://lms.putraharapan.my.id',
            'description' => 'Learning Management System untuk pembelajaran daring.',
        ],
        'humas' => [
            'name' => 'Humas',
            'url' => 'https://humas.putraharapan.my.id',
            'description' => 'Manajemen informasi dan hubungan masyarakat.',
        ],
        'sipus' => [
            'name' => 'Perpustakaan',
            'url' => 'https://sipus.putraharapan.my.id',
            'description' => 'Sistem informasi perpustakaan.',
        ],
        'finance' => [
            'name' => 'Keuangan',
            'url' => 'https://finance.putraharapan.my.id',
            'description' => 'Sistem administrasi keuangan yayasan.',
        ],
        'portal' => [
            'name' => 'Portal Yayasan',
            'url' => env('SSO_PORTAL_URL', 'http://portal.localhost:8001'),
            'callback_path' => '/auth/sso/callback',
            'description' => 'Situs web resmi yayasan dan panel admin konten.',
        ],
    ],

    'callback_path' => env('SSO_CALLBACK_PATH', '/auth/callback'),
];
