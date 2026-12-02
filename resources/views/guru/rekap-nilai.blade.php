@extends('admin.layout')
@section('title', 'Rekap Nilai (DKN)')
@section('ad-attr') x-data="adRekapGuru(@js(['aktif' => $aktif ? ['id' => $aktif->rombel->id_rombel, 'nama' => $aktif->rombel->nama, 'siswa' => $aktif->baris->count()] : null, 'semua' => collect($items)->map(fn ($i) => ['id' => $i['id'], 'nama' => $i['kelas']])->values()]))" @endsection

{{-- Rekap Nilai (DKN) Guru Mapel — Figma guru mapel 4.1 kosong (2230:111076), 4.2 per siswa (2230:111220),
     4.3 ringkasan rombel (2230:111572), 4.4 dropdown Ekspor Excel (2230:111771).
     Nilai dihitung NilaiService::hitung; ekspor lewat GET /api/guru/rombel/{id}/rekap/ekspor. --}}
@php
    $A = \App\Http\Controllers\Web\Admin\AdminPageController::class;
    $fmt = fn ($v) => $v === null ? '—' : $A::angka($v, 1);
    $mapel = $aktif?->rombel->mapel->nama ?? '';
    $urlTab = fn ($t) => request()->fullUrlWithQuery(['tab' => $t === 'siswa' ? null : $t, 'page' => null]);
