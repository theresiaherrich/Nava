{{--
    resources/views/portal-orang-tua/akademik-nilai.blade.php
    Variabel dari AkademikNilaiController@index:
    $siswa, $ortu, $nilai (koleksi: no, mapel, kelompok, kelompok_kelas, nilai, predikat, tp[label,kelas], capaian),
    $rataRata, $selisih, $semesterLabel, $periodeLabel, $diverifikasi, $disahkanPada, $catatan,
    $stabilitas, $tertinggi, $terendah, $portofolio, $target, $kktp, $q
--}}

<x-layouts.admin title="Akademik & Nilai - Portal Orang Tua">

@php
    $ring = max(0, min(100, $stabilitas->persen));

    $perlu = $nilai->filter(
        fn ($n) => data_get($n, 'tp.kelas') === 'perlu'
    );

    $nilaiTersedia = $nilai->filter(
        fn ($n) => is_numeric($n->nilai ?? null)
    );

    // Token gaya (samakan dengan dashboard admin; ubah di sini bila perlu)
    $card       = 'bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200';
    $eyebrow    = 'text-[11px] font-semibold uppercase tracking-wider text-slate-500';
    $label      = 'text-sm font-medium text-slate-500';
    $box        = 'rounded-xl bg-slate-50 p-4 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200';
    $iconBox    = 'flex h-10 w-10 items-center justify-center rounded-lg';
    $btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-lg bg-[#089BD5] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#0b78bd]';
    $btnOutline = 'inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50';
    $pill       = 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold';
@endphp

<style>
    /* Tab Rekap Nilai: gaya aktif/non-aktif mengikuti class is-active dari JS portal */
    [data-pt-tabs] [data-tab] { background: transparent; color: #6b7280; }
    [data-pt-tabs] [data-tab]:hover { background: #f9fafb; }
    [data-pt-tabs] [data-tab].is-active { background: #eef2ff; color: #0b78bd; }
</style>

<div class="max-w-6xl mx-auto py-3 space-y-5 font-['Plus_Jakarta_Sans']">

    {{-- Header --}}
    <div>
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · PORTAL ORANG TUA
        </div>
        <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">
            Akademik &amp; Nilai Siswa
        </h1>
        <p class="text-slate-500 text-xs mt-1.5">
            {{ 'Rekapitulasi pencapaian kurikulum, nilai mata pelajaran, dan laporan perkembangan belajar '.$siswa->nama.' (Kelas '.str_replace(' - ', ' ', $siswa->kelas).').' }}
        </p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="{{ $pill }} bg-indigo-50 text-[#0b78bd]">
                {{ $siswa->fase }} · Kurikulum Merdeka
            </span>
            <span class="text-xs text-slate-500">NISN: {{ $siswa->nisn }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs font-medium text-slate-500 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                <x-portal.icon name="calendar" :size="13" />
                {{ $semesterLabel }}
            </span>

            <span class="inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs font-medium text-slate-500 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                <x-portal.icon name="file" :size="13" />
                {{ $periodeLabel }}
            </span>

            <a href="{{ route('portal.akademik.unduh') }}" class="{{ $btnPrimary }}">
                <x-portal.icon name="download" :size="14" />
                Unduh Rapor PDF
            </a>
        </div>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <section class="grid gap-4 lg:grid-cols-3">

        <div class="{{ $card }}">
            <div class="flex items-center justify-between">
                <p class="{{ $label }}">Rata-rata Nilai Rapor</p>
                <span class="{{ $iconBox }} bg-indigo-50 text-[#0b78bd]">
                    <x-portal.icon name="chart" :size="18" />
                </span>
            </div>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ number_format($rataRata, 2) }}
                <span class="text-sm font-medium text-slate-500">/ 100</span>
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                <span class="{{ $pill }} gap-1 bg-indigo-50 text-[#0b78bd]">
                    <x-portal.icon name="trending" :size="11" />
                    @if ($selisih !== null)
                        {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 1) }} poin
                    @else
                        Belum ada perbandingan
                    @endif
                </span>
                <small class="text-xs text-slate-500">vs Semester Genap X</small>
            </div>
        </div>

        <div class="{{ $card }}">
            <div class="flex items-center justify-between">
                <p class="{{ $label }}">Beban &amp; Struktur Mapel</p>
                <span class="{{ $iconBox }} bg-indigo-50 text-[#0b78bd]">
                    <x-portal.icon name="book" :size="18" />
                </span>
            </div>

            <p class="mt-3 text-3xl font-bold text-slate-900">
                {{ $nilai->count() }}
                <span class="text-sm font-medium text-slate-500">Mata Pelajaran</span>
            </p>

            <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                <span class="{{ $pill }} bg-slate-100 text-slate-600">
                    Kurikulum Merdeka
                </span>
                <span class="{{ $pill }} bg-slate-100 text-slate-600">
                    {{ $siswa->fase }} - MIPA
                </span>
            </div>
        </div>

        <div class="{{ $card }}">
            <div class="flex items-center justify-between">
                <p class="{{ $label }}">Status Publikasi Rapor</p>
                <span class="{{ $iconBox }} bg-green-50 text-green-600">
                    <x-portal.icon name="shield" :size="18" />
                </span>
            </div>

            <p class="mt-3 flex items-center gap-2 text-sm font-semibold text-slate-800">
                <span class="h-2 w-2 rounded-full {{ $diverifikasi ? 'bg-green-500' : 'bg-amber-500' }}"></span>
                {{ $diverifikasi ? 'Telah Diverifikasi' : 'Menunggu Verifikasi' }}
            </p>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                <small class="text-xs text-slate-500">
                    STS {{ $semesterLabel ? str_replace('Semester ', '', $semesterLabel) : '' }}
                </small>
                <a href="{{ route('portal.akademik.unduh') }}"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-[#0b78bd] hover:underline">
                    Arsip Resmi
                    <x-portal.icon name="arrow" :size="12" />
                </a>
            </div>
        </div>

    </section>

    {{-- Catatan Sekolah --}}
    <section class="space-y-4">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="{{ $eyebrow }}">Umpan balik resmi</p>
                <h2 class="mt-1 text-lg font-bold text-slate-900">Catatan Sekolah untuk Orang Tua</h2>
            </div>

            <span class="{{ $pill }} w-fit bg-indigo-50 text-[#0b78bd]">
                {{ count($catatan) }} Catatan Masuk
            </span>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            @foreach ($catatan as $c)
                <div class="{{ $card }}">
                    <div class="flex items-start gap-3">
                        <x-portal.avatar :initials="$c->inisial" class="pt-avatar--md pt-avatar--blue" />

                        <div class="min-w-0 flex-1">
                            <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-semibold text-[#0b78bd]">
                                {{ $c->peran }}
                            </span>

                            <strong class="mt-1 block text-sm font-semibold text-slate-900">
                                {{ $c->nama }}
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                NIP. {{ $c->nip }} · Tanggal:
                                {{ $c->tanggal->locale('id')->translatedFormat('d F Y') }}
                            </small>
                        </div>
                    </div>

                    <blockquote class="{{ $box }} mt-4 text-sm leading-relaxed text-slate-700">
                        “{{ $c->isi }}”
                    </blockquote>

                    <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-3 sm:flex-row sm:items-center sm:justify-between">
                        <span class="flex items-center gap-2 text-xs text-slate-500">
                            <x-portal.icon name="check" :size="13" />
                            Terbaca oleh Wali Siswa
                        </span>

                        <a href="#"
                           class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-900 transition hover:bg-slate-50"
                           data-pt-soon>
                            <x-portal.icon :name="$c->aksi_ikon" :size="13" />
                            {{ $c->aksi }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Analisis dan Portofolio --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Analisis Capaian Akademik --}}
        <div class="{{ $card }}">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="{{ $eyebrow }}">Analisis rentang</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Capaian Akademik Ekstrem</h2>
                </div>

                <span class="{{ $pill }} w-fit bg-indigo-50 text-[#0b78bd]">
                    Top 5% Kelas
                </span>
            </div>

            <div class="{{ $box }} mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="relative flex h-28 w-28 shrink-0 items-center justify-center self-center rounded-full"
                     style="background: conic-gradient(#089BD5 {{ $ring }}%, #E5E7EB {{ $ring }}% 100%);">
                    <div class="flex h-20 w-20 flex-col items-center justify-center rounded-full bg-white">
                        <b class="text-xl font-bold text-slate-900">{{ $stabilitas->persen }}%</b>
                        <small class="text-[10px] text-slate-500">Predikat {{ $stabilitas->predikat }}</small>
                    </div>
                </div>

                <div>
                    <strong class="text-sm font-semibold text-slate-900">
                        Stabilitas Belajar {{ $stabilitas->persen >= 85 ? 'Sangat Tinggi' : 'Cukup Baik' }}
                    </strong>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Dari {{ $stabilitas->total }} mata pelajaran,
                        {{ $stabilitas->optimal }} di antaranya tuntas di atas kriteria optimal
                        (≥ {{ $stabilitas->ambang }}) dan ketercapaian tujuan pembelajaran prima.
                    </p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                {{-- Nilai Tertinggi --}}
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                            <x-portal.icon name="star" :size="10" />
                            Nilai Tertinggi
                        </span>

                        <b class="rounded-full bg-slate-100 px-2 py-1 text-[10px] text-slate-600">
                            {{ $tertinggi->predikat ?? '—' }}
                        </b>
                    </div>

                    <strong class="mt-3 block text-sm text-slate-900">
                        {{ $tertinggi->mapel ?? 'Belum tersedia' }}
                    </strong>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $tertinggi->nilai ?? '—' }}
                        <small class="text-xs font-medium text-slate-500">Skor STS</small>
                    </p>
                </div>

                {{-- Nilai Terendah --}}
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-1 rounded-full bg-orange-50 px-2.5 py-1 text-[10px] font-semibold text-orange-700">
                            <x-portal.icon name="target" :size="10" />
                            Titik Evaluasi
                        </span>

                        <b class="rounded-full bg-slate-100 px-2 py-1 text-[10px] text-slate-600">
                            {{ $terendah->predikat ?? '—' }}
                        </b>
                    </div>

                    <strong class="mt-3 block text-sm text-slate-900">
                        {{ $terendah->mapel ?? 'Belum tersedia' }}
                    </strong>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $terendah->nilai ?? '—' }}
                        <small class="text-xs font-medium text-slate-500">Skor STS</small>
                    </p>
                </div>

            </div>
        </div>

        {{-- Portofolio Pembelajaran --}}
        <div class="{{ $card }}">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="{{ $eyebrow }}">Refleksi belajar siswa</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Aktivitas &amp; Portofolio Pembelajaran</h2>
                </div>

                <small class="text-xs text-slate-500">
                    Tahun Ajaran {{ $siswa->tahun_ajaran }}
                </small>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($portofolio as $p)
                    @php $ada = file_exists(public_path($p->foto)); @endphp

                    <figure class="min-w-0">
                        <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-100 text-slate-400"
                             @if ($ada) style="background-image:url('{{ asset($p->foto) }}'); background-size:cover; background-position:center;" @endif>

                            @unless ($ada)
                                <x-portal.icon name="flask" :size="28" />
                            @endunless

                            <figcaption class="absolute inset-x-0 bottom-0 bg-black/60 px-3 py-2 text-sm font-semibold text-white">
                                {{ $p->judul }}
                            </figcaption>
                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            {{ $p->teks }}
                        </p>
                    </figure>
                @endforeach
            </div>

            <div class="mt-4 flex items-center gap-3 rounded-lg border border-indigo-100 bg-indigo-50 p-4 text-sm text-[#0b78bd]">
                <x-portal.icon name="trophy" :size="16" />
                <span>
                    Target Akademik Semester:
                    <b>Belum tersedia</b>
                </span>
            </div>
        </div>

    </section>

    {{-- Rekap Nilai --}}
    <section class="overflow-hidden bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200" data-pt-tabs>

        <div class="flex flex-col gap-4 border-b border-slate-200 p-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="{{ $eyebrow }}">Buku rapor digital</p>
                <h2 class="mt-1 text-lg font-bold text-slate-900">Rekap Nilai Mata Pelajaran</h2>
            </div>

            <div class="flex flex-wrap gap-2" role="tablist">
                <button type="button"
                        class="is-active rounded-lg px-4 py-2 text-xs font-semibold transition"
                        role="tab"
                        data-tab="sts">
                    Rekap Nilai STS
                </button>

                <button type="button"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition"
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
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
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

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($nilai as $n)
                            <tr data-pt-searchable
                                class="{{ $tertinggi && $n->mapel === $tertinggi->mapel ? 'bg-indigo-50/50' : 'hover:bg-slate-50' }}">

                                <td class="px-4 py-3 text-center text-xs text-slate-500">
                                    {{ $n->no }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $n->mapel }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold
                                        {{ $n->kelompok_kelas === 'mipa' ? 'bg-indigo-50 text-[#0b78bd]' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $n->kelompok }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center font-bold
                                    {{ $n->nilai < $kktp ? 'text-red-500' : 'text-slate-900' }}">
                                    {{ $n->nilai }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <b class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                        {{ $n->predikat }}
                                    </b>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'sangat-baik' ? 'bg-green-50 text-green-600' : '' }}
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'baik' ? 'bg-indigo-50 text-[#0b78bd]' : '' }}
                                        {{ data_get($n, 'tp.kelas', 'perlu') === 'perlu' ? 'bg-amber-50 text-amber-700' : '' }}">
                                        {{ data_get($n, 'tp.label', 'Belum tersedia') }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-xs leading-relaxed text-slate-500">
                                    {{ $n->capaian ?? 'Belum ada catatan capaian.' }}
                                </td>
                            </tr>
                        @endforeach

                        <tr class="pt-empty" hidden>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">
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

                <div class="rounded-xl border border-slate-200 p-4">
                    <span class="text-sm font-semibold text-green-600">Sangat Baik</span>

                    <ul class="mt-3 space-y-3">
                        @foreach ($nilai->filter(fn ($n) => data_get($n, 'tp.kelas') === 'sangat-baik') as $n)
                            <li class="border-b border-slate-100 pb-3 text-sm text-slate-500 last:border-0">
                                <b class="text-slate-900">{{ $n->mapel }}</b>
                                — {{ $n->capaian }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <span class="text-sm font-semibold text-[#0b78bd]">Baik</span>

                    <ul class="mt-3 space-y-3">
                        @foreach ($nilai->filter(fn ($n) => data_get($n, 'tp.kelas') === 'baik') as $n)
                            <li class="border-b border-slate-100 pb-3 text-sm text-slate-500 last:border-0">
                                <b class="text-slate-900">{{ $n->mapel }}</b>
                                — {{ $n->capaian }}
                            </li>
                        @endforeach
                    </ul>

                    @if ($perlu->isNotEmpty())
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <span class="text-sm font-semibold text-amber-600">Perlu Penguatan</span>

                            <ul class="mt-3 space-y-3">
                                @foreach ($perlu as $n)
                                    <li class="border-b border-slate-100 pb-3 text-sm text-slate-500 last:border-0">
                                        <b class="text-slate-900">{{ $n->mapel }}</b>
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
        <footer class="flex flex-col gap-4 border-t border-slate-200 bg-slate-50/50 p-5">
            <p class="flex items-start gap-2 text-xs text-slate-500">
                <x-portal.icon name="info" :size="14" />

                @if ($disahkanPada)
                    Nilai telah disahkan pada
                    {{ $disahkanPada->locale('id')->translatedFormat('d F Y') }}.
                @else
                    Tanggal pengesahan nilai belum tersedia.
                @endif
            </p>

            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
                <a href="{{ route('portal.akademik.unduh') }}" class="{{ $btnOutline }}">
                    <x-portal.icon name="file" :size="14" />
                    Unduh Transkrip Nilai Sementara
                </a>

                <a href="{{ route('portal.akademik.unduh') }}" class="{{ $btnPrimary }}">
                    <x-portal.icon name="download" :size="14" />
                    Unduh Lembar Hasil Belajar STS (PDF)
                </a>
            </div>
        </footer>

    </section>

</div>

</x-layouts.admin>