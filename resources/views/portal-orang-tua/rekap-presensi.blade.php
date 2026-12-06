
{{--
    resources/views/portal-orang-tua/rekap-presensi.blade.php
    Variabel dari RekapPresensiController@index:
    $siswa, $ortu, $ringkasan, $sinkronisasi, $bulan (Carbon), $bulanPrev, $bulanNext, $bisaMaju,
    $minggu (array minggu -> 7 sel), $log (tanggal -> detail), $terpilih (Y-m-d), $labelStatus
--}}

@extends('layouts.app')

@section('title', 'Rekap Presensi - Portal Orang Tua')

@section('content')
@php
    $detail = $log[$terpilih] ?? null;
    $hariNama = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
@endphp

<div class="space-y-5 p-7">

    {{-- Header --}}
    <x-ui.page-header
        title="Presensi Siswa"
        :subtitle="'Monitoring catatan kehadiran harian, ketepatan waktu, dan rekapitulasi presensi real-time '.$siswa->nama.' ('.str_replace(' - ', ' ', $siswa->kelas).').'"
    />

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                Sistem presensi RFID terintegrasi
            </span>
            <span class="inline-flex items-center gap-2 text-xs text-muted">
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                Sinkronisasi pukul {{ $sinkronisasi->format('H:i') }} WIB
            </span>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3 rounded-xl border border-gray-100 bg-white px-3 py-2">
                <x-portal.avatar :initials="$siswa->inisial" class="pt-avatar--sm pt-avatar--soft" />
                <div>
                    <p class="text-sm font-semibold text-main">{{ $siswa->nama_pendek }}</p>
                    <p class="text-xs text-muted">
                        NISN: {{ $siswa->nisn }} • No. Absen:
                        {{ str_pad($siswa->no_presensi, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
            </div>

            <a href="{{ route('portal.presensi.unduh') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
               style="background-color: #0EA5E9;"
               onmouseover="this.style.backgroundColor='#0284C7'"
               onmouseout="this.style.backgroundColor='#0EA5E9'">
                <x-portal.icon name="download" :size="14" />
                Unduh Rekap (PDF)
            </a>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Total Hadir</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                    <x-portal.icon name="check" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <p class="text-3xl font-bold text-main">
                    {{ $ringkasan->hadir }}
                    <span class="text-sm font-medium text-muted">Hari</span>
                </p>
                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                    {{ number_format($ringkasan->persen_hadir, 1) }}%
                </span>
            </div>

            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 border-t border-gray-100 pt-3 text-xs text-muted">
                <span>Tepat Waktu: <b class="text-main">{{ $ringkasan->tepat_waktu }}</b></span>
                <span>Toleransi: <b class="text-main">{{ $ringkasan->toleransi }}</b></span>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Sakit (Kondisi Medis)</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-500">
                    <x-portal.icon name="medkit" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <p class="text-3xl font-bold text-main">
                    {{ $ringkasan->sakit }}
                    <span class="text-sm font-medium text-muted">Hari</span>
                </p>
                <span class="text-sm font-semibold text-muted">{{ $ringkasan->persen_sakit }}%</span>
            </div>

            <div class="mt-4 border-t border-gray-100 pt-3 text-xs text-muted">
                <x-portal.icon name="check" :size="13" />
                {{ $ringkasan->ket_sakit }}
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Izin Kedinasan / Lomba</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-portal.icon name="cal-check" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <p class="text-3xl font-bold text-main">
                    {{ $ringkasan->izin }}
                    <span class="text-sm font-medium text-muted">Hari</span>
                </p>
                <span class="text-sm font-semibold text-muted">{{ $ringkasan->persen_izin }}%</span>
            </div>

            <div class="mt-4 border-t border-gray-100 pt-3 text-xs text-muted">
                <x-portal.icon name="trophy" :size="13" />
                {{ $ringkasan->ket_izin }}
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-muted">Tanpa Keterangan (Alpha)</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                    <x-portal.icon name="shield" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <p class="text-3xl font-bold text-main">
                    {{ $ringkasan->alpha }}
                    <span class="text-sm font-medium text-muted">Hari</span>
                </p>

                @if ($ringkasan->alpha === 0)
                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-600">
                        Nihil
                    </span>
                @endif
            </div>

            <div class="mt-4 border-t border-gray-100 pt-3 text-xs text-muted">
                <x-portal.icon name="check" :size="13" />
                {{ $ringkasan->alpha === 0 ? 'Disiplin Terjaga Baik' : 'Perlu perhatian wali murid' }}
            </div>
        </x-ui.card>

    </section>

    {{-- Kalender dan Detail Log --}}
    <section class="grid gap-5 xl:grid-cols-3">

        {{-- Kalender Kehadiran --}}
        <div class="xl:col-span-2">
            <x-ui.card>
                <div class="flex flex-col gap-4 border-b border-gray-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <x-portal.icon name="calendar" :size="20" />
                        </span>
                        <div>
                            <h2 class="text-base font-semibold text-main">Kalender Kehadiran</h2>
                            <p class="mt-1 text-xs text-muted">
                                Klik salah satu tanggal untuk memuat rincian inspeksi log.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-100 px-3 py-2">
                        <a href="{{ route('portal.presensi', ['bulan' => $bulanPrev]) }}"
                           aria-label="Bulan sebelumnya"
                           class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:bg-gray-100 hover:text-main">
                            <x-portal.icon name="chev-left" :size="14" />
                        </a>

                        <span class="min-w-24 text-center text-sm font-semibold text-main">
                            {{ $bulan->locale('id')->translatedFormat('F Y') }}
                        </span>

                        @if ($bisaMaju)
                            <a href="{{ route('portal.presensi', ['bulan' => $bulanNext]) }}"
                               aria-label="Bulan berikutnya"
                               class="flex h-7 w-7 items-center justify-center rounded-md text-muted transition hover:bg-gray-100 hover:text-main">
                                <x-portal.icon name="chev-right" :size="14" />
                            </a>
                        @else
                            <span class="flex h-7 w-7 items-center justify-center text-gray-300"
                                  aria-hidden="true">
                                <x-portal.icon name="chev-right" :size="14" />
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <div class="min-w-[420px]">
                        <div class="grid grid-cols-7 gap-2" role="grid"
                             aria-label="Kalender kehadiran {{ $bulan->locale('id')->translatedFormat('F Y') }}">

                            @foreach ($hariNama as $i => $h)
                                <div class="py-2 text-center text-xs font-semibold {{ $i === 6 ? 'text-red-500' : 'text-muted' }}">
                                    {{ $h }}
                                </div>
                            @endforeach

                            @foreach ($minggu as $pekan)
                                @foreach ($pekan as $sel)
                                    @if (! $sel->dalam_bulan)
                                        <div class="flex min-h-12 items-center justify-center rounded-lg bg-gray-50/60">
                                            <span class="text-xs text-gray-300">{{ $sel->hari }}</span>
                                        </div>
                                    @else
                                        <button type="button"
                                                class="relative flex min-h-12 flex-col items-center justify-center gap-1 rounded-lg border text-sm font-medium transition
                                                {{ $sel->tanggal === $terpilih ? 'border-blue-500 bg-blue-50 text-blue-700 ring-1 ring-blue-200' : 'border-gray-100 bg-white text-main hover:border-blue-200 hover:bg-blue-50/50' }}
                                                {{ $sel->status === 'hadir' ? ' ' : '' }}
                                                {{ $sel->status === 'sakit' ? ' ' : '' }}
                                                {{ $sel->status === 'izin' ? ' ' : '' }}
                                                {{ $sel->status === 'alpha' ? ' ' : '' }}
                                                {{ $sel->libur ? 'bg-gray-50 text-muted' : '' }}"
                                                data-date="{{ $sel->tanggal }}"
                                                @if ($sel->libur || $sel->status === 'belum') disabled @endif
                                                aria-label="{{ $sel->hari }} {{ $bulan->locale('id')->translatedFormat('F') }}: {{ $labelStatus[$sel->status] ?? '' }}">

                                            <span>{{ $sel->hari }}</span>

                                            @if ($sel->libur)
                                                <span class="text-[9px] font-medium text-muted">Libur</span>
                                            @elseif ($sel->status !== 'belum')
                                                <span class="h-1.5 w-1.5 rounded-full
                                                    {{ $sel->status === 'hadir' ? 'bg-green-500' : '' }}
                                                    {{ $sel->status === 'toleransi' ? 'bg-amber-500' : '' }}
                                                    {{ $sel->status === 'izin' ? 'bg-blue-500' : '' }}
                                                    {{ $sel->status === 'sakit' ? 'bg-orange-500' : '' }}
                                                    {{ $sel->status === 'alpha' ? 'bg-red-500' : '' }}">
                                                </span>
                                            @endif
                                        </button>
                                    @endif
                                @endforeach
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- Legenda --}}
                <div class="mt-5 flex flex-wrap gap-x-5 gap-y-3 border-t border-gray-100 pt-4">
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <i class="h-2 w-2 rounded-full bg-green-500"></i>
                        Hadir Tepat Waktu
                    </span>
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <i class="h-2 w-2 rounded-full bg-amber-500"></i>
                        Terlambat Toleransi
                    </span>
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <i class="h-2 w-2 rounded-full bg-blue-500"></i>
                        Izin
                    </span>
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <i class="h-2 w-2 rounded-full bg-orange-500"></i>
                        Sakit
                    </span>
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <i class="h-2 w-2 rounded-full bg-red-500"></i>
                        Alpha
                    </span>
                </div>

                <p class="mt-4 text-xs text-muted">
                    Gerbang ditutup pukul 06.55 WIB
                </p>
            </x-ui.card>
        </div>

        {{-- Detail Log RFID --}}
        <aside id="pt-log">
            <x-ui.card>
                <div class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <h2 class="flex items-center gap-2 text-base font-semibold text-main">
                        <x-portal.icon name="radio" :size="18" />
                        Detail Log RFID
                    </h2>

                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600"
                          data-log="status">
                        {{ $labelStatus[$detail['status'] ?? 'belum'] ?? '-' }}
                    </span>
                </div>

                <div class="mt-4 rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-medium text-muted">Tanggal Terpilih:</p>
                    <strong class="mt-1 block text-sm text-main" data-log="tanggal">
                        {{ $detail['tanggal_label'] ?? '-' }}
                    </strong>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-gray-100 p-3">
                        <p class="flex items-center gap-1 text-xs text-muted">
                            <x-portal.icon name="arrow" :size="11" />
                            Masuk
                        </p>
                        <strong class="mt-2 block text-base text-main" data-log="masuk">
                            {{ ($detail['masuk'] ?? null) ? $detail['masuk'] . ' WIB' : '-' }}
                        </strong>
                        <em class="mt-1 block text-[10px] not-italic text-muted">Batas masuk 06.55</em>
                    </div>

                    <div class="rounded-xl border border-gray-100 p-3">
                        <p class="flex items-center gap-1 text-xs text-muted">
                            <x-portal.icon name="door" :size="11" />
                            Kepulangan
                        </p>
                        <strong class="mt-2 block text-base text-main" data-log="pulang">
                            {{ ($detail['pulang'] ?? null) ? $detail['pulang'] . ' WIB' : '-' }}
                        </strong>
                        <em class="mt-1 block text-[10px] not-italic text-muted">Sesuai jadwal KBM</em>
                    </div>
                </div>

                <dl class="mt-4 divide-y divide-gray-100">
                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="flex items-center gap-2 text-xs text-muted">
                            <x-portal.icon name="door" :size="14" />
                            Titik Gerbang:
                        </dt>
                        <dd class="text-right text-xs font-semibold text-main" data-log="gerbang">
                            {{ $detail['gerbang'] ?? '-' }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="flex items-center gap-2 text-xs text-muted">
                            <x-portal.icon name="thermo" :size="14" />
                            Sensor Suhu:
                        </dt>
                        <dd class="text-right text-xs font-semibold text-main" data-log="suhu">
                            {{ $detail['suhu'] ?? '-' }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="flex items-center gap-2 text-xs text-muted">
                            <x-portal.icon name="radio" :size="14" />
                            Metode Autentikasi:
                        </dt>
                        <dd class="text-right text-xs font-semibold text-main" data-log="metode">
                            {{ $detail['metode'] ?? '-' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-2 rounded-xl bg-blue-50/70 p-4">
                    <span class="text-xs font-semibold text-blue-700">
                        Catatan aktivitas / guru piket
                    </span>
                    <p class="mt-2 text-sm leading-relaxed text-main" data-log="catatan">
                        {{ ($detail['catatan'] ?? null) ?: ($detail['keterangan'] ?? '-') }}
                    </p>
                </div>

                <div class="mt-4 flex flex-col gap-3 border-t border-gray-100 pt-4">
                    <span class="flex items-center gap-2 text-xs text-muted">
                        <x-portal.icon name="shield" :size="13" />
                        Terverifikasi Kesiswaan
                    </span>

                    <a href="#"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                       data-pt-soon>
                        Kirim Catatan Guru
                    </a>
                </div>
            </x-ui.card>
        </aside>

    </section>

</div>

{{-- Data log untuk JS (klik tanggal tanpa reload) --}}
<script type="application/json" id="pt-log-data">@json(['log' => $log, 'label' => $labelStatus])</script>

@endsection
