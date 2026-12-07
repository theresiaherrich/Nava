
@extends('layouts.app')

@section('title', 'Profil Siswa - Portal Orang Tua')

@section('content')

<div class="space-y-5 p-7">

    {{-- HEADER --}}
    <x-ui.page-header
        title="Profil Lengkap Siswa"
        subtitle="Informasi identitas, akademik, keluarga, dan prestasi peserta didik."
    />

    {{-- IDENTITAS SISWA --}}
    <x-ui.card class="flex flex-col gap-5">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-start">

            <div class="flex flex-col items-center gap-3 lg:w-36">
                <x-portal.avatar
                    :src="$siswa->foto"
                    :initials="$siswa->inisial"
                    class="pt-avatar--xl"
                />

                <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Aktif
                </span>
            </div>

            <div class="min-w-0 flex-1">

                <div class="flex flex-wrap items-center gap-2">

                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        {{ $siswa->status }}
                    </span>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                        <x-portal.icon name="trophy" :size="12" />
                        {{ $siswa->jalur }}
                    </span>

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-muted">
                        Angkatan {{ $siswa->angkatan }}
                    </span>

                </div>

                <h2 class="mt-3 text-2xl font-bold text-main">
                    {{ $siswa->nama }}
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Kelas {{ $siswa->kelas }} • {{ $siswa->peminatan }}
                </p>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-muted">NIS Sekolah</p>
                        <strong class="mt-1 block text-sm text-main">
                            {{ $siswa->nis }}
                        </strong>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-muted">NISN Kemendikbud</p>
                        <strong class="mt-1 block text-sm text-main">
                            {{ $siswa->nisn }}
                        </strong>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-muted">Nomor Presensi</p>
                        <strong class="mt-1 block text-sm text-main">
                            No. {{ str_pad($siswa->no_presensi, 2, '0', STR_PAD_LEFT) }}
                        </strong>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-muted">Tahun Ajaran</p>
                        <strong class="mt-1 block text-sm text-main">
                            {{ $siswa->tahun_ajaran }}
                        </strong>
                    </div>

                </div>

                <div class="mt-5 flex flex-wrap gap-2">

                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
                        style="background-color: #0EA5E9;"
                        onmouseover="this.style.backgroundColor='#0284C7'"
                        onmouseout="this.style.backgroundColor='#0EA5E9'"
                        data-pt-soon
                    >
                        <x-portal.icon name="id-card" :size="15" />
                        Cetak Kartu Pelajar Digital
                    </a>

                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                        data-pt-soon
                    >
                        <x-portal.icon name="edit" :size="15" />
                        Laporkan Perubahan Data
                    </a>

                </div>

            </div>

        </div>

    </x-ui.card>

    {{-- INFORMASI AKADEMIK DAN DATA PRIBADI --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- INFORMASI AKADEMIK --}}
        <x-ui.card>

            <header class="flex items-center gap-3 border-b border-gray-100 pb-4">

                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <x-portal.icon name="cap" :size="18" />
                </span>

                <div>
                    <h2 class="font-semibold text-main">
                        Informasi Akademik & Kelas
                    </h2>

                    <p class="text-xs text-muted">
                        Rombongan belajar resmi TP {{ $siswa->tahun_ajaran }}
                    </p>
                </div>

            </header>

            <dl class="divide-y divide-gray-100">

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="building" :size="14" />
                        Tingkat & Kelas
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->rombel_label }}
                    </dd>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="book" :size="14" />
                        Kurikulum Terapan
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->kurikulum }}
                    </dd>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="door" :size="14" />
                        Ruang Pembelajaran
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->ruang }}
                    </dd>
                </div>

            </dl>

            {{-- WALI KELAS --}}
            <div class="mt-4 rounded-lg bg-gray-50 p-4">

                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                    <p class="text-xs font-semibold text-muted">
                        Wali Kelas Terdaftar
                    </p>

                    @if ($siswa->wali_kelas->tersedia)
                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                            Tersedia di Jam Kerja
                        </span>
                    @endif

                </div>

                <div class="flex flex-wrap items-center gap-3">

                <x-portal.avatar
                    :src="$siswa->wali_kelas->foto"
                    :initials="$siswa->wali_kelas->inisial"
                    class="pt-avatar--md pt-avatar--blue"
                />

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm text-main">
                            {{ $siswa->wali_kelas->nama }}
                        </strong>

                        <span class="text-xs text-muted">
                            NIP: {{ $siswa->wali_kelas->nip }}
                        </span>
                    </div>

                    <a
                        href="#"
                        class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-white transition"
                        style="background-color: #0EA5E9;"
                        onmouseover="this.style.backgroundColor='#0284C7'"
                        onmouseout="this.style.backgroundColor='#0EA5E9'"
                        data-pt-soon
                    >
                        <x-portal.icon name="message" :size="14" />
                        Hubungi
                    </a>

                </div>

            </div>

        </x-ui.card>

        {{-- DATA PRIBADI --}}
        <x-ui.card>

            <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">

                <div class="flex items-center gap-3">

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="id-card" :size="18" />
                    </span>

                    <div>
                        <h2 class="font-semibold text-main">
                            Data Pribadi & Domisili
                        </h2>

                        <p class="text-xs text-muted">
                            Informasi identitas sipil peserta didik
                        </p>
                    </div>

                </div>

                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-muted">
                    KK Kota Malang
                </span>

            </header>

            <dl class="divide-y divide-gray-100">

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="calendar" :size="14" />
                        Tempat, Tanggal Lahir
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->tempat_lahir }},
                        {{ $siswa->tanggal_lahir?->locale('id')->translatedFormat('d F Y') }}
                        ({{ $siswa->umur }} Thn)
                    </dd>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="users" :size="14" />
                        Jenis Kelamin
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->jenis_kelamin }}
                    </dd>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                    <dt class="flex items-center gap-2 text-sm text-muted">
                        <x-portal.icon name="building" :size="14" />
                        Agama
                    </dt>

                    <dd class="text-sm font-semibold text-main">
                        {{ $siswa->agama }}
                    </dd>
                </div>

            </dl>

            {{-- ALAMAT --}}
            <div class="mt-4 rounded-lg bg-gray-50 p-4">

                <p class="flex items-center gap-2 text-xs font-semibold text-muted">
                    <x-portal.icon name="pin" :size="13" />
                    Alamat Domisili Terdata
                </p>

                <p class="mt-3 text-sm leading-relaxed text-main">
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
                        class="inline-flex items-center gap-1 text-xs font-semibold text-link transition hover:underline"
                    >
                        Lihat Titik Peta
                        <x-portal.icon name="arrow" :size="12" />
                    </a>

                </div>

            </div>

        </x-ui.card>

    </section>

    {{-- WALI MURID DAN PRESTASI --}}
    <section class="grid gap-3 lg:grid-cols-2">

        {{-- WALI MURID --}}
        <x-ui.card>

            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-4">

                <div class="flex items-center gap-3">

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="users" :size="18" />
                    </span>

                    <div>
                        <h2 class="font-semibold text-main">
                            Wali Murid Terhubung
                        </h2>

                        <p class="text-xs text-muted">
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

                    <div class="flex items-center gap-3 rounded-lg border border-gray-100 p-3">

                    <x-portal.avatar
                        :src="$w->foto"
                        :initials="$w->inisial"
                        class="pt-avatar--md {{ $w->utama ? 'pt-avatar--blue' : 'pt-avatar--slate' }}"
                    />

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">
                                <strong class="text-sm text-main">
                                    {{ $w->nama }}
                                </strong>

                                <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-muted">
                                    {{ $w->hubungan }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-muted">
                                {{ $w->keterangan }}
                            </p>

                        </div>

                        @if ($w->utama)
                            <span class="text-blue-500">
                                <x-portal.icon name="check" :size="20" />
                            </span>
                        @endif

                    </div>

                    @if ($w->wa)

                        <div class="flex flex-wrap items-center gap-3 rounded-lg bg-gray-50 p-3">

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <x-portal.icon name="message" :size="18" />
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-muted">
                                    Nomor WhatsApp Siaga Notifikasi
                                </p>

                                <strong class="mt-1 block text-sm text-main">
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

            <p class="mt-4 flex items-start gap-2 text-xs leading-relaxed text-muted">
                <x-portal.icon name="info" :size="13" />
                Data keluarga diverifikasi oleh Subbag Kesiswaan dan Bimbingan Konseling (BK).
            </p>

        </x-ui.card>

        {{-- MINAT BAKAT DAN PRESTASI --}}
        <x-ui.card>

            <header class="flex items-center gap-3 border-b border-gray-100 pb-4">

                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <x-portal.icon name="trophy" :size="18" />
                </span>

                <div>
                    <h2 class="font-semibold text-main">
                        Minat, Bakat & Prestasi
                    </h2>

                    <p class="text-xs text-muted">
                        Ekstrakurikuler dan catatan pencapaian siswa
                    </p>
                </div>

            </header>

            <div class="space-y-3 pt-4">

                @foreach ($kegiatan as $k)

                    <div class="flex flex-wrap items-center gap-3 rounded-lg border border-gray-100 p-3">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <x-portal.icon :name="$k->ikon" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm text-main">
                                {{ $k->judul }}
                            </strong>

                            <p class="mt-1 text-xs text-muted">
                                {{ $k->detail }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $k->tipe === 'emas'
                                ? 'bg-amber-50 text-amber-700'
                                : ($k->tipe === 'hijau'
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-gray-100 text-muted') }}">
                            {{ $k->badge }}
                        </span>

                    </div>

                @endforeach

            </div>

        </x-ui.card>

    </section>

    {{-- PRIVASI --}}
    <x-ui.card class="flex flex-col gap-3 sm:flex-row sm:items-center">

        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <x-portal.icon name="shield" :size="18" />
        </span>

        <p class="flex-1 text-xs leading-relaxed text-muted">
            Halaman ini dilindungi oleh Protokol Privasi Portal SMAN 1 Malang.
            Hanya wali murid sah yang berhak mengakses berkas digital ini.
        </p>

        <div class="flex flex-wrap gap-4">

            <a
                href="#"
                class="text-xs font-semibold text-link transition hover:underline"
                data-pt-soon
            >
                Kebijakan Privasi Data
            </a>

            <a
                href="#"
                class="text-xs font-semibold text-link transition hover:underline"
                data-pt-soon
            >
                Pusat Bantuan
            </a>

        </div>

    </x-ui.card>

    {{-- SINKRONISASI --}}
    <div class="flex items-center justify-end gap-2 text-xs text-muted">
        <x-portal.icon name="sync" :size="14" />
        Sinkronisasi:
        {{ $sinkronisasi->locale('id')->translatedFormat('d M Y, H.i') }} WIB
    </div>

</div>

@endsection
