{{--
    resources/views/portal-orang-tua/minat-bakat.blade.php
    Gaya disamakan dengan dashboard admin (<x-layouts.admin>).
    Data kosong ditampilkan sebagai keterangan kosong.
--}}

<x-layouts.admin title="Minat-Bakat & Karir - Portal Orang Tua">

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

    // Token gaya (samakan dengan dashboard admin; ubah di sini bila perlu)
    $card       = 'bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200';
    $eyebrow    = 'text-[11px] font-semibold uppercase tracking-wider text-slate-500';
    $label      = 'text-sm font-medium text-slate-500';
    $box        = 'rounded-xl bg-slate-50 p-4 outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200';
    $item       = 'flex items-start gap-3 rounded-lg border border-slate-200 p-4';
    $cardHead   = 'flex items-center justify-between gap-3 border-b border-slate-100 pb-4';
    $btnPrimary = 'inline-flex items-center justify-center gap-2 rounded-lg bg-[#089BD5] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#0b78bd]';
@endphp

<div class="max-w-6xl mx-auto py-3 space-y-5 font-['Plus_Jakarta_Sans']">

    {{-- Header --}}
    <div>
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · PORTAL ORANG TUA
        </div>
        <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">
            Minat-Bakat &amp; Karir
        </h1>
        <p class="text-slate-500 text-xs mt-1.5">
            {{ 'Hasil asesmen minat, rekomendasi rumpun program studi, dan pendampingan karier untuk '.($siswa->nama ?? '—').'.' }}
        </p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
                {{ $siswa->fase ?? '—' }} (Kelas XI)
            </span>

            <span class="text-xs text-slate-500">
                Terakhir diperbarui
                {{ $tanggalRiasec?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                oleh {{ data_get($riasec, 'oleh') ?? '—' }}
            </span>
        </div>

        <!-- <a href="#" class="{{ $btnPrimary }}" data-pt-soon>
            <x-portal.icon name="calendar" :size="14" />
            Jadwalkan Konseling
        </a> -->
    </div>

    {{-- Profil RIASEC dan Status Asesmen --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Profil RIASEC --}}
        <div class="{{ $card }}">
            <div class="{{ $cardHead }}">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#0b78bd]">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>
                    Profil Minat (RIASEC)
                </h2>

                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-[#0b78bd]">
                    Kode {{ $kodeRiasec }}
                </span>
            </div>

            @if ($riasec && !empty($skorRiasec))

                <div class="mt-4 rounded-lg border border-indigo-100 bg-indigo-50 p-4">
                    <span class="{{ $eyebrow }} text-[#0b78bd]">
                        Tipe dominan
                    </span>

                    <strong class="mt-2 block text-lg font-bold text-slate-900">
                        {{ data_get($riasec, 'judul') ?? '—' }}
                        ({{ $kodeRiasec }})
                    </strong>
                </div>

                <ul class="mt-5 space-y-4">
                    @foreach ($skorRiasec as $kode => $skor)
                        <li class="space-y-2">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                                    {{ str_contains((string) $kodeRiasec, (string) $kode) ? 'bg-indigo-100 text-[#0b78bd]' : 'bg-slate-100 text-slate-500' }}
                                    text-xs font-bold">
                                    {{ $kode }}
                                </span>

                                <span class="flex-1 text-sm font-medium text-slate-900">
                                    {{ $namaRiasec[$kode] ?? $kode }}
                                </span>

                                <b class="text-sm font-semibold text-slate-900">
                                    {{ $skor }}
                                </b>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full transition-all
                                    {{ str_contains((string) $kodeRiasec, (string) $kode) ? 'bg-[#089BD5]' : 'bg-slate-300' }}"
                                     style="width: {{ min(100, max(0, (float) $skor)) }}%">
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <p class="mt-5 flex items-start gap-2 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-500">
                    <x-portal.icon name="info" :size="13" />
                    Skor 0–100. Dua skor tertinggi membentuk kode minat siswa.
                </p>

            @else

                <div class="{{ $box }} mt-4">
                    <span class="{{ $eyebrow }}">
                        Hasil asesmen
                    </span>

                    <strong class="mt-2 block text-base text-slate-900">
                        Belum ada hasil tes RIASEC.
                    </strong>
                </div>

            @endif
        </div>

        {{-- Status Asesmen --}}
        <div class="{{ $card }}">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#0b78bd]">
                    <x-portal.icon name="headset" :size="18" />
                </span>

                <h2 class="text-sm font-semibold text-slate-800">
                    Asesmen &amp; Bimbingan
                </h2>
            </div>

            <div class="mt-4 space-y-3">

                {{-- Tes Psikologi --}}
                <div class="{{ $item }}">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-[#0b78bd]">
                        <x-portal.icon name="bulb" :size="18" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-slate-900">
                            Tes Psikologi
                        </strong>

                        <small class="mt-1 block text-xs leading-relaxed text-slate-500">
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
                <div class="{{ $item }}">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-[#0b78bd]">
                        <x-portal.icon name="headset" :size="18" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <strong class="block text-sm font-semibold text-slate-900">
                            Konseling BK
                        </strong>

                        <small class="mt-1 block text-xs leading-relaxed text-slate-500">
                            @if ($bk)
                                {{ $namaBk ?? '—' }}
                                ·
                                {{ $tanggalBk?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                            @else
                                Belum ada informasi konsultasi BK.
                            @endif
                        </small>
                    </div>

                    <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">
                        {{ $statusBk ?? 'Belum tersedia' }}
                    </span>
                </div>

            </div>

            <div class="{{ $box }} mt-4">
                <span class="{{ $eyebrow }}">
                    Catatan Guru BK
                </span>

                <blockquote class="mt-2 text-sm leading-relaxed text-slate-700">
                    @if ($bk && $catatanBk)
                        “{{ $catatanBk }}”
                    @else
                        Belum ada catatan dari Guru BK.
                    @endif
                </blockquote>
            </div>
        </div>

    </section>

    {{-- Rekomendasi Prodi --}}
    <section class="space-y-4">
        <div>
            <span class="{{ $eyebrow }}">
                Rekomendasi
            </span>

            <h2 class="mt-1 text-lg font-bold text-slate-900">
                Rumpun Program Studi
            </h2>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">

            @forelse ($daftarProdi as $p)

                <div class="{{ $card }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider
                            {{ $loop->first ? 'text-[#0b78bd]' : 'text-slate-500' }}">
                            {{ $loop->first ? 'Paling sesuai' : 'Alternatif' }}
                        </span>

                        <b class="text-lg font-bold text-[#0b78bd]">
                            {{ $p->cocok ?? '—' }}%
                        </b>
                    </div>

                    <strong class="mt-3 block text-base font-bold text-slate-900">
                        {{ $p->rumpun ?? '—' }}
                    </strong>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-[#089BD5]"
                             style="width: {{ min(100, max(0, (float) ($p->cocok ?? 0))) }}%">
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach (($p->prodi ?? []) as $x)
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                {{ $x }}
                            </span>
                        @endforeach
                    </div>

                    @if (!empty($p->alasan))
                        <p class="mt-4 border-t border-slate-100 pt-3 text-xs leading-relaxed text-slate-500">
                            {{ $p->alasan }}
                        </p>
                    @endif
                </div>

            @empty

                <div class="{{ $card }} lg:col-span-3">
                    <p class="text-sm text-slate-500">
                        Belum ada rekomendasi program studi.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- Minat, Bakat, Prestasi dan Peta Karier --}}
    <section class="grid gap-5 lg:grid-cols-2">

        {{-- Minat, Bakat dan Prestasi --}}
        <div class="{{ $card }}">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <x-portal.icon name="trophy" :size="18" />
                </span>

                <h2 class="text-sm font-semibold text-slate-800">
                    Minat, Bakat &amp; Prestasi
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

                    <div class="{{ $item }}">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                            {{ $tipe === 'emas' ? 'bg-amber-50 text-amber-600' : '' }}
                            {{ $tipe === 'hijau' ? 'bg-green-50 text-green-600' : '' }}
                            {{ $tipe === 'soft' ? 'bg-indigo-50 text-[#0b78bd]' : '' }}">
                            <x-portal.icon :name="$k->ikon ?? 'trophy'" :size="18" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-slate-900">
                                {{ $k->judul ?? '—' }}
                            </strong>

                            <small class="mt-1 block text-xs leading-relaxed text-slate-500">
                                {{ $k->detail ?? '—' }}
                            </small>
                        </div>

                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold
                            {{ $warnaChip === 'gold' ? 'bg-amber-50 text-amber-700' : '' }}
                            {{ $warnaChip === 'green' ? 'bg-green-50 text-green-600' : '' }}
                            {{ $warnaChip === 'soft' ? 'bg-indigo-50 text-[#0b78bd]' : '' }}">
                            {{ $k->badge ?? '—' }}
                        </span>
                    </div>

                @empty

                    <div class="{{ $box }}">
                        <p class="text-sm text-slate-500">
                            Belum ada data kegiatan atau prestasi siswa.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

        {{-- Peta Langkah Karier --}}
        <div class="{{ $card }}">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-[#0b78bd]">
                    <x-portal.icon name="compass" :size="18" />
                </span>

                <h2 class="text-sm font-semibold text-slate-800">
                    Peta Langkah Karier
                </h2>
            </div>

            <ol class="mt-5 space-y-5">

                @forelse ($daftarLangkah as $l)

                    <li class="relative flex items-start gap-3">
                        <span class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full
                            {{ ($l->status ?? '') === 'berjalan' ? 'bg-indigo-100 text-[#0b78bd]' : 'bg-slate-100 text-slate-500' }}">
                            <span class="h-2 w-2 rounded-full
                                {{ ($l->status ?? '') === 'berjalan' ? 'bg-[#089BD5]' : 'bg-slate-400' }}">
                            </span>
                        </span>

                        <div class="min-w-0 flex-1">
                            <strong class="block text-sm font-semibold text-slate-900">
                                {{ $l->judul ?? '—' }}
                            </strong>

                            <small class="mt-1 block text-xs text-slate-500">
                                {{ $l->waktu ?? '—' }}
                            </small>
                        </div>

                        @if (($l->status ?? '') === 'berjalan')
                            <span class="shrink-0 rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-semibold text-[#0b78bd]">
                                Sedang berjalan
                            </span>
                        @endif
                    </li>

                @empty

                    <li class="{{ $box }}">
                        <strong class="block text-sm font-semibold text-slate-900">
                            Belum ada data langkah karier.
                        </strong>

                        <small class="mt-1 block text-xs text-slate-500">
                            Informasi belum tersedia.
                        </small>
                    </li>

                @endforelse

            </ol>
        </div>

    </section>

</div>

</x-layouts.admin>