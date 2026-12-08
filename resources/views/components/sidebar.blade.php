@props([
    'menu' => null,
    'academicYear' => '2026/2027 • Ganjil',
    'role' => null,
    'context' => null,
])

@php
    $role = strtolower(str_replace(
        [' ', '-'],
        '_',
        $role ?? ($context['role'] ?? null) ?? auth()->user()?->role ?? request('role', 'wali_kelas')
    ));
    $presensiMenus = [
    'siswa' => [
        [
            'label' => 'Presensi',
            'icon' => 'presensi',
            'href' => route('presensi.siswa'),
            'pattern' => 'presensi.siswa',
        ],
    ],

    'admin' => [
        [
            'label' => 'Presensi',
            'icon' => 'presensi',
            'href' => route('presensi.admin.riwayat'),
            'pattern' => 'presensi.admin.riwayat',
        ],
        [
            'label' => 'Admin Presensi',
            'icon' => 'scan',
            'href' => route('presensi.admin'),
            'pattern' => 'presensi.admin',
        ],
    ],

    'budaya_positif' => [
        [
            'label' => 'Presensi',
            'icon' => 'presensi',
            'href' => route('presensi.budaya-positif'),
            'pattern' => 'presensi.budaya-positif',
        ],
        [
            'label' => 'Admin Presensi',
            'icon' => 'scan',
            'href' => route('presensi.budaya-positif.admin-presensi'),
            'pattern' => 'presensi.budaya-positif.admin-presensi',
        ],
    ],

    'guru' => [
        [
            'label' => 'Presensi',
            'icon' => 'presensi',
            'href' => route('presensi.guru'),
            'pattern' => 'presensi.guru',
        ],
    ],

    'kurikulum' => [
        [
            'label' => 'Presensi',
            'icon' => 'presensi',
            'href' => route('presensi.kurikulum'),
            'pattern' => 'presensi.kurikulum',
        ],
    ],
];

    $presensiItems = $presensiMenus[$role] ?? [];

    // ==============================================================
    // Modul A3 (BK): tingkat kelas siswa untuk menu peminatan (dari branch final).
    // ==============================================================
    $tingkat = strtoupper(
        $context['grade']
        ?? auth()->user()?->siswa?->riwayatKelasAktif?->kelas?->tingkat
        ?? 'X'
    );

    // ==============================================================
    // A3 - PEMINATAN & BIMBINGAN KONSELING MENU ITEMS
    // ==============================================================
    $a3Label = 'Bimbingan Konseling';
    $a3SubTitle = 'Bimbingan Konseling';
    $a3Items = [];

    $isGuruBk = in_array($role, ['guru_bk', 'bk'], true)
        || ($role === 'guru' && auth()->check() && auth()->user()->penugasanBk()->exists());

    if ($role === 'admin') {
        $a3Label = 'Pemetaan Minat & Konseling';
        $a3SubTitle = 'Admin';
        $a3Items = [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard*'],
            ['label' => 'Dimensi RIASEC', 'icon' => 'sliders', 'route' => 'admin.dimensi', 'pattern' => 'admin.dimensi*'],
            ['label' => 'Pertanyaan Tes', 'icon' => 'target', 'route' => 'admin.soal', 'pattern' => 'admin.soal*'],
            ['label' => 'Mapel Pilihan', 'icon' => 'book', 'route' => 'admin.mapel', 'pattern' => 'admin.mapel*'],
            ['label' => 'Program Studi', 'icon' => 'building', 'route' => 'admin.prodi', 'pattern' => 'admin.prodi*'],
            ['label' => 'Profesi', 'icon' => 'user-star', 'route' => 'admin.profesi', 'pattern' => 'admin.profesi*'],
        ];
    } elseif ($isGuruBk) {
        $a3Label = 'Bimbingan Konseling';
        $a3SubTitle = 'Guru Bimbingan Konseling';
        $a3Items = [
            ['label' => 'Dashboard BK', 'icon' => 'home', 'route' => 'bk.dashboard', 'pattern' => 'bk.dashboard*'],
            ['label' => 'Rekap Tes RIASEC', 'icon' => 'table', 'route' => 'bk.rekap-tes', 'pattern' => 'bk.rekap-tes*'],
            ['label' => 'Pengajuan BK', 'icon' => 'message', 'route' => 'bk.pengajuan', 'pattern' => 'bk.pengajuan*'],
            ['label' => 'Validasi Mapel', 'icon' => 'book', 'route' => 'bk.validasi', 'pattern' => 'bk.validasi*'],
            ['label' => 'Riwayat Bimbingan', 'icon' => 'history', 'route' => 'bk.riwayat', 'pattern' => 'bk.riwayat*'],
        ];
    } elseif ($role === 'siswa') {
        if ($tingkat === 'XI') {
            $a3Label = 'Bimbingan Konseling';
            $a3SubTitle = 'Siswa Kelas XI';
            $a3Items = [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'siswa.dashboard', 'pattern' => 'siswa.dashboard*'],
                ['label' => 'Hasil Tes', 'icon' => 'chart', 'route' => 'siswa.hasil', 'pattern' => 'siswa.hasil*'],
                ['label' => 'Rekomendasi Mapel', 'icon' => 'book', 'route' => 'siswa.mapel-pilihan', 'pattern' => 'siswa.mapel-pilihan*'],
                ['label' => 'Riwayat Tes', 'icon' => 'history', 'route' => 'siswa.riwayat-tes', 'pattern' => 'siswa.riwayat-tes*'],
                ['label' => 'Pengajuan BK', 'icon' => 'message', 'route' => 'siswa.pengajuan-bk', 'pattern' => 'siswa.pengajuan-bk*'],
            ];
        } elseif ($tingkat === 'XII') {
            $a3Label = 'Peminatan & Konseling';
            $a3SubTitle = 'Siswa Kelas XII';
            $a3Items = [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'siswa.dashboard', 'pattern' => 'siswa.dashboard*'],
                ['label' => 'Tes RIASEC', 'icon' => 'clipboard', 'route' => 'siswa.tes.petunjuk', 'pattern' => 'siswa.tes*'],
                ['label' => 'Hasil Tes', 'icon' => 'chart', 'route' => 'siswa.hasil', 'pattern' => 'siswa.hasil*'],
                ['label' => 'Rekomendasi Prodi', 'icon' => 'building', 'route' => 'siswa.rekomendasi-prodi', 'pattern' => 'siswa.rekomendasi-prodi*'],
                ['label' => 'Riwayat Tes', 'icon' => 'history', 'route' => 'siswa.riwayat-tes', 'pattern' => 'siswa.riwayat-tes*'],
                ['label' => 'Pengajuan BK', 'icon' => 'message', 'route' => 'siswa.pengajuan-bk', 'pattern' => 'siswa.pengajuan-bk*'],
            ];
        } else {
            // Default Kelas X
            $a3Label = 'Peminatan & Konseling';
            $a3SubTitle = 'Siswa Kelas X';
            $a3Items = [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'siswa.dashboard', 'pattern' => 'siswa.dashboard*'],
                ['label' => 'Tes RIASEC', 'icon' => 'clipboard', 'route' => 'siswa.tes.petunjuk', 'pattern' => 'siswa.tes*'],
                ['label' => 'Hasil Tes', 'icon' => 'chart', 'route' => 'siswa.hasil', 'pattern' => 'siswa.hasil*'],
                ['label' => 'Rekomendasi Mapel', 'icon' => 'book', 'route' => 'siswa.mapel-pilihan', 'pattern' => 'siswa.mapel-pilihan*'],
                ['label' => 'Riwayat Tes', 'icon' => 'history', 'route' => 'siswa.riwayat-tes', 'pattern' => 'siswa.riwayat-tes*'],
                ['label' => 'Pengajuan BK', 'icon' => 'message', 'route' => 'siswa.pengajuan-bk', 'pattern' => 'siswa.pengajuan-bk*'],
            ];
        }
    } elseif (in_array($role, ['budaya_positif', 'kurikulum', 'kesiswaan', 'guru', 'wali_kelas'], true)) {
        $a3Label = 'Bimbingan Konseling';
        $a3Items = [];
    } else {
        // Fallback jika role lain
        $a3Label = 'Bimbingan Konseling';
        $a3SubTitle = 'Peminatan & BK';
        $a3Items = [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'siswa.dashboard', 'pattern' => 'siswa.dashboard*'],
            ['label' => 'Dashboard Guru BK', 'icon' => 'user-star', 'route' => 'bk.dashboard', 'pattern' => 'bk.dashboard*'],
        ];
    }


    // Menu Akademik (A2) mengikuti peran aktif pengguna (App\Support\WebNavigation).
    $peranAktif = auth()->check() ? \App\Support\AcademicAccess::peranAktif() : null;
    // Ikon menu Operator & Admin Kurikulum (Figma "Sidebar Admin"); label lain memakai aturan di bawahnya.
    $ikonAdmin = [
        'Tahun Ajaran' => 'calendar', 'Mata Pelajaran' => 'book', 'Rombel & Pengampu' => 'layers', 'Wali Kelas' => 'user-check',
        'Periode & Penguncian' => 'lock', 'KKTP & Deskripsi' => 'sliders', 'Rekap Nilai (DKN)' => 'table', 'Format Rapor' => 'file',
        'Cetak Rapor' => 'printer', 'Terbitkan Rapor' => 'megaphone', 'Arsip Rapor' => 'archive',
        'Akun & Peran' => 'key', 'Data Siswa' => 'user', 'Data Guru' => 'users', 'Data Kelas' => 'building',
        // 'Relasi Orang Tua–Anak' => 'link',
    ];
    $peranAdmin = in_array($peranAktif, ['ADMIN', 'KURIKULUM'], true);
    $ikonAkademik = fn (string $label) => match (true) {
        $peranAdmin && isset($ikonAdmin[$label]) => $ikonAdmin[$label],
        str_contains($label, 'Dashboard'), str_contains($label, 'Beranda') => 'grid',
        str_contains($label, 'Verifikasi') => 'check',
        str_contains($label, 'Input'), str_contains($label, 'TP'), str_contains($label, 'Pelengkap') => 'pencil',
        str_contains($label, 'Rekap'), str_contains($label, 'Nilai') => 'table',
        str_contains($label, 'Cetak'), str_contains($label, 'Rapor') => 'printer',
        default => 'file',
    };
    $akademikItems = (auth()->check() && ! auth()->user()->must_change_password)
        ? collect(\App\Support\WebNavigation::links())
            ->map(fn ($label, $url) => ['label' => $label, 'icon' => $ikonAkademik($label), 'href' => url($url), 'path' => ltrim($url, '/')])
            ->values()->all()
        : [];

    // Peran A2 lain milik pengguna (mis. Guru Mapel + Wali Kelas): pindah peran aktif lewat
    // POST /api/auth/switch-role (ditangani resources/js/siakad-api.js, form[data-auth]).
    $peranLain = $akademikItems
        ? collect(auth()->user()->kodeRoles())
            ->filter(fn ($k) => $k !== $peranAktif && array_key_exists($k, config('siakad.roles')))
            ->mapWithKeys(fn ($k) => [$k => config('siakad.roles')[$k]])->all()
        : [];

