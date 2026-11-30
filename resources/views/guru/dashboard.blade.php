{{--
    Dashboard Guru Mapel (Figma A2 guru mapel 1.1; ?state=kosong = 1.5).
    Di-include dari academic/dashboard.blade.php khusus endpoint /guru/dashboard.
    Data: App\Support\Dummy\DashboardGuruDummy (TODO API: ganti dengan /api/guru/dashboard + /api/notifikasi).
--}}
@php
    $d = \App\Support\Dummy\DashboardGuruDummy::get(request()->query('state') === 'kosong');
    $sekarang = now('Asia/Jakarta')->locale('id');
    $jam = (int) $sekarang->format('G');
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $rombel = $d['rombel'];
    $stat = $d['statistik'];
    $revisi = array_values(array_filter($rombel, fn ($r) => $r['status'] === 'revisi'));
    $status = [
        'terkirim' => ['Nilai terkirim', 'info'],
        'sedang_diisi' => ['Sedang diisi', 'warning'],
        'belum_tp' => ['TP belum ditulis', 'danger'],
        'revisi' => ['Perlu revisi', 'violet'],
        'belum_mulai' => ['Belum mulai', 'neutral'],
        'disetujui' => ['Disetujui', 'success'],
        'terkunci' => ['Terkunci', 'success'],
    ];
    $ikonAktivitas = ['revisi' => ['alert', 'warning'], 'terkirim' => ['send', 'info'], 'disetujui' => ['check', 'success']];
    $semesterAktif = collect($d['semester'])->firstWhere('aktif', true)['label'] ?? '';
