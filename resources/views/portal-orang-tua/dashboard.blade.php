<x-layouts.admin title="Dashboard - Portal Orang Tua">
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

<div class="max-w-6xl mx-auto py-3 space-y-5 font-['Plus_Jakarta_Sans']">

    {{-- HEADER --}}
    <div>
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · PORTAL ORANG TUA
        </div>
        <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">
            Dashboard Portal Orang Tua
        </h1>
        <p class="text-slate-500 text-xs mt-1.5">Selamat datang, {{ $ortu->nama }}</p>
    </div>

    {{-- HERO + PROFIL SISWA (CSS sendiri, tidak bergantung pada portal-orang-tua.css) --}}
    <style>
        .dh { display:grid; grid-template-columns:minmax(0,1fr) 376px; gap:24px; align-items:center; padding:24px; border-radius:12px; background:#fff; border:1px solid #e2e8f0; box-shadow:0 3px 12px rgba(32,48,75,.04); }
        .dh-year { font-size:14px; font-weight:600; color:#0b78bd; text-transform:uppercase; }
        .dh-title { margin-top:12px; font-size:24px; line-height:1.3; font-weight:700; color:#0f172a; }
        .dh-title span { color:#089BD5; }
        .dh-lead { margin-top:4px; max-width:480px; font-size:13px; line-height:1.5; color:#64748b; }
        .dh-sync { display:inline-flex; align-items:center; gap:6px; margin-top:14px; font-size:11px; color:#64748b; }
        .dh-card { display:flex; flex-direction:column; gap:8px; padding:16px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0; }
        .dh-top { display:flex; align-items:center; gap:10px; padding-bottom:8px; border-bottom:1px solid #e2e8f0; }
        .dh-photo { width:48px; height:48px; flex:0 0 48px; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:12px; background:#cfe3f6; color:#0b78bd; font-weight:700; }
        .dh-photo img { width:48px; height:48px; object-fit:cover; }
        .dh-top > div:last-child { min-width:0; }
        .dh-name { display:block; font-size:15px; font-weight:700; color:#0f172a; }
        .dh-id { display:block; font-size:11.5px; color:#0b78bd; }
        .dh-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .dh-box { padding:9px 12px; border-radius:12px; background:#fff; border:1px solid #e2e8f0; }
        .dh-box small { display:block; font-size:10.5px; color:#64748b; text-transform:uppercase; }
        .dh-box strong { display:block; font-size:15px; color:#0f172a; }
        .dh-wali { display:flex; align-items:center; gap:10px; color:#64748b; }
        .dh-wali small { text-transform:none; font-weight:600; }
        .dh-wali strong { font-size:12.5px; }
        @media (max-width:1100px) { .dh { grid-template-columns:minmax(0,1fr); } }
    </style>

    <section class="dh">
        <div>
            <p class="dh-year">Tahun Pelajaran {{ $siswa->tahun_ajaran }}</p>
            <h1 class="dh-title">{{ $sapaan }}, <span>{{ $ortu->nama }}</span></h1>
            <p class="dh-lead">
                Pantau perkembangan akademik, presensi harian, dan aktivitas pembelajaran
                ananda secara terpadu melalui Portal Orang Tua SMAN 1 Malang.
            </p>
            <div class="dh-sync">
                <x-portal.icon name="sync" :size="14" />
                Sinkronisasi: Hari ini {{ $sinkronisasi->format('H.i') }} WIB
            </div>
        </div>

        <div class="dh-card">
            <div class="dh-top">
                <div class="dh-photo">
                    @if (filled($siswa->foto))
                        <img src="{{ asset('storage/'.ltrim($siswa->foto, '/')) }}" alt="Foto {{ $siswa->nama }}" width="48" height="48">
                    @else
                        {{ $siswa->inisial }}
                    @endif
                </div>
                <div>
                    <strong class="dh-name">{{ $siswa->nama }}</strong>
                    <span class="dh-id">NIS: {{ $siswa->nis }} &bull; NISN: {{ $siswa->nisn }}</span>
                </div>
            </div>

            <div class="dh-grid">
                <div class="dh-box">
                    <small>Kelas</small>
                    <strong>{{ $siswa->kelas }}</strong>
                </div>
                <div class="dh-box">
                    <small>Semester Aktif</small>
                    <strong>{{ $siswa->semester }} ({{ substr($siswa->tahun_ajaran, 2, 2) }}/{{ substr($siswa->tahun_ajaran, 7, 2) }})</strong>
                </div>
            </div>

            <div class="dh-box dh-wali">
                <x-portal.icon name="user" :size="16" />
                <div>
                    <small>Wali Kelas</small>
                    <strong>{{ $siswa->wali_kelas->nama }}</strong>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">

        {{-- TINGKAT KEHADIRAN --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Tingkat Kehadiran
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-[#089BD5]">
                    <x-portal.icon name="cal-check" :size="20" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <strong class="text-2xl font-bold text-slate-900">
                    {{ number_format($presensi->persen_hadir, 1) }}%
                </strong>

                <span class="rounded-full bg-indigo-50 px-2 py-1 text-xs font-semibold text-[#0b78bd]">
                    <x-portal.icon name="trending" :size="10" />
                    +{{ number_format($presensi->tren, 1) }}%
                </span>
            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-[#089BD5]"
                    style="width: {{ $presensi->persen_hadir }}%"
                ></div>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-slate-500">
                Hadir <strong>{{ $presensi->hadir }}</strong>
                dari <strong>{{ $presensi->efektif }} hari</strong>
                efektif (Semester {{ $siswa->semester }} berjalan).
            </p>
        </div>

        {{-- RATA-RATA NILAI --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Rata-rata Nilai
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-portal.icon name="star" :size="20" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <strong class="text-2xl font-bold text-slate-900">
                    {{ number_format($rataRata, 2) }}
                </strong>

                <span class="rounded-full bg-indigo-50 px-2 py-1 text-xs font-semibold text-[#0b78bd]">
                    Predikat {{ $predikat }}
                </span>
            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-[#089BD5]"
                    style="width: {{ min(100, $rataRata) }}%"
                ></div>
            </div>

            <p class="mt-3 text-xs text-slate-500">
                Data peringkat kelas belum tersedia.
            </p>
        </div>

        {{-- PROFIL MINAT BAKAT --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Profil Minat-Bakat
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <x-portal.icon name="bulb" :size="20" />
                </span>
            </div>

            @if ($riasec)
                <strong class="mt-4 block text-lg font-bold text-slate-900">
                    {{ $riasec->judul }}
                </strong>

                <span class="mt-1 inline-block rounded-full bg-purple-50 px-2 py-1 text-xs font-semibold text-purple-700">
                    {{ $riasec->kode }}
                </span>
            @else
                <strong class="mt-4 block text-lg font-bold text-slate-900">
                    Belum Ada Hasil Tes
                </strong>

                <p class="mt-2 text-xs text-slate-500">
                    Hasil tes minat dan bakat siswa belum tersedia.
                </p>
            @endif
        </div>

    </section>

    {{-- PRESENSI DAN AKADEMIK --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- RINGKASAN PRESENSI --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <h2 class="flex items-center gap-3 text-sm font-semibold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                        <x-portal.icon name="cal-check" :size="18" />
                    </span>
                    Ringkasan Presensi
                </h2>

                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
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
                        <strong class="text-2xl font-bold text-slate-900">
                            {{ $presensi->hadir }}
                        </strong>

                        <span class="text-xs font-medium text-slate-500">
                            HADIR
                        </span>
                    </div>
                </div>

                {{-- DETAIL PRESENSI --}}
                <div class="grid w-full grid-cols-2 gap-3">

                    <div class="flex items-center gap-3 rounded-lg bg-blue-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-[#089BD5]">
                            <x-portal.icon name="check-circle" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-500">Hadir</p>
                            <strong class="text-sm text-slate-900">{{ $presensi->hadir }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-200 text-slate-600">
                            <x-portal.icon name="heart-pulse" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-500">Sakit</p>
                            <strong class="text-sm text-slate-900">{{ $presensi->sakit }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-amber-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                            <x-portal.icon name="file-check" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-500">Izin</p>
                            <strong class="text-sm text-slate-900">{{ $presensi->izin }} Hari</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg bg-pink-50/70 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-pink-100 text-pink-600">
                            <x-portal.icon name="alert-circle" :size="17" />
                        </span>
                        <div>
                            <p class="text-xs text-slate-500">Alpha</p>
                            <strong class="text-sm text-slate-900">{{ $presensi->alpha }} Hari</strong>
                        </div>
                    </div>

                </div>
            </div>

            {{-- KEHADIRAN HARI INI --}}
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                        <x-portal.icon name="door" :size="16" />
                    </span>

                    <div>
                        <p class="text-xs text-slate-500">
                            Kehadiran Hari Ini
                        </p>

                        <strong class="text-sm text-slate-900">
                            Pukul {{ $hariIni->jam }} WIB • {{ $hariIni->gerbang }}
                        </strong>
                    </div>
                </div>

                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
                    {{ $hariIni->label }}
                </span>
            </div>

            <div class="mt-auto border-t border-slate-200 pt-4">
<a
    href="{{ route('portal.presensi') }}"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #089BD5;"
    onmouseover="this.style.backgroundColor='#0b78bd'"
    onmouseout="this.style.backgroundColor='#089BD5'"
>
    Lihat Presensi Lengkap
    <x-portal.icon name="arrow" :size="14" />
</a>
            </div>

        </div>

        {{-- RINGKASAN AKADEMIK --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <h2 class="flex items-center gap-3 text-sm font-semibold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <x-portal.icon name="book" :size="18" />
                    </span>
                    Ringkasan Akademik
                </h2>

                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                    <x-portal.icon name="check" :size="11" />
                    STS Ganjil Selesai
                </span>
            </header>

            <p class="mb-3 mt-4 text-sm font-medium text-slate-500">
                Mata pelajaran nilai unggul
            </p>

            <ol class="flex-1 divide-y divide-slate-100">

                @foreach ($mapelUnggul as $m)
                    <li class="flex items-center gap-3 py-4">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-xs font-bold text-green-600">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-slate-900">
                                {{ $m->mapel }}
                            </strong>

                            <small class="text-xs text-slate-500">
                                {{ $m->guru }}
                            </small>
                        </div>

                        <div class="text-right">
                            <strong class="block text-lg font-bold text-[#089BD5]">
                                {{ $m->nilai }}
                            </strong>

                            <small class="text-xs text-slate-500">
                                KKTP: {{ $kktp }}
                            </small>
                        </div>

                    </li>
                @endforeach

            </ol>

            <div class="mt-auto border-t border-slate-200 pt-4">
<a
    href="{{ route('portal.akademik') }}"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #089BD5;"
    onmouseover="this.style.backgroundColor='#0b78bd'"
    onmouseout="this.style.backgroundColor='#089BD5'"
>
    Lihat Rapor & Nilai
    <x-portal.icon name="chart" :size="14" />
</a>
            </div>

        </div>

    </section>

    {{-- MINAT BAKAT DAN PENGUMUMAN --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- MINAT BAKAT --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <h2 class="flex items-center gap-3 text-sm font-semibold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <x-portal.icon name="compass" :size="18" />
                    </span>
                    Minat-Bakat & Karier
                </h2>

                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                    {{ $siswa->fase }} (Kelas XI)
                </span>
            </header>

            <div class="my-4 rounded-lg bg-purple-50/50 p-4">

                @if ($prodiTop)

                    <div class="flex items-center justify-between gap-2">
                        <small class="text-xs text-slate-500">
                            Rekomendasi rumpun program studi
                        </small>

                        <strong class="text-xs font-semibold text-purple-600">
                            Kesesuaian {{ $prodiTop->cocok }}%
                        </strong>
                    </div>

                    <strong class="mt-3 block text-lg font-bold text-slate-900">
                        {{ $prodiTop->rumpun }}
                    </strong>

                @else

                    <div class="flex items-center justify-between gap-2">
                        <small class="text-xs text-slate-500">
                            Rekomendasi rumpun program studi
                        </small>

                        <span class="rounded-full bg-gray-200 px-2 py-1 text-xs text-slate-500">
                            Belum tersedia
                        </span>
                    </div>

                    <strong class="mt-3 block text-lg font-bold text-slate-900">
                        Belum Ada Rekomendasi
                    </strong>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Rekomendasi program studi akan muncul setelah siswa
                        menyelesaikan tes minat dan bakat RIASEC.
                    </p>

                @endif

            </div>

            {{-- TES PSIKOLOGI DAN BK --}}
            <div class="grid gap-3 sm:grid-cols-2">

                <div class="flex items-center gap-3 rounded-lg border border-slate-200 p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>

                    <div>
                        <p class="text-xs text-slate-500">Tes Psikologi</p>
                        <strong class="text-sm text-slate-900">
                            {{ $tes->status ?? 'Belum tersedia' }}
                        </strong>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-slate-200 p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <x-portal.icon name="headset" :size="18" />
                    </span>

                    <div>
                        <p class="text-xs text-slate-500">Konseling BK</p>
                        <strong class="text-sm text-slate-900">
                            {{ $bk->status ?? 'Belum ada data' }}
                        </strong>
                    </div>
                </div>

            </div>

            <div class="mt-auto border-t border-slate-200 pt-4">
                <a
                    href="{{ route('portal.minat-bakat') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                >
                    Lihat Detail Asesmen
                    <x-portal.icon name="external" :size="14" />
                </a>
            </div>

        </div>

        {{-- PENGUMUMAN --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col">

            <header class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <h2 class="flex items-center gap-3 text-sm font-semibold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                        <x-portal.icon name="megaphone" :size="18" />
                    </span>
                    Pengumuman Resmi Sekolah
                </h2>

                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
                    {{ count($pengumuman) }} Info Baru
                </span>
            </header>

            <div class="flex-1 divide-y divide-slate-100">

                @foreach ($pengumuman as $p)

                    <a
                        href="#"
                        class="flex gap-3 py-4 transition hover:bg-slate-50"
                        data-pt-soon
                    >

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                            <x-portal.icon :name="$p->ikon" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">

                            <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                                <strong class="text-xs font-semibold text-[#089BD5]">
                                    {{ $p->kategori }}
                                </strong>

                                <span class="text-xs text-slate-500">
                                    {{ $p->tanggal->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <strong class="block text-sm font-semibold text-slate-900">
                                {{ $p->judul }}
                            </strong>

                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                {{ $p->ringkas }}
                            </p>

                        </div>

                    </a>

                @endforeach

            </div>

            <div class="mt-auto border-t border-slate-200 pt-4">
                <a
                    href="#"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                    data-pt-soon
                >
                    Semua Pengumuman
                    <x-portal.icon name="list" :size="14" />
                </a>
            </div>

        </div>

    </section>

    {{-- CTA KONSULTASI --}}
    <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div class="flex items-start gap-3">

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <x-portal.icon name="headset" :size="22" />
            </span>

            <div>
                <h2 class="font-semibold text-slate-900">
                    Butuh Konsultasi dengan Wali Kelas atau BK?
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-slate-500">
                    Layanan pendampingan siswa dan janji temu daring/luring
                    dapat diajukan langsung melalui portal ini.
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="#"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                data-pt-soon
            >
                <x-portal.icon name="message" :size="14" />
                Hubungi Wali Kelas
            </a>

<a
    href="#"
    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
    style="background-color: #089BD5;"
    onmouseover="this.style.backgroundColor='#0b78bd'"
    onmouseout="this.style.backgroundColor='#089BD5'"
    data-pt-soon
>
    <x-portal.icon name="calendar" :size="14" />
    Jadwalkan Konseling
</a>

        </div>

    </div>

</div>
</x-layouts.admin>