// Menu default (Wali Kelas). Backend bisa mengirim $menu sendiri.
$defaultMenu = [
    [
        'label' => 'Presensi',
        'icon' => 'calendar',
        'sub_title' => 'Presensi',
        'items' => $presensiItems,
    ],
    [
        'label' => 'Akademik',
        'icon' => 'file',
        'sub_title' => $akademikItems
            ? ($peranAktif === 'KURIKULUM'
                ? 'Kurikulum'
                : (config('siakad.roles')[$peranAktif] ?? 'Akademik'))
            : 'Wali Kelas',
        'items' => $role === 'budaya_positif' ? [] : ($akademikItems ?: [
            ['label' => 'Dashboard Kelas', 'icon' => 'grid', 'route' => 'dashboard-kelas.index', 'pattern' => 'dashboard-kelas.*'],
            ['label' => 'Verifikasi Nilai', 'icon' => 'check', 'route' => 'verifikasi-nilai.index', 'pattern' => 'verifikasi-nilai.*'],
            ['label' => 'Pelengkap Rapor', 'icon' => 'pencil', 'route' => null],
            ['label' => 'Rekap Nilai (DKN)', 'icon' => 'table', 'route' => 'rekap-nilai.index', 'pattern' => 'rekap-nilai.*'],
            ['label' => 'Cetak Rapor', 'icon' => 'printer', 'route' => null],
        ]),
        ...($role === 'budaya_positif' ? ['href' => '#'] : []),
    ],
    ...($role === 'kesiswaan' ? [] : [[
        'label' => $a3Label,
        'icon' => 'shield',
        'sub_title' => $a3SubTitle,
        'items' => $a3Items,
        ...($a3Items ? [] : ['href' => '#']),
    ]]),
    ...($role === 'admin' ? [[
        'label' => 'Portal Orang Tua',
        'icon' => 'home',
        'sub_title' => 'Admin',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'grid',
                'route' => 'admin.portal-orang-tua.dashboard',
                'pattern' => 'admin.portal-orang-tua.dashboard',
            ],
            [
                'label' => 'Manajemen Pengguna',
                'icon' => 'users',
                'route' => 'admin.users.index',
                'pattern' => 'admin.users.*',
            ],
            [
                'label' => 'Relasi Orang Tua dan Siswa',
                'icon' => 'link',
                'route' => 'admin.relations.index',
                'pattern' => 'admin.relations.*',
            ],
                        [
                'label' => 'Notifikasi WhatsApp',
                'icon' => 'message',
                'route' => 'admin.notifications.index',
                'pattern' => 'admin.notifications.*',
            ],
            // [
            //     'label' => 'Pengaturan',
            //     'icon' => 'sliders',
            //     'route' => 'admin.settings.index',
            //     'pattern' => 'admin.settings.*',
            // ],
        ],
    ]] : []),
];

    $menu = $menu ?? (
        $role === 'orang_tua'
            ? [[
                'label' => 'Portal Orang Tua',
                'icon' => 'home',
                'sub_title' => 'LAYANAN ORANG TUA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'icon' => 'grid',
                        'href' => route('portal.dashboard'),
                        'pattern' => 'portal.dashboard',
                    ],
                    [
                        'label' => 'Profil Siswa',
                        'icon' => 'user',
                        'href' => route('portal.profil'),
                        'pattern' => 'portal.profil',
                    ],
                    [
                        'label' => 'Rekap Presensi',
                        'icon' => 'calendar',
                        'href' => route('portal.presensi'),
                        'pattern' => 'portal.presensi',
                    ],
                    [
                        'label' => 'Akademik dan Nilai',
                        'icon' => 'file',
                        'href' => route('portal.akademik'),
                        'pattern' => 'portal.akademik',
                    ],
                    [
                        'label' => 'Minat-Bakat & Karir',
                        'icon' => 'target',
                        'href' => route('portal.minat-bakat'),
                        'pattern' => 'portal.minat-bakat',
                    ],
                ],
            ]]
            : (
                $role === 'budaya_positif'
                    ? $presensiItems
                    : array_merge(
                        $presensiItems,
                        array_slice($defaultMenu, 1)
                    )
            )
    );

    // Halaman pengaturan (semua role): sidebar hanya berisi menu Pengaturan.
    if (request()->routeIs('pengaturan.*')) {
        $menu = [[
            'label' => 'Pengaturan',
            'icon'  => 'settings',
            'items' => [
                ['label' => 'Profil', 'icon' => 'user', 'route' => 'pengaturan.profil', 'pattern' => 'pengaturan.profil*'],
                ['label' => 'Keamanan', 'icon' => 'lock', 'route' => 'pengaturan.keamanan', 'pattern' => 'pengaturan.keamanan*'],
            ],
        ]];
    }

    $resolve  = fn (?string $route) => ($route && \Illuminate\Support\Facades\Route::has($route)) ? route($route) : '#';
    $isActive = fn (?string $pattern) => $pattern && request()->routeIs($pattern);
    // Item boleh memakai 'route' (nama route) atau 'href' + 'path' (URL, mis. menu A2).
    $itemHref   = fn (array $i) => $i['href'] ?? $resolve($i['route'] ?? null);
    $itemActive = fn (array $i) => $isActive($i['pattern'] ?? $i['route'] ?? null)
        || (! empty($i['path']) && request()->is($i['path'], $i['path'].'/*'));

    $icons = [
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'presensi' => '<g transform="translate(2 2) scale(1.4286)" fill="none" stroke="currentColor" stroke-width="0.85" stroke-linecap="round" stroke-linejoin="round"><path d="M5.39 2.41c-.87.04-1.722.134-2.553.23a2.094 2.094 0 0 0-1.835 1.84C.882 5.558.766 6.673.766 7.813s.116 2.256.236 3.335c.108.96.875 1.727 1.835 1.838c1.084.125 2.204.25 3.35.25c1.147 0 2.267-.125 3.351-.25a2.094 2.094 0 0 0 1.834-1.838a39 39 0 0 0 .212-2.38"/><path d="m10.108 1.303l-3.685 4.18l-.504 2.375c-.082.382.317.744.69.626l2.362-.742l3.806-4.005c.633-.665.522-1.778-.243-2.455c-.747-.66-1.833-.652-2.426.02Z"/></g>',
        'file'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
        'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'home'     => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'check'    => '<path d="M20 6 9 17l-5-5"/>',
        'pencil'   => '<path d="M17 3a2.8 2.8 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5z"/><path d="m15 5 4 4"/>',
        'table'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 4v16"/>',
        'printer'  => '<path d="M6 9V2h12v7"/><rect x="6" y="14" width="12" height="8"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/>',
        'chev'     => '<path d="m6 9 6 6 6-6"/>',
        'qr'       => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v2M17 20h4M20 18v3"/>',
        'map-pin'  => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/>',
        'history'  => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
        'scan'     => '<path d="M4 8V4h4M16 4h4v4M20 16v4h-4M8 20H4v-4M4 12h16"/>',
        'book'       => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'layers'     => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>',
        'user-check' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>',
        'lock'       => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'sliders'    => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
        'megaphone'  => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'archive'    => '<rect x="2" y="3" width="20" height="5" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8M10 12h4"/>',
        'key'        => '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3L22 7l-3-3"/>',
        'user'       => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'users'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'building'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>',
        'link'       => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        // Ikon menu modul A3 (BK)
        'user-star' => '<circle cx="10" cy="8" r="4"/><path d="M3 21a7 7 0 0 1 10.5-6"/><path d="m18 14 1.2 2.4 2.6.4-1.9 1.8.5 2.6-2.4-1.3-2.4 1.3.5-2.6-1.9-1.8 2.6-.4z"/>',
        'target'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'file-text' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/>',
        'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>',
        'chart'     => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'settings'  => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/>',
        'message'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    ];

    $svg = fn (string $name, string $class = 'sb-icon') => '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';
