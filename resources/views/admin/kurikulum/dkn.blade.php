@extends('admin.layout')
@section('title', 'Rekap Nilai (DKN)')
@section('ad-attr') x-data="adDkn(@js(['idPeriode' => $p->id_periode, 'kelas' => $idKelas ? [['id' => $idKelas, 'nama' => $daftarKelas[$idKelas] ?? '']] : $daftarKelas->map(fn ($n, $id) => ['id' => $id, 'nama' => $n])->values()]))" @endsection

{{-- Rekap Nilai (DKN) — Figma 3.17 (2222:71109), dropdown Ekspor (2222:71674). Status sel dari paket_nilai; nilai per siswa dari DknService. --}}
@php
    $A = \App\Http\Controllers\Web\Admin\AdminPageController::class;
    $semLabel = ucfirst(strtolower($sem->nama)).' '.$sem->tahunAjaran->nama;
    $ikon = [
        'disetujui' => ['check-circle', 'is-ok', 'Disetujui'], 'dikunci' => ['check-circle', 'is-ok', 'Dikunci'], 'terkirim' => [null, 'is-sent', 'Dikirim'],
        'draf' => [null, 'is-draft', 'Sedang diisi'], 'perlu_revisi' => [null, 'is-rev', 'Perlu revisi'], 'tanpa_tp' => [null, 'is-none', 'Belum ada TP'],
    ];
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Rekap Nilai (DKN)" subtitle="Pantau kelengkapan dan ringkasan nilai seluruh kelas.">
        <x-slot:actions>
            <div style="position:relative">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click.stop="ekspor = !ekspor" :aria-expanded="ekspor"><x-ui.icon name="download" :size="14" />Ekspor Excel<x-ui.icon name="chevron-down" :size="12" /></button>
                <div class="ad-pop" style="top:calc(100% + 6px);width:270px" x-show="ekspor" x-cloak x-on:click.outside="ekspor = false">
                    <button type="button" class="ad-pop__item" :disabled="sibuk" x-on:click="unduhKelas()"><span class="ad-xls"><x-ui.icon name="sheet" :size="14" /></span>
                        <span><strong style="color:#157a46">DKN kelas terpilih</strong><small>{{ $idKelas ? 'Kelas '.($daftarKelas[$idKelas] ?? '') : 'Semua kelas '.$tingkat }} · 1 berkas per kelas</small></span></button>
                    {{-- TODO: data dari backend — ekspor DKN gabungan (satu berkas per tingkat / per sekolah) belum punya endpoint. --}}
                    <button type="button" class="ad-pop__item" disabled title="Belum tersedia di backend"><span class="ad-xls"><x-ui.icon name="sheet" :size="14" /></span>
                        <span><strong>DKN seluruh Kelas {{ $tingkat }}</strong><small>{{ $A::angka($stat['siswa']) }} siswa · 1 berkas · belum tersedia</small></span></button>
                    <button type="button" class="ad-pop__item" disabled title="Belum tersedia di backend"><span class="ad-xls"><x-ui.icon name="sheet" :size="14" /></span>
                        <span><strong>DKN seluruh sekolah</strong><small>{{ $A::angka($stat['sekolah']) }} siswa · {{ $stat['jumlahKelasSekolah'] }} sheet · belum tersedia</small></span></button>
                    <p class="ad-pop__label" style="margin:8px 8px 2px;border-top:1px solid #eef1f5;padding-top:8px;text-transform:none;letter-spacing:0">Format .xlsx</p>
                </div>
            </div>
        </x-slot:actions>
    </x-admin.head>

    <div class="ad-stats">
        <x-admin.stat label="Jumlah siswa" :value="$A::angka($stat['siswa'])" :hint="'Kelas '.$tingkat.' · '.$stat['kelas'].' kelas'" />
        <x-admin.stat label="Rata-rata angkatan" :value="$stat['rata'] === null ? '—' : $A::angka($stat['rata'], 1)" :hint="strtoupper($p->jenis === 'STS' ? 'STS' : 'Semester').' '.$semLabel" />
        <x-admin.stat label="Kelengkapan nilai" :value="$stat['lengkap'].'%'" :bar="$stat['lengkap']" />
        <x-admin.stat label="Kelas terkunci" :value="$stat['kunci']->count()" :suffix="'/ '.$stat['kelas']" :hint="$stat['kunci']->implode(', ') ?: 'belum ada'" />
    </div>

    <form class="ad-card ad-filter" method="GET">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <x-admin.select name="tingkat" label="Tingkat" :value="$tingkat" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <x-admin.select name="kelas" label="Kelas" :value="$idKelas ?: ''" :options="['' => 'Semua kelas'] + $daftarKelas->all()" />
        <x-admin.select name="mapel" label="Mapel" :value="$idMapel ?: ''" :options="['' => 'Semua'] + $mapel->mapWithKeys(fn ($m) => [$m->id => $m->singkat])->all()" />
        <span class="ad-note">Periode</span>
        <div class="ad-seg">
            <a @class(['is-active' => $jenis === 'sts']) href="{{ request()->fullUrlWithQuery(['periode' => null]) }}">STS</a>
            <a @class(['is-active' => $jenis === 'semester']) href="{{ request()->fullUrlWithQuery(['periode' => 'semester']) }}">Semester</a>
        </div>
        @if ($jenis === 'semester')<input type="hidden" name="periode" value="semester">@endif
        <x-admin.search placeholder="Cari kelas atau wali…" />
    </form>

    <nav class="ad-tabs">
        <a @class(['ad-tab', 'is-active' => $tab === 'siswa']) href="{{ request()->fullUrlWithQuery(['tab' => 'siswa']) }}">Per siswa</a>
        <a @class(['ad-tab', 'is-active' => $tab === 'kelas']) href="{{ request()->fullUrlWithQuery(['tab' => null]) }}">Kelengkapan per kelas</a>
    </nav>

    @if ($tab === 'kelas')
        <section class="ad-card ad-mt">
            <div class="ad-table-wrap"><table class="ad-table ad-matrix">
                <thead><tr><th>Kelas</th><th>Wali Kelas</th>
                    @foreach ($tampil as $m)<th class="is-num" title="{{ $m->nama }}">{{ $m->singkat }}</th>@endforeach
                    @if ($mapel->count() > $tampil->count())<th class="is-num">…</th>@endif
                    <th>Kelengkapan</th><th class="is-right">Status kunci</th></tr></thead>
                <tbody>
                    @forelse ($kelas as $k)
                        @php($persen = $k['mapel_total'] ? round($k['mapel_siap'] / $k['mapel_total'] * 100) : 0)
                        <tr>
                            <td><strong>{{ $k['kelas'] }}</strong></td>
                            <td>{{ $k['wali_kelas'] ?? '—' }}</td>
                            @foreach ($tampil as $m)
                                @php($s = $sel[$k['id_kelas'].':'.$m->id] ?? null)
                                <td class="is-num">
                                    @if ($s === null)<span class="ad-cell is-empty" title="Tidak ada rombel">·</span>
                                    @else
                                        @php([$ic, $cls, $judul] = $ikon[$s] ?? [null, 'is-draft', $s])
                                        <span class="ad-cell {{ $cls }}" title="{{ $m->nama }}: {{ $judul }}">@if ($ic)<x-ui.icon :name="$ic" :size="14" />@endif</span>
                                    @endif
                                </td>
                            @endforeach
                            @if ($mapel->count() > $tampil->count())<td class="is-num is-muted">+{{ $mapel->count() - $tampil->count() }}</td>@endif
                            <td><span class="ad-progress"><span class="ad-bar is-mini" style="width:60px"><span @class(['is-green' => $persen >= 100, 'is-orange' => $persen < 80]) style="width: {{ $persen }}%"></span></span><strong>{{ $persen }}%</strong></span></td>
                            <td class="is-right">
                                @if ($k['status'] === 'dikunci')<x-admin.badge tone="green" lock>Terkunci</x-admin.badge>
                                @elseif ($k['status'] === 'dibuka_koreksi')<x-admin.badge tone="violet" lock>Koreksi</x-admin.badge>
                                @else<x-admin.badge tone="gray">Terbuka</x-admin.badge>@endif
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="{{ $tampil->count() + 5 }}">Tidak ada kelas yang cocok.</td></tr>
                    @endforelse
                </tbody></table></div>
            <footer class="ad-foot">
                <span class="ad-legend">
                    <span><span class="ad-cell is-ok"><x-ui.icon name="check-circle" :size="13" /></span>Disetujui</span>
                    <span><span class="ad-cell is-sent"></span>Dikirim</span><span><span class="ad-cell is-draft"></span>Sedang diisi</span>
                    <span><span class="ad-cell is-rev"></span>Perlu revisi</span><span><span class="ad-cell is-none"></span>Belum ada TP</span>
                </span>
                <span class="ad-foot__note">{{ $tampil->count() }} dari {{ $mapel->count() }} mapel ditampilkan @if ($mapel->count() > $tampil->count())· +{{ $mapel->count() - $tampil->count() }} mapel lain @endif</span>
            </footer>
        </section>
    @else
        @php($d = $siswa)
        <section class="ad-card ad-mt">
            <header class="ad-card__head"><div><h2 class="ad-card__title">DKN Kelas {{ $d['kelas']['nama'] ?? '—' }}</h2>
                <p class="ad-card__sub">{{ $p->jenis === 'STS' ? 'Nilai STS' : 'Nilai akhir semester' }} · {{ $semLabel }} · {{ count($d['siswa'] ?? []) }} siswa</p></div>
                @unless ($idKelas)<span class="ad-note">Pilih kelas pada filter untuk melihat kelas lain</span>@endunless</header>
            <div class="ad-table-wrap"><table class="ad-table ad-matrix">
                <thead><tr><th>No</th><th>Nama</th>
                    @foreach ($d['mapel'] ?? [] as $m)<th class="is-num" title="{{ $m['mapel'] }}">{{ $singkat[$m['kode']] ?? \Illuminate\Support\Str::limit($m['mapel'], 8, '') }}</th>@endforeach
                    <th class="is-num ad-avg">Rata-rata</th></tr></thead>
                <tbody>
                    @forelse ($d['siswa'] ?? [] as $i => $s)
                        <tr>
                            <td class="is-muted">{{ $i + 1 }}</td>
                            <td style="white-space:nowrap"><strong>{{ $s['siswa']['nama'] }}</strong><small class="ad-note" style="display:block">NISN {{ $s['siswa']['nisn'] ?? '—' }}</small></td>
                            @foreach ($d['mapel'] as $m)
                                @php($v = $s['nilai'][$m['id_rombel']] ?? null)
                                <td class="is-num">{{ $v === null ? '—' : $A::angka($v, 0) }}</td>
                            @endforeach
                            <td class="is-num ad-avg"><strong>{{ $s['rata_rata'] === null ? '—' : $A::angka($s['rata_rata'], 1) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="3">Belum ada siswa.</td></tr>
                    @endforelse
                </tbody></table></div>
            <footer class="ad-foot"><span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Kolom kosong (—) berarti siswa bukan peserta rombel tersebut atau nilainya belum lengkap.</span></footer>
        </section>
    @endif
@endsection
