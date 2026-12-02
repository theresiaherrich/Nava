@extends('admin.layout')
@section('title', 'Cetak & Ekspor Rapor')
@section('ad-attr') x-data="adCetak(@js([
    'idPeriode' => $p->id_periode, 'jenis' => $jenis, 'data' => $data, 'template' => $template,
    'kop' => ['kop1' => $f['kop_1'] ?? '', 'kop2' => $f['kop_2'] ?? '', 'sekolah' => $sekolah?->nama ?? '', 'alamat' => $sekolah?->alamat ?? '',
        'kontak' => trim(($sekolah?->telepon ?? '').' · '.($f['situs'] ?? ''), ' ·'),
        'tanggal' => $jenis === 'STS' ? ($f['tanggal_sts'] ?? null) : ($f['tanggal_semester'] ?? null), 'komp' => ['capaian' => (bool) $template['tampilkan_deskripsi']] + ($f['komponen'] ?? [])],
    'kelas' => $kelas ? ['id' => $kelas['id_kelas'], 'nama' => $kelas['kelas']] : null,
    'terkunci' => $kelasList->where('status', 'dikunci')->map(fn ($k) => ['id' => $k['id_kelas'], 'nama' => $k['kelas']])->values(),
    'pilih' => $pilih ? ['id' => $pilih->id_riwayat_kelas, 'nama' => $pilih->nama] : null, 'idRapor' => $raporPilih?->id_rapor,
]))" @endsection

