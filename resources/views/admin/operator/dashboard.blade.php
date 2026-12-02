@extends('admin.layout')
@section('title', 'Dashboard Operator')

{{-- Dashboard Operator — Figma 2.01 (node 2222:62359). --}}
@section('halaman')
    <x-admin.head peran="Operator" :title="$sapaan" subtitle="Kelola data induk yang dipakai seluruh modul SIAKAD.">
        <x-slot:actions>
            <span class="ad-today"><x-ui.icon name="calendar" :size="14" />Hari ini · <strong>{{ $hariIni }}</strong></span>
        </x-slot:actions>
    </x-admin.head>

    @php($persen = $stat['siswa'] ? $stat['terhubung'] / $stat['siswa'] * 100 : 0)
    <div class="ad-stats">
        <x-admin.stat label="Akun aktif" :value="\App\Http\Controllers\Web\Admin\AdminPageController::angka($stat['akun'])" hint="guru, siswa, orang tua, staf" />
        <x-admin.stat label="Siswa" :value="\App\Http\Controllers\Web\Admin\AdminPageController::angka($stat['siswa'])" :hint="$stat['kelas'].' kelas · '.$stat['tahun']" />
        <x-admin.stat label="Guru" :value="$stat['guru']" :hint="$stat['asn'].' ASN · '.$stat['gtt'].' GTT'" />
        <x-admin.stat label="Orang tua terhubung" :value="\App\Http\Controllers\Web\Admin\AdminPageController::angka($stat['terhubung'])"
            :suffix="'/ '.\App\Http\Controllers\Web\Admin\AdminPageController::angka($stat['siswa'])" :bar="$persen" bar-tone="orange"
            :hint="'<strong>'.($stat['siswa'] - $stat['terhubung']).' belum</strong> terhubung'" />
    </div>

    <div class="ad-cols ad-cols--60">
        <div class="ad-stack">
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Perlu ditindaklanjuti<span class="ad-count">{{ count($tindakan) }}</span></h2></header>
                <div class="ad-list">
                    @forelse ($tindakan as [$ikon, $tone, $teks, $aksi, $url])
                        <div class="ad-list__item">
                            <span class="ad-list__icon is-{{ $tone }}"><x-ui.icon :name="$ikon" :size="14" /></span>
                            <span class="ad-list__text"><strong>{{ $teks }}</strong></span>
                            <a class="ad-link" href="{{ $url }}">{{ $aksi }} →</a>
                        </div>
                    @empty
                        <p class="ad-note" style="padding:8px 0">Tidak ada yang perlu ditindaklanjuti.</p>
                    @endforelse
                </div>
            </section>
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Aksi cepat</h2></header>
                <div class="ad-quick">
                    <a href="{{ url('/operator/data-siswa?modal=impor') }}"><span class="ad-list__icon"><x-ui.icon name="upload" :size="14" /></span><span><strong>Impor siswa</strong><small>Dari berkas Excel</small></span></a>
                    <a href="{{ url('/operator/data-guru') }}"><span class="ad-list__icon"><x-ui.icon name="upload" :size="14" /></span><span><strong>Impor guru</strong><small>ASN &amp; GTT</small></span></a>
                    <a href="{{ url('/operator/akun-peran?modal=akun') }}"><span class="ad-list__icon"><x-ui.icon name="plus" :size="14" /></span><span><strong>Tambah akun</strong><small>Satu per satu</small></span></a>
                    <a href="{{ url('/operator/relasi-orang-tua?modal=hubungkan') }}"><span class="ad-list__icon"><x-ui.icon name="link" :size="14" /></span><span><strong>Hubungkan orang tua</strong><small>Relasi orang tua–anak</small></span></a>
                </div>
            </section>
        </div>
        <section class="ad-card">
            <header class="ad-card__head">
                <h2 class="ad-card__title">Aktivitas terbaru</h2>
                {{-- TODO: data dari backend — halaman log aktivitas belum ada. --}}
                <span class="ad-link" aria-disabled="true" title="Halaman log aktivitas belum tersedia" style="cursor:default">Lihat semua</span>
            </header>
            <div class="ad-list">
                @foreach ($aktivitas as $a)
                    <div class="ad-list__item">
                        <span class="ad-list__icon is-round"><x-ui.icon :name="$a['ikon']" :size="13" /></span>
                        <span class="ad-list__text"><strong>{{ $a['judul'] }}</strong><small>{{ $a['keterangan'] }}</small></span>
                        <span class="ad-list__time">{{ $a['waktu'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