@endphp
<div class="dgm-page">
    <header class="dgm-head">
        <div class="dgm-head__text">
            <p class="dgm-eyebrow">SMA Negeri 1 Kota Malang</p>
            <h1 class="dgm-title">{{ $sapaan }}, {{ $d['guru']['panggilan'] }}</h1>
            <p class="dgm-subtitle">Pantau progres pengisian nilai untuk kelas yang Anda ampu.</p>
        </div>
        <span class="dgm-today"><x-ui.icon name="calendar" :size="14" />Hari ini · <strong>{{ $sekarang->translatedFormat('l, j F Y') }}</strong></span>
    </header>

    <section class="dgm-banner" role="status">
        <span class="dgm-banner__icon"><x-ui.icon name="calendar" :size="14" /></span>
        <div class="dgm-banner__text">
            <p class="dgm-banner__title">{{ $d['periode']['judul'] }}</p>
            <p class="dgm-banner__desc">{{ $d['periode']['teks'] }}</p>
        </div>
        {{-- Guru belum punya halaman periode sendiri: periode dipilih di Input Nilai. --}}
        <a class="dgm-link" href="{{ url('/guru/input-nilai') }}">Lihat periode ›</a>
    </section>

    <div class="dgm-stats">
        <section class="dgm-card dgm-stat">
            <p class="dgm-stat__label">Rombel diampu</p>
            <p class="dgm-stat__value">{{ count($rombel) }}</p>
            <p class="dgm-stat__hint">{{ $rombel ? implode(', ', array_column($rombel, 'nama')) : 'belum ada pembagian mengajar' }}</p>
        </section>
        <section class="dgm-card dgm-stat">
            <p class="dgm-stat__label">TP dibuat</p>
            <p class="dgm-stat__value">{{ $stat['tp_dibuat'] }}@if ($rombel)<span class="dgm-stat__suffix">/ {{ $stat['slot_tp'] }}</span>@endif</p>
            <p class="dgm-stat__hint">{{ $rombel ? 'maks. 10 TP per rombel' : 'dari '.$stat['slot_tp'].' slot TP' }}</p>
        </section>
        <section class="dgm-card dgm-stat">
            <p class="dgm-stat__label">Nilai terisi</p>
            <p class="dgm-stat__value">{{ $stat['nilai_terisi'] }}%</p>
            <div class="dgm-bar dgm-bar--stat" role="progressbar" aria-label="Nilai terisi" aria-valuenow="{{ $stat['nilai_terisi'] }}" aria-valuemin="0" aria-valuemax="100">
                <span class="dgm-bar__fill dgm-tone-info" style="width: {{ $stat['nilai_terisi'] }}%"></span>
            </div>
        </section>
        <section class="dgm-card dgm-stat">
            <p class="dgm-stat__label">Dikembalikan untuk revisi</p>
            <p @class(['dgm-stat__value', 'dgm-stat__value--warning' => $revisi])>{{ count($revisi) }}</p>
            <p class="dgm-stat__hint">{{ $revisi ? implode(', ', array_column($revisi, 'nama')).' · dari wali kelas' : 'tidak ada' }}</p>
        </section>
    </div>

    <div class="dgm-section-head">
        <div>
            <h2 class="dgm-section-title">Kelas yang Anda ampu</h2>
            <p class="dgm-section-sub">{{ count($rombel) }} kelas · {{ $d['guru']['mapel'] }}</p>
        </div>
        {{-- TODO API: memilih semester arsip memuat data semester tersebut (hanya baca). --}}
        <div class="dgm-select" x-data="{ buka: false, pilih: @js($semesterAktif) }" x-on:click.outside="buka = false" x-on:keydown.escape="buka = false">
            <button type="button" class="dgm-select__btn" x-on:click="buka = !buka" :aria-expanded="buka" aria-haspopup="listbox">
                <span x-text="pilih">{{ $semesterAktif }}</span><x-ui.icon name="chevron-down" :size="12" />
            </button>
            <ul class="dgm-select__menu" role="listbox" aria-label="Semester" x-show="buka" x-cloak>
                @foreach ($d['semester'] as $s)
                    <li>
                        <button type="button" role="option" class="dgm-select__opt" :aria-selected="pilih === @js($s['label'])" x-on:click="pilih = @js($s['label']); buka = false">
                            <span>{{ $s['label'] }}</span>
                            <span @class(['dgm-badge', $s['aktif'] ? 'dgm-tone-success' : 'dgm-tone-neutral'])>{{ $s['aktif'] ? 'Aktif' : 'Arsip' }}</span>
                        </button>
                    </li>
                @endforeach
                <li class="dgm-select__note"><x-ui.icon name="info" :size="12" />Semester arsip hanya dapat dilihat.</li>
            </ul>
        </div>
    </div>

    @if ($rombel)
        <div class="dgm-body">
            <div class="dgm-grid">
                @foreach ($rombel as $r)
                    @php([$label, $tone] = $status[$r['status']] ?? ['—', 'neutral'])
                    <section class="dgm-card dgm-kelas">
                        <div class="dgm-kelas__top">
                            <span class="dgm-kelas__mapel" aria-hidden="true">{{ mb_substr($r['mapel'], 0, 1) }}</span>
                            <span class="dgm-badge dgm-tone-{{ $tone }}">@if ($r['status'] === 'terkunci')<x-ui.icon name="lock" :size="10" />@endif{{ $label }}</span>
                        </div>
                        <p class="dgm-kelas__meta">{{ $r['mapel'] }} · {{ $r['jumlah_tp'] }} TP</p>
                        <p class="dgm-kelas__nama">{{ $r['nama'] }}</p>
                        <p class="dgm-kelas__siswa">{{ $r['jumlah_siswa'] }} siswa</p>
                        <p class="dgm-kelas__progres"><span>Nilai TP terisi</span><strong>{{ $r['terisi'] }}%</strong></p>
                        <div class="dgm-bar" role="progressbar" aria-label="Nilai TP terisi {{ $r['nama'] }}" aria-valuenow="{{ $r['terisi'] }}" aria-valuemin="0" aria-valuemax="100">
                            <span class="dgm-bar__fill dgm-tone-{{ $tone }}" style="width: {{ $r['terisi'] }}%"></span>
                        </div>
                        <div class="dgm-kelas__aksi">
                            {{-- TODO API: tambahkan ?rombel={id} setelah data dummy diganti data asli. --}}
                            <a class="dgm-btn dgm-btn--outline" href="{{ url('/guru/tp') }}">Kelola TP</a>
                            @if ($r['jumlah_tp'] > 0)
                                <a class="dgm-btn dgm-btn--primary" href="{{ url('/guru/input-nilai') }}">Input nilai</a>
                            @else
                                <span class="dgm-btn dgm-btn--disabled" aria-disabled="true" title="Buat TP terlebih dahulu">Input nilai</span>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>

            <aside class="dgm-card dgm-aktivitas" aria-labelledby="dgm-aktivitas-judul">
                <h2 id="dgm-aktivitas-judul" class="dgm-aktivitas__title">Aktivitas terbaru</h2>
                <ul class="dgm-aktivitas__list">
                    @foreach ($d['aktivitas'] as $a)
                        @php([$ikon, $tone] = $ikonAktivitas[$a['jenis']] ?? ['info', 'info'])
                        <li class="dgm-aktivitas__item">
                            <span class="dgm-aktivitas__icon dgm-tone-{{ $tone }}"><x-ui.icon :name="$ikon" :size="13" /></span>
                            <span><strong>{{ $a['judul'] }}</strong><small>{{ $a['waktu'] }}</small></span>
                        </li>
                    @endforeach
                </ul>
                {{-- TODO: halaman daftar notifikasi belum ada. --}}
                <span class="dgm-link" aria-disabled="true" title="Halaman notifikasi belum tersedia">Lihat semua notifikasi ›</span>
            </aside>
        </div>
    @else
        <section class="dgm-card dgm-empty">
            <x-ui.empty-state icon="clipboard" title="Belum ada rombel yang Anda ampu"
                description="Hubungi Waka Kurikulum untuk pembagian mengajar semester ini." />
        </section>
    @endif
</div>
