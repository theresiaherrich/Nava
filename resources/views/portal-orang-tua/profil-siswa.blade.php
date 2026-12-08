<x-layouts.admin title="Profil Siswa - Portal Orang Tua">

<style>
    .ps-hero { display:flex; gap:24px; align-items:flex-start; }
    .ps-photo-col { position:relative; width:140px; flex:0 0 140px; }
    .ps-photo { width:140px; height:190px; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:12px; background:#cfe3f6; color:#0b78bd; font-size:32px; font-weight:700; }
    .ps-photo img { width:100%; height:100%; object-fit:cover; }
    .ps-aktif { position:absolute; left:50%; bottom:-10px; transform:translateX(-50%); display:inline-flex; align-items:center; gap:6px; padding:3px 12px; border-radius:999px; background:#fff; box-shadow:0 4px 12px rgba(15,60,120,.12); font-size:11px; font-weight:700; color:#0f172a; }
    .ps-aktif i { width:8px; height:8px; border-radius:50%; background:#10b981; }
    .ps-list { display:flex; flex-direction:column; gap:8px; margin-top:16px; }
    .ps-row { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; padding:8px 10px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0; }
    .ps-wali { margin-top:8px; padding:16px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0; }
    .ps-bulat { width:40px; height:40px; flex:0 0 40px; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:50%; background:#089BD5; color:#fff; font-size:14px; font-weight:700; }
    .ps-bulat img { width:100%; height:100%; object-fit:cover; }
    .ps-bulat--slate { background:#4b5a6b; }
    .ps-orang { display:flex; align-items:center; gap:10px; padding:12px 14px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0; }
    .ps-orang--utama { background:#eef2ff; }
    @media (max-width:640px) { .ps-hero { flex-direction:column; align-items:center; } }
</style>

<div class="max-w-6xl mx-auto py-3 space-y-5 font-['Plus_Jakarta_Sans']">

    {{-- HEADER --}}
    <div>
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · PORTAL ORANG TUA
        </div>
        <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">
            Profil Lengkap Siswa
        </h1>
        <p class="text-slate-500 text-xs mt-1.5">Informasi identitas, akademik, keluarga, dan prestasi peserta didik.</p>
    </div>

    <div class="flex justify-end">
        <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
            <x-portal.icon name="sync" :size="14" />
            Sinkronisasi: {{ $sinkronisasi->locale('id')->translatedFormat('d M Y, H.i') }} WIB
        </span>
    </div>

    {{-- IDENTITAS SISWA --}}
    <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col gap-5">

        <div class="ps-hero">

            <div class="ps-photo-col">
                <div class="ps-photo">
                    @if (filled($siswa->foto))
                        <img src="{{ asset('storage/'.ltrim($siswa->foto, '/')) }}" alt="Foto {{ $siswa->nama }}">
                    @else
                        {{ $siswa->inisial }}
                    @endif
                </div>
                <span class="ps-aktif"><i></i> Aktif</span>
            </div>

            <div class="min-w-0 flex-1">

                <div class="flex flex-wrap items-center gap-2">

                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        {{ $siswa->status }}
                    </span>

                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
                        <x-portal.icon name="trophy" :size="12" />
                        {{ $siswa->jalur }}
                    </span>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                        Angkatan {{ $siswa->angkatan }}
                    </span>

                </div>

                <h2 class="mt-3 text-2xl font-bold text-slate-900">
                    {{ $siswa->nama }}
                </h2>

                <p class="mt-1 text-base text-[#0b78bd]">
                    Kelas {{ $siswa->kelas }} • {{ $siswa->peminatan }}
                </p>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                        <p class="text-xs text-slate-500">NIS Sekolah</p>
                        <strong class="mt-1 block text-sm text-slate-900">
                            {{ $siswa->nis }}
                        </strong>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                        <p class="text-xs text-slate-500">NISN Kemendikbud</p>
                        <strong class="mt-1 block text-sm text-slate-900">
                            {{ $siswa->nisn }}
                        </strong>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                        <p class="text-xs text-slate-500">Nomor Presensi</p>
                        <strong class="mt-1 block text-sm text-slate-900">
                            No. {{ str_pad($siswa->no_presensi, 2, '0', STR_PAD_LEFT) }}
                        </strong>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                        <p class="text-xs text-slate-500">Tahun Ajaran</p>
                        <strong class="mt-1 block text-sm text-slate-900">
                            {{ $siswa->tahun_ajaran }}
                        </strong>
                    </div>

                </div>

                <div class="mt-5 flex flex-wrap gap-2">

                    <button
                        type="button"
                        id="btn-cetak-kartu"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white"
                        style="background-color: #089BD5;"
                    >
                        <x-portal.icon name="id-card" :size="15" />
                        Cetak Kartu Pelajar Digital
                    </button>

                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                        data-pt-soon
                    >
                        <x-portal.icon name="edit" :size="15" />
                        Laporkan Perubahan Data
                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- INFORMASI AKADEMIK DAN DATA PRIBADI --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- INFORMASI AKADEMIK --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

            <header class="flex items-center gap-3 border-b border-slate-200 pb-4">

                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                    <x-portal.icon name="cap" :size="18" />
                </span>

                <div>
                    <h2 class="text-sm font-semibold text-slate-800">
                        Informasi Akademik & Kelas
                    </h2>

                    <p class="text-xs text-slate-500">
                        Rombongan belajar resmi TP {{ $siswa->tahun_ajaran }}
                    </p>
                </div>

            </header>

            <dl class="ps-list">

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="building" :size="14" />
                        Tingkat & Kelas
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->rombel_label }}
                    </dd>
                </div>

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="book" :size="14" />
                        Kurikulum Terapan
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->kurikulum }}
                    </dd>
                </div>

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="door" :size="14" />
                        Ruang Pembelajaran
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->ruang }}
                    </dd>
                </div>

            </dl>

            {{-- WALI KELAS --}}
            <div class="ps-wali">

                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                    <p class="text-xs font-semibold text-slate-500">
                        Wali Kelas Terdaftar
                    </p>

                    @if ($siswa->wali_kelas->tersedia)
                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            Tersedia di Jam Kerja
                        </span>
                    @endif

                </div>

                <div class="flex flex-wrap items-center gap-3">

                <div class="ps-bulat">
                    @if (filled($siswa->wali_kelas->foto))
                        <img src="{{ asset('storage/'.ltrim($siswa->wali_kelas->foto, '/')) }}" alt="">
                    @else
                        {{ $siswa->wali_kelas->inisial }}
                    @endif
                </div>

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm text-slate-900">
                            {{ $siswa->wali_kelas->nama }}
                        </strong>

                        <span class="text-xs text-slate-500">
                            NIP: {{ $siswa->wali_kelas->nip }}
                        </span>
                    </div>

                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-white transition"
                        style="background-color: #089BD5;"
                        onmouseover="this.style.backgroundColor='#0b78bd'"
                        onmouseout="this.style.backgroundColor='#089BD5'"
                        data-pt-soon
                    >
                        <x-portal.icon name="message" :size="14" />
                        Hubungi
                    </a>

                </div>

            </div>

        </div>

        {{-- DATA PRIBADI --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

            <header class="flex items-center justify-between gap-2 border-b border-slate-200 pb-4">

                <div class="flex items-center gap-3">

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                        <x-portal.icon name="id-card" :size="18" />
                    </span>

                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">
                            Data Pribadi & Domisili
                        </h2>

                        <p class="text-xs text-slate-500">
                            Informasi identitas sipil peserta didik
                        </p>
                    </div>

                </div>

                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                    KK Kota Malang
                </span>

            </header>

            <dl class="ps-list">

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="calendar" :size="14" />
                        Tempat, Tanggal Lahir
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->tempat_lahir }},
                        {{ $siswa->tanggal_lahir?->locale('id')->translatedFormat('d F Y') }}
                        ({{ $siswa->umur }} Thn)
                    </dd>
                </div>

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="users" :size="14" />
                        Jenis Kelamin
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->jenis_kelamin }}
                    </dd>
                </div>

                <div class="ps-row">
                    <dt class="flex items-center gap-2 text-sm text-slate-500">
                        <x-portal.icon name="building" :size="14" />
                        Agama
                    </dt>

                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $siswa->agama }}
                    </dd>
                </div>

            </dl>

            {{-- ALAMAT --}}
            <div class="mt-4 rounded-xl bg-slate-50 p-4 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

                <p class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <x-portal.icon name="pin" :size="13" />
                    Alamat Domisili Terdata
                </p>

                <p class="mt-3 text-sm leading-relaxed text-slate-900">
                    {{ $siswa->alamat }}
                </p>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                        <x-portal.icon name="check" :size="11" />
                        Jarak ke Sekolah: {{ $siswa->jarak_sekolah }}
                    </span>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($siswa->alamat) }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#0b78bd] transition hover:underline"
                    >
                        Lihat Titik Peta
                        <x-portal.icon name="arrow" :size="12" />
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- WALI MURID DAN PRESTASI --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- WALI MURID --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">

                <div class="flex items-center gap-3">

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                        <x-portal.icon name="users" :size="18" />
                    </span>

                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">
                            Wali Murid Terhubung
                        </h2>

                        <p class="text-xs text-slate-500">
                            Hubungan keluarga & kontak notifikasi instan
                        </p>
                    </div>

                </div>

                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                    <span class="inline-block h-2 w-2 rounded-full bg-green-500"></span>
                    Akun Aktif Sesi Ini
                </span>

            </header>

            <div class="space-y-3 pt-4">

                @foreach ($walimurid as $w)

                    <div class="ps-orang {{ $w->utama ? 'ps-orang--utama' : '' }}">

                    <div class="ps-bulat {{ $w->utama ? '' : 'ps-bulat--slate' }}">
                    @if (filled($w->foto))
                        <img src="{{ asset('storage/'.ltrim($w->foto, '/')) }}" alt="">
                    @else
                        {{ $w->inisial }}
                    @endif
                </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">
                                <strong class="text-sm text-slate-900">
                                    {{ $w->nama }}
                                </strong>

                                <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-500">
                                    {{ $w->hubungan }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $w->keterangan }}
                            </p>

                        </div>

                        @if ($w->utama)
                            <span class="text-[#089BD5]">
                                <x-portal.icon name="check" :size="20" />
                            </span>
                        @endif

                    </div>

                    @if ($w->wa)

                        <div class="flex flex-wrap items-center gap-3 rounded-xl bg-slate-50 p-3 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <x-portal.icon name="message" :size="18" />
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-500">
                                    Nomor WhatsApp Siaga Notifikasi
                                </p>

                                <strong class="mt-1 block text-sm text-slate-900">
                                    {{ $w->wa }}
                                </strong>
                            </div>

                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                Aktif Auto-SMS
                            </span>

                        </div>

                    @endif

                @endforeach

            </div>

            <p class="mt-4 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                <x-portal.icon name="info" :size="13" />
                Data keluarga diverifikasi oleh Subbag Kesiswaan dan Bimbingan Konseling (BK).
            </p>

        </div>

        {{-- MINAT BAKAT DAN PRESTASI --}}
        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">

            <header class="flex items-center gap-3 border-b border-slate-200 pb-4">

                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <x-portal.icon name="trophy" :size="18" />
                </span>

                <div>
                    <h2 class="text-sm font-semibold text-slate-800">
                        Minat, Bakat & Prestasi
                    </h2>

                    <p class="text-xs text-slate-500">
                        Ekstrakurikuler dan catatan pencapaian siswa
                    </p>
                </div>

            </header>

            <div class="space-y-3 pt-4">

                @foreach ($kegiatan as $k)

                    <div class="flex flex-wrap items-center gap-3 rounded-xl p-4 {{ $k->tipe === 'emas' ? 'bg-indigo-50' : 'bg-slate-50' }}">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
                            <x-portal.icon :name="$k->ikon" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm text-slate-900">
                                {{ $k->judul }}
                            </strong>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $k->detail }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $k->tipe === 'emas'
                                ? 'bg-amber-50 text-amber-700'
                                : ($k->tipe === 'hijau'
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-slate-100 text-slate-500') }}">
                            {{ $k->badge }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    {{-- PRIVASI --}}
    <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col gap-3 sm:flex-row sm:items-center">

        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-[#089BD5]">
            <x-portal.icon name="shield" :size="18" />
        </span>

        <p class="flex-1 text-xs leading-relaxed text-slate-500">
            Halaman ini dilindungi oleh Protokol Privasi Portal SMAN 1 Malang.
            Hanya wali murid sah yang berhak mengakses berkas digital ini.
        </p>

        <div class="flex flex-wrap gap-4">

            <a
                href="#"
                class="text-xs font-semibold text-[#0b78bd] transition hover:underline"
                data-pt-soon
            >
                Kebijakan Privasi Data
            </a>

            <a
                href="#"
                class="text-xs font-semibold text-[#0b78bd] transition hover:underline"
                data-pt-soon
            >
                Pusat Bantuan
            </a>

        </div>

    </div>

</div>

{{-- KARTU PELAJAR (hanya untuk dicetak) --}}
<template id="tpl-kartu">
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kartu Pelajar - {{ $siswa->nama }}</title>
<style>
    @page { size: 85.6mm 54mm; margin: 0; }
    * { margin:0; padding:0; box-sizing:border-box; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    body { width:85.6mm; font-family:'Plus Jakarta Sans', Arial, sans-serif; color:#0f1b33; }
    .k { width:85.6mm; height:53.8mm; overflow:hidden; background:#fff; }
    .h { display:flex; align-items:center; gap:2.5mm; height:13mm; padding:0 4mm; background:#0a9bd6; color:#fff; }
    .h img { height:8mm; }
    .h b { display:block; font-size:8.5pt; }
    .h span { display:block; font-size:6.5pt; }
    .b { display:flex; gap:3.5mm; padding:3.5mm 4mm 0; }
    .f { width:21mm; height:28mm; flex:0 0 21mm; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:2mm; background:#cfe3f6; color:#0674a0; font-size:16pt; font-weight:700; }
    .f img { width:100%; height:100%; object-fit:cover; }
    .n { font-size:9.5pt; font-weight:800; line-height:1.2; margin-bottom:1.5mm; }
    table { border-collapse:collapse; font-size:6.5pt; line-height:1.5; }
    td { vertical-align:top; padding-right:2mm; }
    td:first-child { color:#6b7a90; white-space:nowrap; }
    .s { margin-top:2.5mm; padding:0 4mm; font-size:6pt; color:#6b7a90; }
</style>
</head>
<body>
<div class="k">
    <div class="h">
        <img src="{{ asset('images/logo-siakad.png') }}" alt="">
        <div><b>KARTU PELAJAR</b><span>SMA Negeri 1 Malang</span></div>
    </div>
    <div class="b">
        <div class="f">
            @if (filled($siswa->foto))
                <img src="{{ asset('storage/'.ltrim($siswa->foto, '/')) }}" alt="">
            @else
                {{ $siswa->inisial }}
            @endif
        </div>
        <div>
            <p class="n">{{ $siswa->nama }}</p>
            <table>
                <tr><td>NIS</td><td>{{ $siswa->nis }}</td></tr>
                <tr><td>NISN</td><td>{{ $siswa->nisn }}</td></tr>
                <tr><td>Kelas</td><td>{{ $siswa->kelas }}</td></tr>
                <tr><td>TTL</td><td>{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir?->locale('id')->translatedFormat('d M Y') }}</td></tr>
            </table>
        </div>
    </div>
    <p class="s">Berlaku Tahun Ajaran {{ $siswa->tahun_ajaran }}</p>
</div>
</body>
</html>
</template>

<script>
    (function () {
        var tombol = document.getElementById('btn-cetak-kartu');
        var tpl = document.getElementById('tpl-kartu');
        if (!tombol || !tpl) return;

        tombol.addEventListener('click', function () {
            var lama = document.getElementById('frame-kartu');
            if (lama) lama.remove();

            var frame = document.createElement('iframe');
            frame.id = 'frame-kartu';
            frame.style.cssText = 'position:fixed;width:0;height:0;border:0;';
            // onload menunggu foto dan logo selesai dimuat
            frame.onload = function () {
                frame.contentWindow.focus();
                frame.contentWindow.print();
            };
            frame.srcdoc = '<!doctype html>' + tpl.innerHTML;
            document.body.appendChild(frame);
        });
    })();
</script>

</x-layouts.admin>