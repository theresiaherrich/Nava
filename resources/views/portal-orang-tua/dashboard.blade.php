
@extends('layouts.app')

@section('title', 'Dashboard - Portal Orang Tua')

@section('content')
@php
    // Donut presensi
    $segmen = [
        ['#1565c0', $presensi->hadir],
        ['#334155', $presensi->sakit],
        ['#f5b800', $presensi->izin],
        ['#e11d77', $presensi->alpha]
    ];

    $total = max(1, array_sum(array_column($segmen, 1)));
    $acc = 0;
    $stops = [];

    foreach ($segmen as [$warna, $n]) {
        if ($n <= 0) {
            continue;
        }

        $a = round($acc / $total * 100, 2);
        $acc += $n;
        $b = round($acc / $total * 100, 2);

        $stops[] = "{$warna} {$a}% {$b}%";
    }

    $donut = 'conic-gradient(' . implode(', ', $stops) . ')';
@endphp

<div class="space-y-5 p-7">

    {{-- HEADER --}}
    <x-ui.page-header
        title="Dashboard Portal Orang Tua"
        :subtitle="'Selamat datang, '.$ortu->nama"
    />

    {{-- HERO --}}
    <section class="grid gap-3 lg:grid-cols-3">

        <x-ui.card class="lg:col-span-2 flex flex-col justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                    <span class="h-2 w-2 rounded-full" style="background-color: #0EA5E9"></span>
                    Tahun Pelajaran {{ $siswa->tahun_ajaran }}
                </span>

                <h1 class="mt-4 text-2xl font-bold text-main">
                    {{ $sapaan }}, {{ $ortu->nama }}
                </h1>

                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Pantau perkembangan akademik, presensi harian,
                    dan aktivitas pembelajaran ananda secara terpadu
                    melalui Portal Orang Tua SMAN 1 Malang.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs text-muted">
                <x-portal.icon name="sync" :size="14" />
                Sinkronisasi: Hari ini {{ $sinkronisasi->format('H.i') }} WIB
            </div>
        </x-ui.card>

        {{-- IDENTITAS SISWA --}}
        <x-ui.card class="flex flex-col gap-4">

            <div class="flex items-center gap-3">
                <x-portal.avatar
                    :src="$siswa->foto"
                    :initials="$siswa->inisial"
                    class="pt-avatar--md"
                />

                <div class="min-w-0">
                    <strong class="block text-sm font-semibold text-main">
                        {{ $siswa->nama }}
                    </strong>

                    <span class="text-xs text-muted">
                        NIS: {{ $siswa->nis }}
                    </span>

                    <span class="block text-xs text-muted">
                        NISN: {{ $siswa->nisn }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-gray-50 p-3">
                    <p class="text-xs text-muted">Kelas</p>
                    <strong class="mt-1 block text-sm text-main">
                        {{ $siswa->kelas }}
                    </strong>
                </div>

                <div class="rounded-lg bg-gray-50 p-3">
                    <p class="text-xs text-muted">Semester Aktif</p>
                    <strong class="mt-1 block text-sm text-main">
                        {{ $siswa->semester }}
                        ({{ substr($siswa->tahun_ajaran, 2, 2) }}/{{ substr($siswa->tahun_ajaran, 7, 2) }})
                    </strong>
                </div>
            </div>

            <div class="flex items-center gap-3 border-t border-gray-100 pt-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <x-portal.icon name="user" :size="16" />
                </span>

                <div>
                    <p class="text-xs text-muted">Wali Kelas</p>
                    <strong class="text-sm text-main">
                        {{ $siswa->wali_kelas->nama }}
                    </strong>
                </div>
            </div>

        </x-ui.card>
    </section>

    {{-- STATISTIK --}}
    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">

        {{-- TINGKAT KEHADIRAN --}}
        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">
                    Tingkat Kehadiran
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <x-portal.icon name="cal-check" :size="20" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <strong class="text-2xl font-bold text-main">
                    {{ number_format($presensi->persen_hadir, 1) }}%
                </strong>

                <span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-link">
                    <x-portal.icon name="trending" :size="10" />
                    +{{ number_format($presensi->tren, 1) }}%
                </span>
            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">
                <div
                    class="h-full rounded-full bg-blue-600"
                    style="width: {{ $presensi->persen_hadir }}%"
                ></div>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-muted">
                Hadir <strong>{{ $presensi->hadir }}</strong>
                dari <strong>{{ $presensi->efektif }} hari</strong>
                efektif (Semester {{ $siswa->semester }} berjalan).
            </p>
        </x-ui.card>

        {{-- RATA-RATA NILAI --}}
        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">
                    Rata-rata Nilai
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-portal.icon name="star" :size="20" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <strong class="text-2xl font-bold text-main">
                    {{ number_format($rataRata, 2) }}
                </strong>

                <span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-link">
                    Predikat {{ $predikat }}
                </span>
            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">
                <div
                    class="h-full rounded-full bg-blue-600"
                    style="width: {{ min(100, $rataRata) }}%"
                ></div>
            </div>

            <p class="mt-3 text-xs text-muted">
                Data peringkat kelas belum tersedia.
            </p>
        </x-ui.card>

        {{-- PROFIL MINAT BAKAT --}}
        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">
                    Profil Minat-Bakat
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <x-portal.icon name="bulb" :size="20" />
                </span>
            </div>

            @if ($riasec)
                <strong class="mt-4 block text-lg font-bold text-main">
                    {{ $riasec->judul }}
                </strong>

                <span class="mt-1 inline-block rounded-full bg-purple-50 px-2 py-1 text-xs font-semibold text-purple-700">
                    {{ $riasec->kode }}
                </span>
            @else
                <strong class="mt-4 block text-lg font-bold text-main">
                    Belum Ada Hasil Tes
                </strong>

                <p class="mt-2 text-xs text-muted">
                    Hasil tes minat dan bakat siswa belum tersedia.
                </p>
            @endif
        </x-ui.card>

    </section>

    {{-- PRESENSI DAN AKADEMIK --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- RINGKASAN PRESENSI --}}
        <x-ui.card class="flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                <h2 class="flex items-center gap-3 font-semibold text-main">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="cal-check" :size="18" />
                    </span>
                    Ringkasan Presensi
                </h2>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                    {{ $presensi->efektif }} Hari Efektif
                </span>
            </header>

            <div class="flex flex-col items-center gap-5 py-5 sm:flex-row">

                {{-- DONUT --}}
                <div
                    class="relative flex h-36 w-36 shrink-0 items-center justify-center rounded-full"
                    style="background: {{ $donut }}"
                >
                    <div class="flex h-24 w-24 flex-col items-center justify-center rounded-full bg-white">
                        <strong class="text-2xl font-bold text-main">
                            {{ $presensi->hadir }}
                        </strong>

                        <span class="text-xs font-medium text-muted">
                            HADIR
                        </span>
                    </div>
                </div>

                {{-- DETAIL PRESENSI --}}
                <div class="grid w-full grid-cols-2 gap-3">

                    <div class="flex items-center gap-3 rounded-lg bg-blue-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                            <x-portal.icon name="check-circle" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-muted">Hadir</p>
                            <strong class="text-sm text-main">{{ $presensi->hadir }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-200 text-slate-600">
                            <x-portal.icon name="heart-pulse" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-muted">Sakit</p>
                            <strong class="text-sm text-main">{{ $presensi->sakit }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-amber-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                            <x-portal.icon name="file-check" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-muted">Izin</p>
                            <strong class="text-sm text-main">{{ $presensi->izin }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-pink-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-pink-100 text-pink-600">
                            <x-portal.icon name="alert-circle" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-muted">Alpha</p>
                            <strong class="text-sm text-main">{{ $presensi->alpha }} Hari</strong>
                        </div>
                    </div>

                </div>
            </div>

            {{-- KEHADIRAN HARI INI --}}
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-gray-50 p-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="door" :size="16" />
                    </span>

                    <div>
                        <p class="text-xs text-muted">
                            Kehadiran Hari Ini
                        </p>

                        <strong class="text-sm text-main">
                            Pukul {{ $hariIni->jam }} WIB • {{ $hariIni->gerbang }}
                        </strong>
                    </div>
                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                    {{ $hariIni->label }}
                </span>
            </div>

            <div class="mt-auto border-t border-gray-100 pt-4">
<a
    href="{{ route('portal.presensi') }}"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #0EA5E9;"
    onmouseover="this.style.backgroundColor='#0284C7'"
    onmouseout="this.style.backgroundColor='#0EA5E9'"
>
    Lihat Presensi Lengkap
    <x-portal.icon name="arrow" :size="14" />
</a>
            </div>

        </x-ui.card>

        {{-- RINGKASAN AKADEMIK --}}
        <x-ui.card class="flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                <h2 class="flex items-center gap-3 font-semibold text-main">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <x-portal.icon name="book" :size="18" />
                    </span>
                    Ringkasan Akademik
                </h2>

                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-muted">
                    <x-portal.icon name="check" :size="11" />
                    STS Ganjil Selesai
                </span>
            </header>

            <p class="mb-3 mt-4 text-sm font-medium text-muted">
                Mata pelajaran nilai unggul
            </p>

            <ol class="flex-1 divide-y divide-gray-100">

                @foreach ($mapelUnggul as $m)
                    <li class="flex items-center gap-3 py-4">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-xs font-bold text-green-600">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-main">
                                {{ $m->mapel }}
                            </strong>

                            <small class="text-xs text-muted">
                                {{ $m->guru }}
                            </small>
                        </div>

                        <div class="text-right">
                            <strong class="block text-lg font-bold text-blue-600">
                                {{ $m->nilai }}
                            </strong>

                            <small class="text-xs text-muted">
                                KKTP: {{ $kktp }}
                            </small>
                        </div>

                    </li>
                @endforeach

            </ol>

            <div class="mt-auto border-t border-gray-100 pt-4">
<a
    href="{{ route('portal.akademik') }}"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #0EA5E9;"
    onmouseover="this.style.backgroundColor='#0284C7'"
    onmouseout="this.style.backgroundColor='#0EA5E9'"
>
    Lihat Rapor & Nilai
    <x-portal.icon name="chart" :size="14" />
</a>
            </div>

        </x-ui.card>

    </section>

    {{-- MINAT BAKAT DAN PENGUMUMAN --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- MINAT BAKAT --}}
        <x-ui.card class="flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                <h2 class="flex items-center gap-3 font-semibold text-main">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <x-portal.icon name="compass" :size="18" />
                    </span>
                    Minat-Bakat & Karier
                </h2>

                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-muted">
                    {{ $siswa->fase }} (Kelas XI)
                </span>
            </header>

            <div class="my-4 rounded-lg bg-purple-50/50 p-4">

                @if ($prodiTop)

                    <div class="flex items-center justify-between gap-2">
                        <small class="text-xs text-muted">
                            Rekomendasi rumpun program studi
                        </small>

                        <strong class="text-xs font-semibold text-purple-600">
                            Kesesuaian {{ $prodiTop->cocok }}%
                        </strong>
                    </div>

                    <strong class="mt-3 block text-lg font-bold text-main">
                        {{ $prodiTop->rumpun }}
                    </strong>

                @else

                    <div class="flex items-center justify-between gap-2">
                        <small class="text-xs text-muted">
                            Rekomendasi rumpun program studi
                        </small>

                        <span class="rounded-full bg-gray-200 px-2 py-1 text-xs text-muted">
                            Belum tersedia
                        </span>
                    </div>

                    <strong class="mt-3 block text-lg font-bold text-main">
                        Belum Ada Rekomendasi
                    </strong>

                    <p class="mt-2 text-xs leading-relaxed text-muted">
                        Rekomendasi program studi akan muncul setelah siswa
                        menyelesaikan tes minat dan bakat RIASEC.
                    </p>

                @endif

            </div>

            {{-- TES PSIKOLOGI DAN BK --}}
            <div class="grid gap-3 sm:grid-cols-2">

                <div class="flex items-center gap-3 rounded-lg border border-gray-100 p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>

                    <div>
                        <p class="text-xs text-muted">Tes Psikologi</p>
                        <strong class="text-sm text-main">
                            {{ $tes->status ?? 'Belum tersedia' }}
                        </strong>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-gray-100 p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <x-portal.icon name="headset" :size="18" />
                    </span>

                    <div>
                        <p class="text-xs text-muted">Konseling BK</p>
                        <strong class="text-sm text-main">
                            {{ $bk->status ?? 'Belum ada data' }}
                        </strong>
                    </div>
                </div>

            </div>

            <div class="mt-auto border-t border-gray-100 pt-4">
                <a
                    href="{{ route('portal.minat-bakat') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                >
                    Lihat Detail Asesmen
                    <x-portal.icon name="external" :size="14" />
                </a>
            </div>

        </x-ui.card>

        {{-- PENGUMUMAN --}}
        <x-ui.card class="flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                <h2 class="flex items-center gap-3 font-semibold text-main">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                        <x-portal.icon name="megaphone" :size="18" />
                    </span>
                    Pengumuman Resmi Sekolah
                </h2>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                    {{ count($pengumuman) }} Info Baru
                </span>
            </header>

            <div class="flex-1 divide-y divide-gray-100">

                @foreach ($pengumuman as $p)

                    <a
                        href="#"
                        class="flex gap-3 py-4 transition hover:bg-gray-50"
                        data-pt-soon
                    >

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                            <x-portal.icon :name="$p->ikon" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">

                            <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                                <strong class="text-xs font-semibold text-blue-600">
                                    {{ $p->kategori }}
                                </strong>

                                <span class="text-xs text-muted">
                                    {{ $p->tanggal->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <strong class="block text-sm font-semibold text-main">
                                {{ $p->judul }}
                            </strong>

                            <p class="mt-1 text-xs leading-relaxed text-muted">
                                {{ $p->ringkas }}
                            </p>

                        </div>

                    </a>

                @endforeach

            </div>

            <div class="mt-auto border-t border-gray-100 pt-4">
                <a
                    href="#"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                    data-pt-soon
                >
                    Semua Pengumuman
                    <x-portal.icon name="list" :size="14" />
                </a>
            </div>

        </x-ui.card>

    </section>

    {{-- CTA KONSULTASI --}}
    <x-ui.card class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div class="flex items-start gap-3">

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <x-portal.icon name="headset" :size="22" />
            </span>

            <div>
                <h2 class="font-semibold text-main">
                    Butuh Konsultasi dengan Wali Kelas atau BK?
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-muted">
                    Layanan pendampingan siswa dan janji temu daring/luring
                    dapat diajukan langsung melalui portal ini.
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="#"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                data-pt-soon
            >
                <x-portal.icon name="message" :size="14" />
                Hubungi Wali Kelas
            </a>

<a
    href="#"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #0EA5E9;"
    onmouseover="this.style.backgroundColor='#0284C7'"
    onmouseout="this.style.backgroundColor='#0EA5E9'"
    data-pt-soon
>
    <x-portal.icon name="calendar" :size="14" />
    Jadwalkan Konseling
</a>

        </div>

    </x-ui.card>

</div>
@endsection
