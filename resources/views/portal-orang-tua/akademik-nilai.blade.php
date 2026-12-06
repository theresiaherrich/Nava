
{{--
    resources/views/portal-orang-tua/akademik-nilai.blade.php
    Variabel dari AkademikNilaiController@index:
    $siswa, $ortu, $nilai (koleksi: no, mapel, kelompok, kelompok_kelas, nilai, predikat, tp[label,kelas], capaian),
    $rataRata, $selisih, $semesterLabel, $periodeLabel, $diverifikasi, $disahkanPada, $catatan,
    $stabilitas, $tertinggi, $terendah, $portofolio, $target, $kktp, $q
--}}

@extends('layouts.app')

@section('title', 'Akademik & Nilai - Portal Orang Tua')

@section('content')

@php
    $ring = max(0, min(100, $stabilitas->persen));

    $perlu = $nilai->filter(
        fn ($n) => data_get($n, 'tp.kelas') === 'perlu'
    );

    $nilaiTersedia = $nilai->filter(
        fn ($n) => is_numeric($n->nilai ?? null)
    );
@endphp

<div class="space-y-5 p-7">

    {{-- Header --}}
    <x-ui.page-header
        title="Akademik & Nilai Siswa"
        :subtitle="'Rekapitulasi pencapaian kurikulum, nilai mata pelajaran, dan laporan perkembangan belajar '.$siswa->nama.' (Kelas '.str_replace(' - ', ' ', $siswa->kelas).').'"
    />

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                {{ $siswa->fase }} · Kurikulum Merdeka
            </span>
            <span class="text-xs text-muted">NISN: {{ $siswa->nisn }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-lg border border-gray-100 bg-white px-3 py-2 text-xs font-medium text-muted">
                <x-portal.icon name="calendar" :size="13" />
                {{ $semesterLabel }}
            </span>

            <span class="inline-flex items-center gap-2 rounded-lg border border-gray-100 bg-white px-3 py-2 text-xs font-medium text-muted">
                <x-portal.icon name="file" :size="13" />
                {{ $periodeLabel }}
            </span>

            <a href="{{ route('portal.akademik.unduh') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
               style="background-color: #0EA5E9;"
               onmouseover="this.style.backgroundColor='#0284C7'"
               onmouseout="this.style.backgroundColor='#0EA5E9'">
                <x-portal.icon name="download" :size="14" />
                Unduh Rapor PDF
            </a>
        </div>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <section class="grid gap-4 lg:grid-cols-3">

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Rata-rata Nilai Rapor</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <x-portal.icon name="chart" :size="18" />
                </span>
            </div>

            <p class="mt-3 text-3xl font-bold text-main">
                {{ number_format($rataRata, 2) }}
                <span class="text-sm font-medium text-muted">/ 100</span>
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
                <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                    <x-portal.icon name="trending" :size="11" />
                    @if ($selisih !== null)
                        {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 1) }} poin
                    @else
                        Belum ada perbandingan
                    @endif
                </span>
                <small class="text-xs text-muted">vs Semester Genap X</small>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Beban & Struktur Mapel</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <x-portal.icon name="book" :size="18" />
                </span>
            </div>

            <p class="mt-3 text-3xl font-bold text-main">
                {{ $nilai->count() }}
                <span class="text-sm font-medium text-muted">Mata Pelajaran</span>
            </p>

            <div class="mt-4 flex flex-wrap gap-2 border-t border-gray-100 pt-3">
                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-muted">
                    Kurikulum Merdeka
                </span>
                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-muted">
                    {{ $siswa->fase }} - MIPA
                </span>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Status Publikasi Rapor</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <x-portal.icon name="shield" :size="18" />
                </span>
            </div>

            <p class="mt-3 flex items-center gap-2 text-base font-semibold text-main">
                <span class="h-2 w-2 rounded-full {{ $diverifikasi ? 'bg-green-500' : 'bg-amber-500' }}"></span>
                {{ $diverifikasi ? 'Telah Diverifikasi' : 'Menunggu Verifikasi' }}
            </p>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3">
                <small class="text-xs text-muted">
                    STS {{ $semesterLabel ? str_replace('Semester ', '', $semesterLabel) : '' }}
                </small>
                <a href="{{ route('portal.akademik.unduh') }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-link hover:underline">
                    Arsip Resmi
                    <x-portal.icon name="arrow" :size="12" />
                </a>
            </div>
        </x-ui.card>

    </section>

    {{-- Catatan Sekolah --}}
    <section class="space-y-4">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Umpan balik resmi</p>
                <h2 class="mt-1 text-lg font-bold text-main">Catatan Sekolah untuk Orang Tua</h2>
            </div>

            <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                {{ count($catatan) }} Catatan Masuk
            </span>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            @foreach ($catatan as $c)
                <x-ui.card>
                    <div class="flex items-start gap-3">
                        <x-portal.avatar :initials="$c->inisial" class="pt-avatar--md pt-avatar--blue" />

                        <div class="min-w-0 flex-1">
                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-600">
                                {{ $c->peran }}
                            </span>

                            <strong class="mt-1 block text-sm font-semibold text-main">
                                {{ $c->nama }}
                            </strong>

                            <small class="mt-1 block text-xs text-muted">
                                NIP. {{ $c->nip }} · Tanggal:
                                {{ $c->tanggal->locale('id')->translatedFormat('d F Y') }}
                            </small>
                        </div>
                    </div>

                    <blockquote class="mt-4 rounded-xl bg-gray-50 p-4 text-sm leading-relaxed text-main">
                        “{{ $c->isi }}”
                    </blockquote>

                    <div class="mt-4 flex flex-col gap-3 border-t border-gray-100 pt-3 sm:flex-row sm:items-center sm:justify-between">
                        <span class="flex items-center gap-2 text-xs text-muted">
                            <x-portal.icon name="check" :size="13" />
                            Terbaca oleh Wali Siswa
                        </span>

                        <a href="#"
                           class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-main transition hover:bg-gray-50"
                           data-pt-soon>
                            <x-portal.icon :name="$c->aksi_ikon" :size="13" />
                            {{ $c->aksi }}
                        </a>
                    </div>
                </x-ui.card>
            @endforeach
        </div>
    </section>

    {{-- Analisis dan Portofolio --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Analisis Capaian Akademik --}}
        <x-ui.card>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Analisis rentang</p>
                    <h2 class="mt-1 text-lg font-bold text-main">Capaian Akademik Ekstrem</h2>
                </div>

                <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                    Top 5% Kelas
                </span>
            </div>

            <div class="mt-4 flex flex-col gap-4 rounded-xl bg-gray-50 p-4 sm:flex-row sm:items-center">
                <div class="relative flex h-28 w-28 shrink-0 items-center justify-center self-center rounded-full"
                     style="background: conic-gradient(#0EA5E9 {{ $ring }}%, #E5E7EB {{ $ring }}% 100%);">
                    <div class="flex h-20 w-20 flex-col items-center justify-center rounded-full bg-white">
                        <b class="text-xl font-bold text-main">{{ $stabilitas->persen }}%</b>
                        <small class="text-[10px] text-muted">Predikat {{ $stabilitas->predikat }}</small>
                    </div>
                </div>

                <div>
                    <strong class="text-sm font-semibold text-main">
                        Stabilitas Belajar {{ $stabilitas->persen >= 85 ? 'Sangat Tinggi' : 'Cukup Baik' }}
                    </strong>

                    <p class="mt-2 text-xs leading-relaxed text-muted">
                        Dari {{ $stabilitas->total }} mata pelajaran,
                        {{ $stabilitas->optimal }} di antaranya tuntas di atas kriteria optimal
                        (≥ {{ $stabilitas->ambang }}) dan ketercapaian tujuan pembelajaran prima.
                    </p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                {{-- Nilai Tertinggi --}}
                <div class="rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                            <x-portal.icon name="star" :size="10" />
                            Nilai Tertinggi
                        </span>

                        <b class="rounded-full bg-gray-100 px-2 py-1 text-[10px] text-muted">
                            {{ $tertinggi->predikat ?? '—' }}
                        </b>
                    </div>

                    <strong class="mt-3 block text-sm text-main">
                        {{ $tertinggi->mapel ?? 'Belum tersedia' }}
                    </strong>

                    <p class="mt-2 text-2xl font-bold text-main">
                        {{ $tertinggi->nilai ?? '—' }}
                        <small class="text-xs font-medium text-muted">Skor STS</small>
                    </p>
                </div>

                {{-- Nilai Terendah --}}
                <div class="rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-1 rounded-full bg-orange-50 px-2.5 py-1 text-[10px] font-semibold text-orange-700">
                            <x-portal.icon name="target" :size="10" />
                            Titik Evaluasi
                        </span>

                        <b class="rounded-full bg-gray-100 px-2 py-1 text-[10px] text-muted">
                            {{ $terendah->predikat ?? '—' }}
                        </b>
                    </div>

                    <strong class="mt-3 block text-sm text-main">
                        {{ $terendah->mapel ?? 'Belum tersedia' }}
                    </strong>

                    <p class="mt-2 text-2xl font-bold text-main">
                        {{ $terendah->nilai ?? '—' }}
                        <small class="text-xs font-medium text-muted">Skor STS</small>
                    </p>
                </div>

            </div>
        </x-ui.card>

        {{-- Portofolio Pembelajaran --}}
        <x-ui.card>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Refleksi belajar siswa</p>
                    <h2 class="mt-1 text-lg font-bold text-main">Aktivitas & Portofolio Pembelajaran</h2>
                </div>

                <small class="text-xs text-muted">
                    Tahun Ajaran {{ $siswa->tahun_ajaran }}
                </small>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($portofolio as $p)
                    @php $ada = file_exists(public_path($p->foto)); @endphp

                    <figure class="min-w-0">
                        <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-xl bg-gray-100"
                             @if ($ada) style="background-image:url('{{ asset($p->foto) }}'); background-size:cover; background-position:center;" @endif>

                            @unless ($ada)
                                <x-portal.icon name="flask" :size="28" />
                            @endunless

                            <figcaption class="absolute inset-x-0 bottom-0 bg-black/60 px-3 py-2 text-sm font-semibold text-white">
                                {{ $p->judul }}
                            </figcaption>
                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-muted">
                            {{ $p->teks }}
                        </p>
                    </figure>
                @endforeach
            </div>

            <div class="mt-4 flex items-center gap-3 rounded-xl bg-blue-50 p-4 text-sm text-blue-700">
                <x-portal.icon name="trophy" :size="16" />
                <span>
                    Target Akademik Semester:
                    <b>Belum tersedia</b>
                </span>
            </div>
        </x-ui.card>

    </section>

    {{-- Rekap Nilai --}}
    <section class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm" data-pt-tabs>

        <div class="flex flex-col gap-4 border-b border-gray-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Buku rapor digital</p>
                <h2 class="mt-1 text-lg font-bold text-main">Rekap Nilai Mata Pelajaran</h2>
            </div>

            <div class="flex flex-wrap gap-2" role="tablist">
                <button type="button"
                        class="is-active rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-600"
                        role="tab"
                        data-tab="sts">
                    Rekap Nilai STS
                </button>

                <button type="button"
                        class="rounded-lg px-4 py-2 text-xs font-semibold text-muted transition hover:bg-gray-50"
                        role="tab"
                        data-tab="catatan">
                    Catatan Capaian Belajar
                </button>
            </div>
        </div>

        {{-- Panel Rekap STS --}}
        <div data-panel="sts">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3">Mata Pelajaran</th>
                            <th class="px-4 py-3">Kelompok</th>
                            <th class="px-4 py-3 text-center">Nilai Akhir</th>
                            <th class="px-4 py-3 text-center">Predikat</th>
                            <th class="px-4 py-3 text-center">Ketercapaian TP</th>
                            <th class="px-4 py-3">Capaian Kompetensi Singkat</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($nilai as $n)
                            <tr data-pt-searchable
                                class="{{ $tertinggi && $n->mapel === $tertinggi->mapel ? 'bg-blue-50/50' : 'hover:bg-gray-50' }}">

                                <td class="px-4 py-3 text-center text-xs text-muted">
                                    {{ $n->no }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-main">
                                    {{ $n->mapel }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold
                                        {{ $n->kelompok_kelas === 'mipa' ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-muted' }}">
                                        {{ $n->kelompok }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center font-bold
                                    {{ $n->nilai < $kktp ? 'text-red-500' : 'text-main' }}">
                                    {{ $n->nilai }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <b class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-main">
                                        {{ $n->predikat }}
                                    </b>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'sangat-baik' ? 'bg-green-50 text-green-600' : '' }}
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'baik' ? 'bg-blue-50 text-blue-600' : '' }}
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'perlu' ? 'bg-amber-50 text-amber-700' : '' }}">
                                        {{ data_get($n, 'tp.label', 'Belum tersedia') }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-xs leading-relaxed text-muted">
                                    {{ $n->capaian ?? 'Belum ada catatan capaian.' }}
                                </td>
                            </tr>
                        @endforeach

                        <tr class="pt-empty" hidden>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-muted">
                                Tidak ada mata pelajaran yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Panel Catatan Capaian --}}
        <div class="p-5" data-panel="catatan" hidden>
            <div class="grid gap-4 lg:grid-cols-2">

                <div class="rounded-xl border border-gray-100 p-4">
                    <span class="text-sm font-semibold text-green-600">Sangat Baik</span>

                    <ul class="mt-3 space-y-3">
                        @foreach ($nilai->filter(fn ($n) => data_get($n, 'tp.kelas') === 'sangat-baik') as $n)
                            <li class="border-b border-gray-100 pb-3 text-sm text-muted last:border-0">
                                <b class="text-main">{{ $n->mapel }}</b>
                                — {{ $n->capaian }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl border border-gray-100 p-4">
                    <span class="text-sm font-semibold text-blue-600">Baik</span>

                    <ul class="mt-3 space-y-3">
                        @foreach ($nilai->filter(fn ($n) => data_get($n, 'tp.kelas') === 'baik') as $n)
                            <li class="border-b border-gray-100 pb-3 text-sm text-muted last:border-0">
                                <b class="text-main">{{ $n->mapel }}</b>
                                — {{ $n->capaian }}
                            </li>
                        @endforeach
                    </ul>

                    @if ($perlu->isNotEmpty())
                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <span class="text-sm font-semibold text-amber-600">Perlu Penguatan</span>

                            <ul class="mt-3 space-y-3">
                                @foreach ($perlu as $n)
                                    <li class="border-b border-gray-100 pb-3 text-sm text-muted last:border-0">
                                        <b class="text-main">{{ $n->mapel }}</b>
                                        — {{ $n->capaian }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Footer Rekap --}}
        <footer class="flex flex-col gap-4 border-t border-gray-100 p-5">
            <p class="flex items-start gap-2 text-xs text-muted">
                <x-portal.icon name="info" :size="14" />

                @if ($disahkanPada)
                    Nilai telah disahkan pada
                    {{ $disahkanPada->locale('id')->translatedFormat('d F Y') }}.
                @else
                    Tanggal pengesahan nilai belum tersedia.
                @endif
            </p>

            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
                <a href="{{ route('portal.akademik.unduh') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50">
                    <x-portal.icon name="file" :size="14" />
                    Unduh Transkrip Nilai Sementara
                </a>

                <a href="{{ route('portal.akademik.unduh') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
                   style="background-color: #0EA5E9;"
                   onmouseover="this.style.backgroundColor='#0284C7'"
                   onmouseout="this.style.backgroundColor='#0EA5E9'">
                    <x-portal.icon name="download" :size="14" />
                    Unduh Lembar Hasil Belajar STS (PDF)
                </a>
            </div>
        </footer>

    </section>

</div>

@endsection
