@extends('admin.layout')
@section('title', 'Dashboard Kurikulum')

{{-- Dashboard Admin Kurikulum — Figma 3.01 (2222:65807). Data dari database (status per kelas = PeriodeService::ringkasan). --}}
@php($A = \App\Http\Controllers\Web\Admin\AdminPageController::class)
@section('halaman')
    <x-admin.head peran="Kurikulum" :title="$sapaan" subtitle="Pantau progres penilaian dan rapor seluruh kelas.">
        <x-slot:actions><span class="ad-today"><x-ui.icon name="calendar" :size="14" />Hari ini · <strong>{{ $hariIni }}</strong></span></x-slot:actions>
    </x-admin.head>

    @if ($periodeAktif)
        @php($tutup = $periodeAktif->tgl_tutup?->copy()->setTimezone('Asia/Jakarta')->locale('id'))
        <div class="ad-banner">
            <span class="ad-banner__icon"><x-ui.icon name="calendar" :size="14" /></span>
            <p class="ad-banner__text"><strong>Periode {{ $periodeAktif->jenis }} {{ ucfirst(strtolower($sts->semester->nama)) }} dibuka</strong>Ditutup {{ $tutup?->translatedFormat('l, j F Y') }}.</p>
            <a class="ad-link" href="{{ url('/kurikulum/periode-penguncian') }}">Atur periode ›</a>
        </div>
    @endif

    <div class="ad-stats">
        <x-admin.stat label="Siswa aktif" :value="$A::angka($stat['siswa'])" :hint="$stat['kelas'].' kelas'" />
        <x-admin.stat label="Guru" :value="$stat['guru']" :hint="$stat['asn'].' ASN · '.$stat['gtt'].' GTT'" />
        <x-admin.stat label="Rombel tanpa pengampu" :value="$stat['tanpaPengampu']" :warn="$stat['tanpaPengampu'] > 0" hint="perlu pengampu" />
        <x-admin.stat label="Kelas tanpa wali" :value="$stat['tanpaWali']->count()" :warn="$stat['tanpaWali']->isNotEmpty()" :hint="$stat['tanpaWali']->isNotEmpty() ? 'Kelas '.$stat['tanpaWali']->implode(', ') : 'semua kelas punya wali'" />
    </div>

    <section class="ad-card ad-mt">
        <header class="ad-card__head"><h2 class="ad-card__title">Progres Penilaian STS</h2>
            <span class="ad-note">STS {{ ucfirst(strtolower($sts->semester->nama)) }} {{ $sts->semester->tahunAjaran->nama }} · {{ $A::waktu($sts->tgl_buka, false) }} – {{ $A::waktu($sts->tgl_tutup, false) }}</span></header>
        <div class="ad-card__body" style="display:grid;gap:12px">
            @foreach ($progres as $t => $p)
                <div style="display:grid;grid-template-columns:70px repeat(3,1fr);gap:16px;align-items:center;font-size:11px">
                    <strong style="font-size:12px">Kelas {{ $t }}</strong>
                    @foreach (['terisi' => ['Terisi', ''], 'verifikasi' => ['Terverifikasi', 'is-violet'], 'kunci' => ['Terkunci', 'is-teal']] as $k => [$label, $tone])
                        <div><div style="display:flex;justify-content:space-between;margin-bottom:4px;color:#5d687a"><span>{{ $label }}</span><strong style="color:#141c2b">{{ $p[$k] }}%</strong></div>
                            <span class="ad-bar"><span class="{{ $tone }}" style="width: {{ $p[$k] }}%"></span></span></div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <div class="ad-cols ad-cols--68">
        <section class="ad-card">
            <form class="ad-card__head" method="GET">
                <div><h2 class="ad-card__title">Status per Kelas</h2><p class="ad-card__sub">STS {{ ucfirst(strtolower($sts->semester->nama)) }} {{ $sts->semester->tahunAjaran->nama }}</p></div>
                <div class="ad-actions"><x-admin.select name="tingkat" label="Tingkat" :value="$tingkat" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" /><x-admin.search placeholder="Cari kelas…" /></div>
            </form>
            <div class="ad-table-wrap"><table class="ad-table">
                <thead><tr><th>Kelas</th><th>Wali Kelas</th><th>Mapel disetujui</th><th>Verifikasi</th><th>Kunci</th><th>Rapor</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($kelas as $k)
                        @php($persen = $k['mapel_total'] ? $k['mapel_siap'] / $k['mapel_total'] * 100 : 0)
                        <tr>
                            <td><strong>{{ $k['kelas'] }}</strong></td>
                            <td>{{ $k['wali_kelas'] ?? '—' }}</td>
                            <td><span class="ad-progress"><span class="ad-bar is-mini"><span @class(['is-green' => $persen >= 100, 'is-orange' => $persen < 70]) style="width: {{ $persen }}%"></span></span>{{ $k['mapel_siap'] }}/{{ $k['mapel_total'] }}</span></td>
                            <td><x-admin.badge :tone="['Selesai' => 'green', 'Berjalan' => 'blue', 'Belum' => 'orange'][$k['verifikasi']]">{{ $k['verifikasi'] }}</x-admin.badge></td>
                            <td><x-admin.badge :tone="['Terkunci' => 'green', 'Koreksi' => 'violet', 'Terbuka' => 'gray'][$k['kunci']]" :lock="$k['kunci'] !== 'Terbuka'">{{ $k['kunci'] }}</x-admin.badge></td>
                            <td>@if ($k['terbit'])<x-admin.badge tone="green">Terbit</x-admin.badge>@elseif ($k['pdf'])<x-admin.badge tone="blue">PDF dibuat</x-admin.badge>@else<x-admin.badge tone="gray">Belum dibuat</x-admin.badge>@endif</td>
                            <td class="is-right"><a class="ad-btn ad-btn--outline ad-btn--sm" href="{{ url('/kurikulum/periode-penguncian?tingkat='.$k['tingkat']) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="7">Tidak ada kelas yang cocok.</td></tr>
                    @endforelse
                </tbody></table></div>
            <footer class="ad-foot"><span class="ad-foot__note">{{ $kelas->count() ? '1–'.$kelas->count() : 0 }} dari {{ $totalKelas }} kelas</span></footer>
        </section>

        <div class="ad-stack">
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Perlu ditindaklanjuti<span class="ad-count">{{ count($tindakan) }}</span></h2></header>
                <div class="ad-list">
                    @forelse ($tindakan as [$ikon, $tone, $teks, $aksi, $url])
                        <div class="ad-list__item">
                            <span class="ad-list__icon is-{{ $tone }}"><x-ui.icon :name="$ikon" :size="14" /></span>
                            <span class="ad-list__text"><strong>{{ $teks }}</strong></span>
                            @if ($url)<a class="ad-btn ad-btn--outline ad-btn--sm" href="{{ $url }}">{{ $aksi }}</a>@else<span class="ad-note">menunggu guru</span>@endif
                        </div>
                    @empty
                        <p class="ad-note" style="padding:8px 0">Tidak ada yang perlu ditindaklanjuti.</p>
                    @endforelse
                </div>
            </section>
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Aksi cepat</h2></header>
                <div class="ad-quick">
                    <a href="{{ url('/kurikulum/periode-penguncian') }}"><span class="ad-list__icon"><x-ui.icon name="calendar" :size="14" /></span><span><strong>Atur periode</strong></span></a>
                    <a href="{{ url('/kurikulum/rombel') }}"><span class="ad-list__icon"><x-ui.icon name="layers" :size="14" /></span><span><strong>Rombel &amp; pengampu</strong></span></a>
                    <a href="{{ url('/kurikulum/cetak-rapor') }}"><span class="ad-list__icon"><x-ui.icon name="printer" :size="14" /></span><span><strong>Cetak rapor</strong></span></a>
                    <a href="{{ url('/kurikulum/terbitkan-rapor') }}"><span class="ad-list__icon"><x-ui.icon name="megaphone" :size="14" /></span><span><strong>Terbitkan rapor</strong></span></a>
                </div>
            </section>
            @php($r = $rapor)
            @php($belum = max(0, $r['total'] - $r['siap'] - $r['kunci'] - $r['terbit']))
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Status Rapor STS</h2></header>
                <div class="ad-card__body" style="font-size:12px">
                    <p><strong>{{ $r['siap'] }}</strong> kelas siap dikunci · <strong>{{ $r['kunci'] }}</strong> terkunci · <strong>{{ $r['terbit'] }}</strong> terbit</p>
                    <div style="display:flex;height:8px;margin:10px 0;overflow:hidden;border-radius:999px;background:#e8edf3">
                        @foreach ([['siap', '#089bd5'], ['kunci', '#1f9d55'], ['terbit', '#0e7a4a']] as [$k, $warna])<span style="width: {{ $r['total'] ? $r[$k] / $r['total'] * 100 : 0 }}%;background:{{ $warna }}"></span>@endforeach
                    </div>
                    <p class="ad-note">Siap dikunci {{ $r['siap'] }} · Terkunci {{ $r['kunci'] }} · Terbit {{ $r['terbit'] }} · Belum siap {{ $belum }}</p>
                    <p class="ad-note" style="margin-top:6px">Dari {{ $r['total'] }} kelas seluruh tingkat</p>
                </div>
            </section>
        </div>
    </div>
@endsection