{{-- Cetak & Ekspor Rapor — Figma 7.02 (2222:73237). Pratinjau = data_final versi terakhir (atau snapshot langsung bila belum dicetak). --}}
@php
    $A = \App\Http\Controllers\Web\Admin\AdminPageController::class;
    $dikunci = ($kelas['status'] ?? null) === 'dikunci';
    $badgeKelas = fn ($k) => match ($k['status']) { 'dikunci' => ['Terkunci', 'green', true], 'dibuka_koreksi' => ['Koreksi', 'violet', true], default => ['Terbuka', 'gray', false] };
    $tgl = fn ($c) => $c?->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y');
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Cetak & Ekspor Rapor" subtitle="Pratinjau, cetak, dan unduh rapor siswa tanpa mengolah ulang dokumen.">
        <x-slot:actions><a class="ad-link" href="{{ url('/kurikulum/terbitkan-rapor?jenis='.$jenis.'&tingkat='.$tingkat) }}">Lanjut ke Terbitkan Rapor →</a></x-slot:actions>
    </x-admin.head>

    <div class="ad-card ad-strip">
        <strong>Kelas {{ $tingkat }}:</strong>
        <x-admin.badge tone="green" lock>{{ $kelasList->where('status', 'dikunci')->count() }}</x-admin.badge><span>terkunci</span>
        <x-admin.badge tone="blue">{{ $kelasList->where('pdf', '>', 0)->count() }}</x-admin.badge><span>PDF dibuat</span>
        <x-admin.badge tone="gray">{{ $kelasList->where('terbit', '>', 0)->count() }}</x-admin.badge><span>terbit</span>
        <span class="ad-note" style="margin-left:auto">Kunci → Buat PDF → Terbitkan adalah 3 langkah terpisah</span>
    </div>

    <form class="ad-card ad-filter" method="GET">
        <input type="hidden" name="jenis" value="{{ $jenis }}"><input type="hidden" name="tingkat" value="{{ $tingkat }}"><input type="hidden" name="kelas" value="{{ $kelas['id_kelas'] ?? '' }}">
        <div style="position:relative">
            <button type="button" class="ad-select" style="cursor:pointer" x-on:click.stop="pilihKelas = !pilihKelas" :aria-expanded="pilihKelas"><span>Kelas:</span><strong>{{ $kelas['kelas'] ?? '—' }}</strong><x-ui.icon name="chevron-down" :size="12" /></button>
            <div class="ad-pop" style="left:0;right:auto;top:calc(100% + 6px);width:240px" x-show="pilihKelas" x-cloak x-on:click.outside="pilihKelas = false">
                <p class="ad-pop__label" style="margin-top:2px">Kelas {{ $tingkat }}</p>
                <div class="ad-pop__list">
                    @foreach ($kelasList as $k)
                        @php([$bl, $bt, $lk] = $badgeKelas($k))
                        <a class="ad-pop__item" href="{{ request()->fullUrlWithQuery(['kelas' => $k['id_kelas'], 'siswa' => null, 'page' => null, 'q' => null]) }}" @if (($kelas['id_kelas'] ?? 0) === $k['id_kelas']) style="background:#eaf5fd" @endif>
                            <span style="width:14px;color:#0b6aa8">@if (($kelas['id_kelas'] ?? 0) === $k['id_kelas'])<x-ui.icon name="check" :size="12" />@endif</span>
                            <strong style="flex:1;{{ $k['status'] === 'dikunci' ? '' : 'color:#6b7789' }}">Kelas {{ $k['kelas'] }}</strong><x-admin.badge :tone="$bt" :lock="$lk">{{ $bl }}</x-admin.badge></a>
                    @endforeach
                </div>
                <p class="ad-note" style="padding:8px 8px 2px">Hanya kelas terkunci yang dapat dicetak final.</p>
            </div>
        </div>
        <x-admin.search placeholder="Cari nama atau NISN…" />
        @if ($dikunci)<x-admin.badge tone="green" lock>Nilai dikunci{{ $kelas['waktu_kunci'] ? ' '.$tgl($kelas['waktu_kunci']) : '' }}</x-admin.badge>
        @else<x-admin.badge tone="orange">Nilai belum dikunci · pratinjau draf</x-admin.badge>@endif
        <span class="ad-actions" style="margin-left:auto">
            <button type="button" class="ad-btn ad-btn--outline" :disabled="sibuk || {{ $dikunci ? 'false' : 'true' }}" x-on:click="pdfKelas([kelas])"><x-ui.icon name="download" :size="14" />PDF satu kelas</button>
            <button type="button" class="ad-btn ad-btn--outline" :disabled="sibuk || !terkunci.length" x-on:click="pdfKelas(terkunci)"><x-ui.icon name="download" :size="14" />PDF semua kelas terkunci</button>
        </span>
    </form>

    <div class="ad-cols ad-cols--30" style="align-items:start">
        <section class="ad-card">
            <div class="ad-list" style="padding:8px">
                @forelse ($anggota as $a)
                    @php($v = $versi[$a->id_riwayat_kelas] ?? null)
                    <a href="{{ request()->fullUrlWithQuery(['siswa' => $a->id_riwayat_kelas]) }}" @class(['ad-list__item ad-pick', 'is-active' => $pilih?->id_riwayat_kelas === $a->id_riwayat_kelas])>
                        <span class="ad-avatar is-sm" style="background:#e6f2fc;color:#0b6aa8">{{ collect(explode(' ', $a->nama))->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('') }}</span>
                        <span class="ad-list__text"><strong>{{ $a->nama }}</strong><small>{{ $a->nisn ?? $a->nis }} · {{ $kelas['kelas'] }}</small></span>
                        @if ($v)<x-admin.badge :tone="$v->status === 'terbit' ? 'green' : 'blue'">PDF v{{ $v->versi }} · {{ $v->created_at->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M') }}</x-admin.badge>
                        @else<x-admin.badge tone="gray">Belum PDF</x-admin.badge>@endif
                    </a>
                @empty
                    <p class="ad-note" style="padding:16px">Tidak ada siswa yang cocok.</p>
                @endforelse
            </div>
            <footer class="ad-foot"><x-admin.pager :paginator="$anggota" /></footer>
        </section>

        <section class="ad-card">
            <header class="ad-card__head">
                <div><p style="font-size:12px;color:#5d687a">Pratinjau rapor · <strong style="color:#141c2b">Halaman 1 dari {{ $jenis === 'STS' ? 1 : 2 }}</strong> · {{ $pilih?->nama ?? '—' }} · {{ $kelas['kelas'] ?? '' }}
                    @if ($raporPilih)<x-admin.badge tone="blue">v{{ $raporPilih->versi }}</x-admin.badge>@elseif ($pilih)<x-admin.badge tone="orange">Belum dicetak</x-admin.badge>@endif</p>
                    <span class="ad-seg" style="margin-top:6px">
                        <a @class(['is-active' => $jenis === 'STS']) href="{{ request()->fullUrlWithQuery(['jenis' => 'STS']) }}">Rapor STS</a>
                        <a @class(['is-active' => $jenis === 'SAS']) href="{{ request()->fullUrlWithQuery(['jenis' => 'SAS']) }}">Rapor Semester</a></span></div>
                <span class="ad-actions">
                    <button type="button" class="ad-btn ad-btn--outline" :disabled="sibuk || !idRapor" x-on:click="cetakPdf()" title="Buka PDF untuk dicetak"><x-ui.icon name="printer" :size="14" />Cetak</button>
                    <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || (!idRapor && {{ $dikunci ? 'false' : 'true' }})" x-on:click="unduhPdf()"><x-ui.icon name="download" :size="14" /><span x-text="idRapor ? 'Unduh PDF' : 'Buat & Unduh PDF'"></span></button>
                </span>
            </header>
            <div @class(['ad-watermark' => ! $raporPilih])>@include('admin.kurikulum._kertas-rapor')</div>
        </section>
    </div>
@endsection