@endphp
@section('halaman')
    <x-admin.head peran="" title="Rekap Nilai (DKN)" subtitle="Pantau kelengkapan dan ringkasan nilai rombel yang Anda ampu.">
        <x-slot:actions>
            <div style="position:relative">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click.stop="ekspor = !ekspor" :aria-expanded="ekspor" @disabled(! $aktif)><x-ui.icon name="download" :size="14" />Ekspor Excel<x-ui.icon name="chevron-down" :size="12" /></button>
                <div class="ad-pop" style="top:calc(100% + 6px);width:260px" x-show="ekspor" x-cloak x-on:click.outside="ekspor = false">
                    <button type="button" class="ad-pop__item" :disabled="sibuk" x-on:click="unduhRombel([aktif])"><span class="ad-xls"><x-ui.icon name="sheet" :size="14" /></span>
                        <span><strong style="color:#157a46">DKN rombel ini ({{ $aktif?->rombel->nama }})</strong><small>Satu sheet · {{ $aktif?->baris->count() ?? 0 }} siswa</small></span></button>
                    {{-- TODO: data dari backend — belum ada endpoint satu berkas multi-sheet; diunduh satu berkas per rombel. --}}
                    <button type="button" class="ad-pop__item" :disabled="sibuk" x-on:click="unduhRombel(semua)"><span class="ad-xls"><x-ui.icon name="sheet" :size="14" /></span>
                        <span><strong style="color:#157a46">DKN semua rombel saya</strong><small>{{ count($items) }} berkas · {{ $totalSiswa }} siswa</small></span></button>
                    <p class="ad-pop__label" style="margin:8px 8px 2px;border-top:1px solid #eef1f5;padding-top:8px;text-transform:none;letter-spacing:0">Format .xlsx</p>
                </div>
            </div>
        </x-slot:actions>
    </x-admin.head>

    <nav class="ad-tabs">
        <a @class(['ad-tab', 'is-active' => $tab === 'ringkasan']) href="{{ $urlTab('ringkasan') }}">Ringkasan rombel</a>
        <a @class(['ad-tab', 'is-active' => $tab === 'siswa']) href="{{ $urlTab('siswa') }}">Per siswa</a>
    </nav>

    @if ($tab === 'ringkasan')
        {{-- 4.3 Ringkasan rombel --}}
        <section class="ad-card ad-mt">
            <header class="ad-card__head">
                <div><h2 class="ad-card__title">Ringkasan rombel yang Anda ampu</h2>
                    <p class="ad-card__sub">{{ count($items) }} rombel · {{ collect($items)->pluck('mapel')->unique()->implode(', ') }} · Semester {{ $semesterLabel }}</p></div>
                <span class="ad-actions"><span class="ad-note">Periode:</span>
                    <span class="ad-seg"><a @class(['is-active' => ! $semesterMode]) href="{{ request()->fullUrlWithQuery(['periode' => 'sts']) }}">STS</a><a @class(['is-active' => $semesterMode]) href="{{ request()->fullUrlWithQuery(['periode' => null]) }}">Semester</a></span></span>
            </header>
            <div class="ad-table-wrap"><table class="ad-table">
                <thead><tr><th>Rombel</th><th class="is-num">Siswa</th><th class="is-num">TP</th><th>Kelengkapan</th><th class="is-num">Rata-rata</th><th>Status</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($ringkasan as $r)
                        @php([$sl, $st, $lock] = $r->status)
                        <tr>
                            <td><strong>{{ $r->rombel->nama }}</strong> <span class="ad-note">· {{ $r->rombel->mapel->nama }}</span></td>
                            <td class="is-num">{{ $r->baris->count() }}</td>
                            <td class="is-num">{{ $r->tp->count() }} TP</td>
                            <td><span class="ad-progress"><span class="ad-bar is-mini" style="width:90px"><span @class(['is-green' => $r->lengkap >= 100]) style="width: {{ $r->lengkap }}%"></span></span>{{ $r->lengkap }}%</span></td>
                            <td class="is-num"><strong>{{ $fmt($r->rata) }}</strong></td>
                            <td><x-admin.badge :tone="$st" :lock="$lock">{{ $sl }}</x-admin.badge></td>
                            <td class="is-right">
                                @if ($r->adaNilai)<a class="ad-btn ad-btn--outline ad-btn--sm" href="{{ request()->fullUrlWithQuery(['tab' => null, 'rombel' => $r->rombel->id_rombel, 'page' => null]) }}">Lihat</a>
                                @else<button type="button" class="ad-btn ad-btn--sm" disabled title="Belum ada nilai">Lihat</button>@endif
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="7">Anda belum mengampu rombel pada semester ini.</td></tr>
                    @endforelse
                </tbody></table></div>
        </section>
    @else
        {{-- 4.2 Per siswa / 4.1 kosong --}}
        @php($ada = $aktif && $aktif->adaNilai)
        <div class="ad-stats">
            <x-admin.stat label="Jumlah siswa" :value="$aktif?->baris->count() ?? 0" :hint="$aktif ? $aktif->rombel->nama.' · '.$mapel : null" />
            <x-admin.stat label="Rata-rata rombel" :value="$ada ? $fmt($aktif->rata) : '—'"
                :hint="! $ada ? 'belum ada nilai' : ($selisih !== null ? ($selisih >= 0 ? '+' : '').$A::angka($selisih, 1).' dari semester lalu' : ($semesterMode ? 'Nilai Semester' : 'Nilai STS'))" />
            <x-admin.stat label="Kelengkapan nilai" :value="($aktif?->lengkap ?? 0).'%'" :bar="$aktif?->lengkap ?? 0" />
            <x-admin.stat label="Di bawah KKTP" :value="$ada ? $aktif->diBawah.' siswa' : '—'" :warn="$ada && $aktif->diBawah > 0" :hint="$ada ? 'KKTP '.$A::angka($aktif->kktp) : 'belum ada nilai'" />
        </div>

        <form class="ad-card ad-filter" method="GET">
            <x-admin.select name="rombel" label="Rombel" :value="$aktif?->rombel->id_rombel" :options="collect($items)->mapWithKeys(fn ($i) => [$i['id'] => $i['kelas'].' · '.$i['mapel']])->all()" />
            <span class="ad-note">Periode:</span>
            <span class="ad-seg"><a @class(['is-active' => ! $semesterMode]) href="{{ request()->fullUrlWithQuery(['periode' => 'sts', 'page' => null]) }}">STS</a><a @class(['is-active' => $semesterMode]) href="{{ request()->fullUrlWithQuery(['periode' => null, 'page' => null]) }}">Semester</a></span>
            @unless ($semesterMode)<input type="hidden" name="periode" value="sts">@endunless
            <x-admin.search placeholder="Cari nama atau NISN…" />
        </form>

        <section class="ad-card ad-mt">
            @if (! $ada)
                <div class="ad-kosong">
                    <span class="ad-kosong__ikon"><x-ui.icon name="table" :size="26" /></span>
                    <strong>Belum ada nilai untuk direkap</strong>
                    <p>Buat TP dan isi nilai terlebih dahulu.</p>
                    <a class="ad-btn ad-btn--primary" href="{{ url('/guru/tp'.($aktif ? '?rombel='.$aktif->rombel->id_rombel : '')) }}"><x-ui.icon name="target" :size="14" />Ke Kelola TP</a>
                </div>
            @else
                @php($jumlahTp = $aktif->tp->count())
                <div class="ad-table-wrap"><table class="ad-table ad-rekap">
                    <thead><tr><th>Nama siswa</th>
                        @foreach ($aktif->tpTampil as $t)
                            @php($sas = $semesterMode && $t->urutan === $aktif->tp->max('urutan') && $jumlahTp > 1)
                            <th @class(['is-num', 'is-sas' => $sas])>TP{{ $t->urutan }}{{ $sas ? ' · SAS' : '' }}</th>
                        @endforeach
                        <th class="is-num">Nilai STS</th>
                        @if ($semesterMode)<th class="is-num is-rapor">Nilai Semester</th>@endif
                        <th>Capaian</th></tr></thead>
                    <tbody>
                        @forelse ($siswa as $b)
                            <tr>
                                <td><strong>{{ $b->nama }}</strong><small class="ad-note" style="display:block">{{ $b->nisn }}</small></td>
                                @foreach ($b->sel as $i => $s)
                                    @php($sas = $semesterMode && $i === count($b->sel) - 1 && $jumlahTp > 1)
                                    <td @class(['is-num', 'is-sas' => $sas])>
                                        @if ($s['nilai'] === null)<span class="ad-note">—</span>
                                        @elseif ($s['nilai'] < $s['kktp'])<span class="ad-low">{{ $A::angka($s['nilai']) }}</span>
                                        @else{{ $A::angka($s['nilai']) }}@endif
                                    </td>
                                @endforeach
                                <td class="is-num">@if ($b->sts !== null && $b->sts < $aktif->kktp)<span class="ad-low">{{ $fmt($b->sts) }}</span>@else{{ $fmt($b->sts) }}@endif</td>
                                @if ($semesterMode)
                                    <td class="is-num is-rapor"><strong>@if ($b->semester !== null && $b->semester < $aktif->kktp)<span class="ad-low">{{ $fmt($b->semester) }}</span>@else{{ $fmt($b->semester) }}@endif</strong></td>
                                @endif
                                <td>@if ($b->capaian)<x-admin.badge :tone="$b->capaian === 'Tercapai' ? 'green' : 'orange'">{{ $b->capaian }}</x-admin.badge>@else<span class="ad-note">—</span>@endif</td>
                            </tr>
                        @empty
                            <tr class="ad-empty-row"><td colspan="{{ $aktif->tpTampil->count() + 4 }}">Tidak ada siswa yang cocok.</td></tr>
                        @endforelse
                    </tbody></table></div>
                @php($stsTp = $aktif->tp->where('hanya_sts', true)->pluck('urutan'))
                <footer class="ad-foot">
                    <span class="ad-foot__note"><span class="ad-low" style="width:12px;height:12px;padding:0"></span>Oranye = di bawah KKTP ({{ $A::angka($aktif->kktp) }}) · Nilai STS = rata-rata {{ $stsTp->isEmpty() ? 'TP STS' : 'TP'.$stsTp->min().($stsTp->count() > 1 ? '–TP'.$stsTp->max() : '') }}</span>
                    <x-admin.pager :paginator="$siswa" />
                </footer>
            @endif
        </section>
    @endif
@endsection
