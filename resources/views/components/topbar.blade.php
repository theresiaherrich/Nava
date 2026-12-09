@props([
    'name' => auth()->user()?->nama ?? 'Pengguna',
    'role' => auth()->user()?->role ?? '',
    'initials' => null,
    'academicYear' => '2026/2027 · Ganjil',
    'academicYears' => null,            // daftar pilihan tahun ajaran; null = hanya tahun aktif
    'notifications' => [],              // [['judul','keterangan','waktu','baru' => bool, 'url' => opsional]]
    'searchPlaceholder' => 'Cari siswa (nama / NISN)...',
    'searchMode' => 'siswa',            // siswa = cari data siswa (staf); menu = cari menu sidebar saja (siswa & orang tua); none = tanpa pencarian
    'searchAction' => '#',              // TODO (backend): arahkan ke route pencarian siswa
    'profileUrl' => '#',                // TODO (backend): route profil
])

@php
    // Inisial otomatis dari nama bila tidak dikirim, gelar setelah koma diabaikan.
    if (! $initials) {
        $words    = preg_split('/\s+/', trim(strtok($name, ',')));
        $initials = mb_strtoupper(collect($words)->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    }

    $academicYears = $academicYears ?: [$academicYear];
    $unread        = collect($notifications)->where('baru', true)->count();

    $userFoto = auth()->user()?->foto;

    $fotoUrl = $userFoto
        ? \App\Support\Foto::url($userFoto)
        : null;

    $isHalamanPengaturan = request()->routeIs('pengaturan.*');

$peranAktif = \App\Support\AcademicAccess::peranAktif();

$dashboardUrl = match ($peranAktif) {
    'ADMIN' => route('admin.dashboard'),
    'KURIKULUM' => url('/kurikulum/dashboard'),
    'KESISWAAN' => url('/kesiswaan/dashboard'),
    'WALI_KELAS' => url('/wali-kelas/dashboard'),
    'GURU' => url('/guru/dashboard'),
    'SISWA' => route('siswa.dashboard'),
    'ORANG_TUA' => route('portal.dashboard'),
    default => route('dashboard'),
};

    $icons = [
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'bell'   => '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
        'chev'   => '<path d="m6 9 6 6 6-6"/>',
        'menu'   => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/>',
        'check'  => '<path d="M20 6 9 17l-5-5"/>',
        'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7H10v7H4a1 1 0 0 1-1-1z"/>',
        'settings' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="2" y1="14" x2="6" y2="14"/><line x1="10" y1="8" x2="14" y2="8"/><line x1="18" y1="16" x2="22" y2="16"/>',
    ];
    $svg = fn (string $n, string $c = 'tb-icon') => '<svg class="'.$c.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$n] ?? '').'</svg>';
@endphp

@vite(['resources/css/topbar.css', 'resources/js/topbar.js'])

<header class="tb" data-topbar>
    <button type="button" class="tb-icon-btn tb-menu" data-sidebar-toggle aria-label="Buka menu navigasi">
        {!! $svg('menu') !!}
    </button>

    {{-- Pencarian: siswa & orang tua hanya mencari menu sendiri (di sisi browser, tanpa data siswa lain). --}}
    @if ($searchMode !== 'none')
    <form class="tb-search relative" action="{{ $searchAction }}" method="GET" role="search" data-tb-search data-tb-mode="{{ $searchMode }}">
        <button type="button" class="tb-search__toggle" data-tb-search-toggle aria-label="Buka pencarian">
            {!! $svg('search') !!}
        </button>
        <label class="tb-search__field">
            {!! $svg('search', 'tb-icon tb-search__icon') !!}
            <span class="tb-sr">{{ $searchMode === 'menu' ? 'Cari menu' : 'Cari siswa' }}</span>
            <input type="search" name="q" class="tb-search__input" placeholder="{{ $searchMode === 'menu' ? 'Cari menu...' : $searchPlaceholder }}"
                   autocomplete="off" data-tb-search-input>
            <kbd class="tb-kbd" data-tb-kbd title="Pintasan keyboard">⌘K</kbd>
        </label>
        <ul class="absolute top-full right-0 left-0 z-50 mt-2 max-h-80 overflow-y-auto rounded-control border border-line bg-surface p-1 shadow-card" data-tb-results hidden></ul>
        <template data-tb-result-tpl>
            <li><a class="block rounded-md px-3 py-2 text-sm text-ink-2 hover:bg-primary-faint"></a></li>
        </template>
    </form>
    @endif

    <div class="tb-actions">
        {{-- Tahun ajaran --}}
        <div class="tb-dd" data-tb-dd>
            <button type="button" class="tb-year" data-tb-dd-toggle aria-haspopup="listbox" aria-expanded="false">
                <span data-tb-year-label>{{ $academicYear }}</span>
                {!! $svg('chev', 'tb-icon tb-chev') !!}
            </button>
            <ul class="tb-menu-list tb-menu-list--year" role="listbox" hidden data-tb-dd-menu>
                @foreach ($academicYears as $year)
                    <li>
                        {{-- TODO (backend): ganti tahun ajaran aktif di sesi / query string --}}
                        <button type="button" role="option" class="tb-menu-item {{ $year === $academicYear ? 'is-selected' : '' }}"
                                aria-selected="{{ $year === $academicYear ? 'true' : 'false' }}"
                                data-tb-year="{{ $year }}">
                            <span>{{ $year }}</span>
                            {!! $svg('check', 'tb-icon tb-tick') !!}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Profil --}}
        <div class="tb-dd" data-tb-dd>
            <button type="button" class="tb-profile" data-tb-dd-toggle aria-haspopup="menu" aria-expanded="false">
                <span class="tb-avatar">
                    @if ($fotoUrl)
                        <img
                            src="{{ $fotoUrl }}"
                            alt="Foto profil {{ $name }}"
                            class="tb-avatar__image"
                        >
                    @else
                        {{ $initials }}
                    @endif
                </span>
                <span class="tb-profile__text">
                    <span class="tb-profile__name">{{ $name }}</span>
                    <span class="tb-profile__role">{{ $role }}</span>
                </span>
                {!! $svg('chev', 'tb-icon tb-chev') !!}
            </button>
<div class="tb-menu-list tb-menu-list--profile" role="menu" hidden data-tb-dd-menu>
    <div class="tb-profile__mobile">
        <p class="tb-profile__name">{{ $name }}</p>
        <p class="tb-profile__role">{{ $role }}</p>
    </div>

    @if ($isHalamanPengaturan)
        <a href="{{ $dashboardUrl }}" class="tb-menu-item" role="menuitem">
            {!! $svg('home') !!}
            Dashboard
        </a>
    @else
        <a href="{{ route('pengaturan.profil') }}" class="tb-menu-item" role="menuitem">
            {!! $svg('settings') !!}
            Pengaturan
        </a>
    @endif

    <hr class="tb-sep">

    @if (\Illuminate\Support\Facades\Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="tb-menu-item is-danger" role="menuitem">
                {!! $svg('logout') !!}
                Keluar
            </button>
        </form>
    @else
        <a href="#" class="tb-menu-item is-danger" role="menuitem">
            {!! $svg('logout') !!}
            Keluar
        </a>
    @endif
</div>
        </div>
    </div>
</header>