@endphp

<aside @class(['sb', 'sb--figma' => in_array($peranAktif, ['WALI_KELAS', 'ADMIN', 'KURIKULUM'], true)]) id="app-sidebar" aria-label="Navigasi utama">
    <a href="{{ url('/') }}" class="sb-brand">
        <img class="sb-brand__logo" src="{{ asset('images/logo-siakad.png') }}" alt="">
        <span class="sb-brand__text">
            <span class="sb-brand__name">SIAKAD</span>
            <span class="sb-brand__school">SMA Negeri 1 Malang</span>
        </span>
    </a>

    <div class="sb-scroll">
        <p class="sb-label">Modul utama</p>

        <nav class="sb-nav" aria-label="Modul utama">
            @foreach ($menu as $m)
                @php
                    $items       = $m['items'] ?? [];
                    $groupActive = collect($items)->contains(fn ($i) => $itemActive($i));
                @endphp

                <div class="sb-group {{ $groupActive ? 'is-open' : '' }}">
                    @if (count($items))
                        <button type="button"
                                class="sb-item sb-toggle"
                                aria-expanded="{{ $groupActive ? 'true' : 'false' }}">
                            {!! $svg($m['icon'] ?? 'grid') !!}
                            <span class="sb-item__text">{{ $m['label'] }}</span>
                            {!! $svg('chev', 'sb-chevron') !!}
                        </button>

                        <div class="sb-submenu">
                            @if (! empty($m['sub_title']))
                                <p class="sb-label">{{ $m['sub_title'] }}</p>
                            @endif

                            <nav class="sb-nav" aria-label="{{ $m['label'] }}">
                                @foreach ($items as $item)
                                    @php $active = $itemActive($item); @endphp
                                    <a href="{{ $itemHref($item) }}"
                                       class="sb-sub {{ $active ? 'is-active' : '' }}"
                                       @if ($active) aria-current="page" @endif>
                                        {!! $svg($item['icon']) !!}
                                        <span class="sb-item__text">{{ $item['label'] }}</span>
                                    </a>
                                @endforeach

                                {{-- Sidebar Admin (Operator/Kurikulum) hanya berisi menu perannya. Wali Kelas tetap bisa pindah ke peran A2 lain (mis. Guru Mapel). --}}
                                @if ($m['label'] === 'Akademik' && ! in_array($peranAktif, ['ADMIN', 'KURIKULUM'], true))
                                    @foreach ($peranLain as $kode => $labelPeran)
                                        <form method="POST" action="/api/auth/switch-role" data-auth="switch-role">
                                            @csrf
                                            <input type="hidden" name="peran" value="{{ $kode }}">
                                            <button type="submit" class="sb-sub">
                                                {!! $svg('history') !!}
                                                <span class="sb-item__text">Masuk sebagai {{ $labelPeran }}</span>
                                            </button>
                                            <span data-error role="alert" class="sb-label"></span>
                                        </form>
                                    @endforeach
                                @endif
                            </nav>
                        </div>
                    @else
                        @php
                            $active = $isActive($m['pattern'] ?? null);
                        @endphp

                        <a href="{{ $m['href'] ?? '#' }}"
                        class="sb-item {{ $active ? 'is-active' : '' }}"
                        @if ($active) aria-current="page" @endif>
                            {!! $svg($m['icon'] ?? 'grid') !!}
                            <span class="sb-item__text">{{ $m['label'] }}</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </nav>
    </div>

    <div class="sb-footer">
        <div class="sb-year">
            {!! $svg('calendar') !!}
            <div>
                <p class="sb-year__label">Tahun ajaran</p>
                <p class="sb-year__value">{{ $academicYear }}</p>
            </div>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-sub sb-logout">
                    {!! $svg('logout') !!}
                    <span class="sb-item__text">Keluar</span>
                </button>
            </form>
        @else
            <a href="#" class="sb-sub sb-logout">
                {!! $svg('logout') !!}
                <span class="sb-item__text">Keluar</span>
            </a>
        @endif
    </div>
</aside>

<div class="sb-overlay" data-sidebar-toggle hidden></div>

<script>
    (function () {
        var sb = document.getElementById('app-sidebar');
        if (!sb) return;

        // Setiap dropdown dapat dibuka atau ditutup secara independen.
        sb.addEventListener('click', function (e) {
            var btn = e.target.closest('.sb-toggle');
            if (!btn) return;

            var group = btn.closest('.sb-group');
            if (!group) return;

            var open = !group.classList.contains('is-open');

            group.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        // Drawer di layar kecil.
        var overlay = document.querySelector('.sb-overlay');

        document.addEventListener('click', function (e) {
            if (!e.target.closest('[data-sidebar-toggle]')) return;

            var open = sb.classList.toggle('is-open');

            if (overlay) overlay.hidden = !open;
        });
    })();
</script>