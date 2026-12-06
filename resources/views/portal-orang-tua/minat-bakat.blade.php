
{{-- 
    resources/views/portal-orang-tua/minat-bakat.blade.php
    Frontend disesuaikan dengan desain Dashboard.
    Data kosong ditampilkan sebagai keterangan kosong.
--}}

@extends('layouts.app')

@section('title', 'Minat-Bakat & Karir - Portal Orang Tua')

@section('content')

@php
    // Pengamanan data agar tidak error ketika database kosong.
    $skorRiasec = (array) data_get($riasec, 'skor', []);
    $namaRiasec = (array) data_get($riasec, 'nama', []);
    $kodeRiasec = data_get($riasec, 'kode', '—');
    $maks = !empty($skorRiasec) ? max($skorRiasec) : 0;

    $daftarProdi = collect($prodi ?? []);
    $daftarKegiatan = collect($kegiatan ?? []);
    $daftarLangkah = collect($langkah ?? []);

    $tanggalRiasec = data_get($riasec, 'diperbarui');
    $penyelenggaraTes = data_get($tes, 'penyelenggara');
    $tanggalTes = data_get($tes, 'tanggal');
    $statusTes = data_get($tes, 'status');

    $namaBk = data_get($bk, 'nama');
    $tanggalBk = data_get($bk, 'tanggal');
    $statusBk = data_get($bk, 'status');
    $catatanBk = data_get($bk, 'catatan');
@endphp

