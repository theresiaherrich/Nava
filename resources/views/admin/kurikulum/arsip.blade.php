@extends('admin.layout')
@section('title', 'Arsip & Versi Rapor')
@section('ad-attr') x-data="adArsip(@js($buka ?: ($data->first(fn ($b) => $b->versi->count() > 1)?->terbaru->id_rapor ?? null)))" @endsection

{{-- Arsip & Versi Rapor — Figma 7.05 (2222:74498). Setiap versi = baris tabel rapor; unduh lewat /api/kurikulum/rapor/{id}/unduh. --}}
@php
    $A = \App\Http\Controllers\Web\Admin\AdminPageController::class;
    $tgl = fn ($c) => $c?->copy()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y');
    $status = fn ($r, $terbaru) => match (true) {
        $r->status === 'dicabut' => ['Dicabut', 'red'], ! $terbaru => ['Arsip', 'gray'], $r->status === 'terbit' => ['Terbit', 'green'], default => ['Belum terbit', 'blue'],
    };
    $oleh = fn ($r) => $r->oleh ?? 'Sistem (kunci nilai)';
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Arsip & Versi Rapor" subtitle="Setiap versi rapor menyimpan data final saat dibuat. Cetak ulang versi lama memakai data lama." />

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="ta" label="Tahun ajaran" :value="$idTa" :options="$daftarTa->all()" />
        <x-admin.select name="semester" label="Semester" :value="$namaSem" :options="['GANJIL' => 'Ganjil', 'GENAP' => 'Genap']" />
        <x-admin.select name="jenis" label="Jenis rapor" :value="$jenis" :options="['' => 'Semua', 'STS' => 'Rapor STS', 'SAS' => 'Rapor Semester']" />
        <x-admin.select name="kelas" label="Kelas" :value="$idKelas" :options="$daftarKelas->all()" />
        <x-admin.search placeholder="Cari nama siswa…" />
    </form>

    <section class="ad-card ad-mt">
        <div class="ad-table-wrap"><table class="ad-table">
            <thead><tr><th>Nama Siswa</th><th>Kelas</th><th>Jenis Rapor</th><th>Versi</th><th>Dibuat</th><th>Oleh</th><th>Alasan</th><th>Status</th><th class="is-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($data as $b)
                    @php($r = $b->terbaru)
                    @php([$sl, $st] = $status($r, true))
                    <tr :class="buka === {{ $r->id_rapor }} && 'is-open'">
                        <td style="white-space:nowrap"><button type="button" class="ad-expand" :aria-expanded="buka === {{ $r->id_rapor }}" x-on:click="buka = buka === {{ $r->id_rapor }} ? null : {{ $r->id_rapor }}">
                            <x-ui.icon name="chevron-right" :size="13" /></button><strong>{{ $r->nama }}</strong></td>
                        <td>{{ $kelasNama }}</td>
                        <td>{{ $r->jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester' }}</td>
                        <td>@if ($r->versi > 1)<span class="ad-chip is-violet">v{{ $r->versi }} · Koreksi</span>@else<span class="ad-chip">v{{ $r->versi }}</span>@endif</td>
                        <td>{{ $tgl($r->created_at) }}</td>
                        <td>{{ $oleh($r) }}</td>
                        <td class="is-muted" style="max-width:220px">{{ $r->alasan ? \Illuminate\Support\Str::limit($r->alasan, 48) : '—' }}</td>
                        <td><x-admin.badge :tone="$st">{{ $sl }}</x-admin.badge></td>
                        <td class="is-right" style="white-space:nowrap">
                            <a class="ad-btn ad-btn--outline ad-btn--sm" href="{{ url('/kurikulum/cetak-rapor?jenis='.$r->jenis.'&kelas='.$idKelas.'&siswa='.$r->id_riwayat_kelas) }}">Pratinjau</a>
                            <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" :disabled="sibuk" x-on:click="unduhVersi({{ $r->id_rapor }})"><x-ui.icon name="download" :size="12" />Unduh</button>
                        </td>
                    </tr>
                    <tr class="ad-history" x-show="buka === {{ $r->id_rapor }}" x-cloak>
                        <td colspan="9">
                            <p class="ad-pop__label" style="margin:0 0 8px;color:#6b3fc4">Riwayat versi · {{ $r->nama }}</p>
                            <div style="display:grid;gap:8px">
                                @foreach ($b->versi as $i => $v)
                                    @php([$vl, $vt] = $status($v, $i === 0))
                                    <div class="ad-timeline">
                                        <span class="ad-timeline__dot {{ $i === 0 ? 'is-on' : '' }}"></span>
                                        <span class="ad-chip {{ $v->versi > 1 ? 'is-violet' : '' }}">v{{ $v->versi }}{{ $v->versi > 1 ? ' · Koreksi' : '' }}</span>
                                        <span style="flex:1;min-width:0"><strong>{{ $v->status === 'terbit' ? 'Terbit '.$A::waktu($v->waktu_terbit) : 'Dibuat '.$A::waktu($v->created_at) }}</strong>
                                            <small>{{ $v->versi > 1 ? ($v->alasan ?? 'Versi koreksi') : 'Versi awal setelah nilai dikunci' }} · {{ $v->oleh ?? 'Sistem' }}</small></span>
                                        <x-admin.badge :tone="$vt">{{ $vl }}</x-admin.badge>
                                        <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" :disabled="sibuk" x-on:click="unduhVersi({{ $v->id_rapor }})"><x-ui.icon name="download" :size="12" />Unduh ulang</button>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="ad-empty-row"><td colspan="9">Belum ada rapor yang dibuat untuk pilihan ini. Rapor dibuat di menu Cetak Rapor setelah nilai dikunci.</td></tr>
                @endforelse
            </tbody></table></div>
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="lock" :size="12" />Versi lama tidak dapat diubah.</span>
            <x-admin.pager :paginator="$data" />
        </footer>
    </section>
@endsection