<div class="space-y-5 p-7">

    {{-- Header --}}
    <x-ui.page-header
        title="Minat-Bakat & Karir"
        :subtitle="'Hasil asesmen minat, rekomendasi rumpun program studi, dan pendampingan karier untuk '.($siswa->nama ?? '—').'.'"
    />

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                {{ $siswa->fase ?? '—' }} (Kelas XI)
            </span>

            <span class="text-xs text-muted">
                Terakhir diperbarui
                {{ $tanggalRiasec?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                oleh {{ data_get($riasec, 'oleh') ?? '—' }}
            </span>
        </div>

        <a href="#"
           class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
           style="background-color: #0EA5E9;"
           onmouseover="this.style.backgroundColor='#0284C7'"
           onmouseout="this.style.backgroundColor='#0EA5E9'"
           data-pt-soon>
            <x-portal.icon name="calendar" :size="14" />
            Jadwalkan Konseling
        </a>
    </div>

    {{-- Profil RIASEC dan Status Asesmen --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Profil RIASEC --}}
        <x-ui.card>
            <div class="flex items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <h2 class="flex items-center gap-2 text-base font-semibold text-main">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>
                    Profil Minat (RIASEC)
                </h2>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                    Kode {{ $kodeRiasec }}
                </span>
            </div>

            @if ($riasec && !empty($skorRiasec))

                <div class="mt-4 rounded-xl bg-blue-50/70 p-4">
                    <span class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                        Tipe dominan
                    </span>

                    <strong class="mt-2 block text-lg font-bold text-main">
                        {{ data_get($riasec, 'judul') ?? '—' }}
                        ({{ $kodeRiasec }})
                    </strong>
                </div>

                <ul class="mt-5 space-y-4">
                    @foreach ($skorRiasec as $kode => $skor)
                        <li class="space-y-2">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                                    {{ str_contains((string) $kodeRiasec, (string) $kode) ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-muted' }}
                                    text-xs font-bold">
                                    {{ $kode }}
                                </span>

                                <span class="flex-1 text-sm font-medium text-main">
                                    {{ $namaRiasec[$kode] ?? $kode }}
                                </span>

                                <b class="text-sm font-semibold text-main">
                                    {{ $skor }}
                                </b>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full transition-all
                                    {{ str_contains((string) $kodeRiasec, (string) $kode) ? 'bg-sky-500' : 'bg-gray-300' }}"
                                     style="width: {{ min(100, max(0, (float) $skor)) }}%">
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <p class="mt-5 flex items-start gap-2 border-t border-gray-100 pt-4 text-xs leading-relaxed text-muted">
                    <x-portal.icon name="info" :size="13" />
                    Skor 0–100. Dua skor tertinggi membentuk kode minat siswa.
                </p>

            @else

                <div class="mt-4 rounded-xl bg-gray-50 p-5">
                    <span class="text-xs font-semibold uppercase tracking-wide text-muted">
                        Hasil asesmen
                    </span>

                    <strong class="mt-2 block text-base text-main">
                        Belum ada hasil tes RIASEC.
                    </strong>
                </div>

            @endif
        </x-ui.card>

        {{-- Status Asesmen --}}
        <x-ui.card>
            <div class="flex items-center gap-2 border-b border-gray-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <x-portal.icon name="headset" :size="18" />
                </span>

                <h2 class="text-base font-semibold text-main">
                    Asesmen & Bimbingan
                </h2>
            </div>

            <div class="mt-4 space-y-3">

                {{-- Tes Psikologi --}}
                <div class="flex items-start gap-3 rounded-xl border border-gray-100 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-main">
                            Tes Psikologi
                        </strong>

                        <small class="mt-1 block text-xs leading-relaxed text-muted">
                            @if ($tes)
                                {{ $penyelenggaraTes ?? '—' }}
                                ·
                                {{ $tanggalTes?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                            @else
                                Belum ada informasi tes psikologi.
                            @endif
                        </small>
                    </div>

                    <span class="shrink-0 rounded-full bg-green-50 px-2.5 py-1 text-[10px] font-semibold text-green-600">
                        {{ $statusTes ?? 'Belum tersedia' }}
                    </span>
                </div>

                {{-- Konseling BK --}}
                <div class="flex items-start gap-3 rounded-xl border border-gray-100 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-portal.icon name="headset" :size="18" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-main">
                            Konseling BK
                        </strong>

                        <small class="mt-1 block text-xs leading-relaxed text-muted">
                            @if ($bk)
                                {{ $namaBk ?? '—' }}
                                ·
                                {{ $tanggalBk?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                            @else
                                Belum ada informasi konsultasi BK.
                            @endif
                        </small>
                    </div>

                    <span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-muted">
                        {{ $statusBk ?? 'Belum tersedia' }}
                    </span>
                </div>

            </div>

            <div class="mt-4 rounded-xl bg-gray-50 p-4">
                <span class="text-xs font-semibold uppercase tracking-wide text-muted">
                    Catatan Guru BK
                </span>

                <blockquote class="mt-2 text-sm leading-relaxed text-main">
                    @if ($bk && $catatanBk)
                        “{{ $catatanBk }}”
                    @else
                        Belum ada catatan dari Guru BK.
                    @endif
                </blockquote>
            </div>
        </x-ui.card>

    </section>

    {{-- Rekomendasi Prodi --}}
    <section class="space-y-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wide text-muted">
                Rekomendasi
            </span>

            <h2 class="mt-1 text-lg font-bold text-main">
                Rumpun Program Studi
            </h2>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">

            @forelse ($daftarProdi as $p)

                <x-ui.card>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide
                            {{ $loop->first ? 'text-blue-600' : 'text-muted' }}">
                            {{ $loop->first ? 'Paling sesuai' : 'Alternatif' }}
                        </span>

                        <b class="text-lg font-bold text-blue-600">
                            {{ $p->cocok ?? '—' }}%
                        </b>
                    </div>

                    <strong class="mt-3 block text-base font-bold text-main">
                        {{ $p->rumpun ?? '—' }}
                    </strong>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-sky-500"
                             style="width: {{ min(100, max(0, (float) ($p->cocok ?? 0))) }}%">
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach (($p->prodi ?? []) as $x)
                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-muted">
                                {{ $x }}
                            </span>
                        @endforeach
                    </div>

                    @if (!empty($p->alasan))
                        <p class="mt-4 border-t border-gray-100 pt-3 text-xs leading-relaxed text-muted">
                            {{ $p->alasan }}
                        </p>
                    @endif
                </x-ui.card>

            @empty

                <div class="rounded-xl border border-gray-100 bg-white p-5 lg:col-span-3">
                    <p class="text-sm text-muted">
                        Belum ada rekomendasi program studi.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- Minat, Bakat, Prestasi dan Peta Karier --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Minat, Bakat dan Prestasi --}}
        <x-ui.card>
            <div class="flex items-center gap-2 border-b border-gray-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <x-portal.icon name="trophy" :size="18" />
                </span>

                <h2 class="text-base font-semibold text-main">
                    Minat, Bakat & Prestasi
                </h2>
            </div>

            <div class="mt-4 space-y-3">

                @forelse ($daftarKegiatan as $k)

                    @php
                        $tipe = in_array($k->tipe ?? '', ['emas', 'hijau'])
                            ? $k->tipe
                            : 'soft';

                        $warnaChip = $tipe === 'emas'
                            ? 'gold'
                            : ($tipe === 'hijau' ? 'green' : 'soft');
                    @endphp

                    <div class="flex items-start gap-3 rounded-xl border border-gray-100 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                            {{ $tipe === 'emas' ? 'bg-amber-50 text-amber-600' : '' }}
                            {{ $tipe === 'hijau' ? 'bg-green-50 text-green-600' : '' }}
                            {{ $tipe === 'soft' ? 'bg-blue-50 text-blue-600' : '' }}">
                            <x-portal.icon :name="$k->ikon ?? 'trophy'" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-main">
                                {{ $k->judul ?? '—' }}
                            </strong>

                            <small class="mt-1 block text-xs leading-relaxed text-muted">
                                {{ $k->detail ?? '—' }}
                            </small>
                        </div>

                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold
                            {{ $warnaChip === 'gold' ? 'bg-amber-50 text-amber-700' : '' }}
                            {{ $warnaChip === 'green' ? 'bg-green-50 text-green-600' : '' }}
                            {{ $warnaChip === 'soft' ? 'bg-blue-50 text-blue-600' : '' }}">
                            {{ $k->badge ?? '—' }}
                        </span>
                    </div>

                @empty

                    <div class="rounded-xl bg-gray-50 p-5">
                        <p class="text-sm text-muted">
                            Belum ada data kegiatan atau prestasi siswa.
                        </p>
                    </div>

                @endforelse

            </div>
        </x-ui.card>

        {{-- Peta Langkah Karier --}}
        <x-ui.card>
            <div class="flex items-center gap-2 border-b border-gray-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <x-portal.icon name="compass" :size="18" />
                </span>

                <h2 class="text-base font-semibold text-main">
                    Peta Langkah Karier
                </h2>
            </div>

            <ol class="mt-5 space-y-5">

                @forelse ($daftarLangkah as $l)

                    <li class="relative flex items-start gap-3">
                        <span class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full
                            {{ ($l->status ?? '') === 'berjalan' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-muted' }}">
                            <span class="h-2 w-2 rounded-full
                                {{ ($l->status ?? '') === 'berjalan' ? 'bg-blue-500' : 'bg-gray-400' }}">
                            </span>
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-main">
                                {{ $l->judul ?? '—' }}
                            </strong>

                            <small class="mt-1 block text-xs text-muted">
                                {{ $l->waktu ?? '—' }}
                            </small>
                        </div>

                        @if (($l->status ?? '') === 'berjalan')
                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-600">
                                Sedang berjalan
                            </span>
                        @endif
                    </li>

                @empty

                    <li class="rounded-xl bg-gray-50 p-4">
                        <strong class="block text-sm font-semibold text-main">
                            Belum ada data langkah karier.
                        </strong>

                        <small class="mt-1 block text-xs text-muted">
                            Informasi belum tersedia.
                        </small>
                    </li>

                @endforelse

            </ol>
        </x-ui.card>

    </section>

</div>

@endsection
