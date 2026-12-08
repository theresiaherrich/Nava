{{--
    resources/views/portal-orang-tua/rekap-presensi.blade.php
    Variabel dari RekapPresensiController@index:
    $siswa, $ortu, $ringkasan, $sinkronisasi, $bulan (Carbon), $bulanPrev, $bulanNext, $bisaMaju,
    $minggu (array minggu -> 7 sel), $terpilih (Y-m-d), $labelStatus
--}}

<x-layouts.admin title="Rekap Presensi - Portal Orang Tua">
@php
    $hariNama = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
@endphp

<style>
    .rp-siswa { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:12px; background:#fff; border:1px solid #e2e8f0; box-shadow:0 3px 12px rgba(32,48,75,.04); }
    .rp-foto { width:48px; height:48px; flex:0 0 48px; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:12px; background:#cfe3f6; color:#0b78bd; font-weight:700; }
    .rp-foto img { width:48px; height:48px; object-fit:cover; }
</style>

<div class="max-w-6xl mx-auto py-3 space-y-5 font-['Plus_Jakarta_Sans']">

    {{-- Header --}}
    <div>
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · PORTAL ORANG TUA
        </div>
        <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">
            Presensi Siswa
        </h1>
        <p class="text-slate-500 text-xs mt-1.5">
            Monitoring catatan kehadiran harian, ketepatan waktu, dan rekapitulasi presensi real-time {{ $siswa->nama }} ({{ str_replace(' - ', ' ', $siswa->kelas) }}).
        </p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 text-xs text-slate-500">
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                Sinkronisasi pukul {{ $sinkronisasi->format('H:i') }} WIB
            </span>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="rp-siswa">
                <div class="rp-foto">
                    @if (filled($siswa->foto ?? null))
                        <img src="{{ asset('storage/'.ltrim($siswa->foto, '/')) }}" alt="Foto {{ $siswa->nama }}" width="48" height="48">
                    @else
                        {{ $siswa->inisial }}
                    @endif
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $siswa->nama_pendek }}</p>
                    <p class="text-xs text-slate-500">
                        NISN: {{ $siswa->nisn }} • No. Absen:
                        {{ str_pad($siswa->no_presensi, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
            </div>

            <a href="{{ route('portal.presensi.unduh') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
               style="background-color: #089BD5;"
               onmouseover="this.style.backgroundColor='#0b78bd'"
               onmouseout="this.style.backgroundColor='#089BD5'">
                <x-portal.icon name="download" :size="14" />
                Unduh Rekap (PDF)
            </a>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Hadir</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 text-[#089BD5]">
                    <x-portal.icon name="check" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <p class="text-3xl font-bold text-slate-900">
                    {{ $ringkasan->hadir }}
                    <span class="text-sm font-medium text-slate-500">Hari</span>
                </p>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-[#089BD5]">
                    {{ number_format($ringkasan->persen_hadir, 1) }}%
                </span>
            </div>

            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 border-t border-slate-200 pt-3 text-xs text-slate-500">
                <span>Tepat Waktu: <b class="text-slate-900">{{ $ringkasan->tepat_waktu }}</b></span>
                <span>Toleransi: <b class="text-slate-900">{{ $ringkasan->toleransi }}</b></span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Sakit (Kondisi Medis)</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-500">
                    <x-portal.icon name="medkit" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <p class="text-3xl font-bold text-slate-900">
                    {{ $ringkasan->sakit }}
                    <span class="text-sm font-medium text-slate-500">Hari</span>
                </p>
                <span class="text-sm font-semibold text-slate-500">{{ $ringkasan->persen_sakit }}%</span>
            </div>

            <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                <x-portal.icon name="check" :size="13" />
                {{ $ringkasan->ket_sakit }}
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Izin Kedinasan / Lomba</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-portal.icon name="cal-check" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <p class="text-3xl font-bold text-slate-900">
                    {{ $ringkasan->izin }}
                    <span class="text-sm font-medium text-slate-500">Hari</span>
                </p>
                <span class="text-sm font-semibold text-slate-500">{{ $ringkasan->persen_izin }}%</span>
            </div>

            <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                <x-portal.icon name="trophy" :size="13" />
                {{ $ringkasan->ket_izin }}
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Tanpa Keterangan (Alpha)</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                    <x-portal.icon name="shield" :size="16" />
                </span>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <p class="text-3xl font-bold text-slate-900">
                    {{ $ringkasan->alpha }}
                    <span class="text-sm font-medium text-slate-500">Hari</span>
                </p>

                @if ($ringkasan->alpha === 0)
                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-600">
                        Nihil
                    </span>
                @endif
            </div>

            <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                <x-portal.icon name="check" :size="13" />
                {{ $ringkasan->alpha === 0 ? 'Disiplin Terjaga Baik' : 'Perlu perhatian wali murid' }}
            </div>
        </div>

    </section>

    {{-- Kalender --}}
    <section>

        {{-- Kalender Kehadiran --}}
        <div>
            <div class="bg-white rounded-xl p-5 shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                <div class="flex flex-col gap-4 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-[#089BD5]">
                            <x-portal.icon name="calendar" :size="20" />
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-800">Kalender Kehadiran</h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Rekap status kehadiran per tanggal.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3 py-2">
                        <a href="{{ route('portal.presensi', ['bulan' => $bulanPrev]) }}"
                           aria-label="Bulan sebelumnya"
                           class="flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                            <x-portal.icon name="chev-left" :size="14" />
                        </a>

                        <span class="min-w-24 text-center text-sm font-semibold text-slate-900">
                            {{ $bulan->locale('id')->translatedFormat('F Y') }}
                        </span>

                        @if ($bisaMaju)
                            <a href="{{ route('portal.presensi', ['bulan' => $bulanNext]) }}"
                               aria-label="Bulan berikutnya"
                               class="flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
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
                                <div class="py-2 text-center text-xs font-semibold {{ $i === 6 ? 'text-red-500' : 'text-slate-500' }}">
                                    {{ $h }}
                                </div>
                            @endforeach

                            @foreach ($minggu as $pekan)
                                @foreach ($pekan as $sel)
                                    @if (! $sel->dalam_bulan)
                                        <div class="flex min-h-12 items-center justify-center rounded-lg bg-slate-50/60">
                                            <span class="text-xs text-gray-300">{{ $sel->hari }}</span>
                                        </div>
                                    @else
                                        <div class="relative flex min-h-12 flex-col items-center justify-center gap-1 rounded-lg border text-sm font-medium
                                                {{ $sel->tanggal === $terpilih ? 'border-[#089BD5] bg-indigo-50 text-[#0b78bd] ring-1 ring-indigo-100' : 'border-slate-200 bg-white text-slate-900' }}
                                                {{ $sel->libur ? 'bg-slate-50 text-slate-500' : '' }}"
                                             title="{{ $sel->hari }} {{ $bulan->locale('id')->translatedFormat('F') }}: {{ $labelStatus[$sel->status] ?? '' }}">

                                            <span>{{ $sel->hari }}</span>

                                            @if ($sel->libur)
                                                <span class="text-[9px] font-medium text-slate-500">Libur</span>
                                            @elseif ($sel->status !== 'belum')
                                                <span class="h-1.5 w-1.5 rounded-full
                                                    {{ $sel->status === 'hadir' ? 'bg-green-500' : '' }}
                                                    {{ $sel->status === 'toleransi' ? 'bg-amber-500' : '' }}
                                                    {{ $sel->status === 'izin' ? 'bg-indigo-500' : '' }}
                                                    {{ $sel->status === 'sakit' ? 'bg-orange-500' : '' }}
                                                    {{ $sel->status === 'alpha' ? 'bg-red-500' : '' }}">
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            @endforeach

                        </div>
                    </div>
                </div>

                {{-- Legenda --}}
                <div class="mt-5 flex flex-wrap gap-x-5 gap-y-3 border-t border-slate-200 pt-4">
                    <span class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="h-2 w-2 rounded-full bg-green-500"></i>
                        Hadir Tepat Waktu
                    </span>
                    <span class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="h-2 w-2 rounded-full bg-amber-500"></i>
                        Terlambat Toleransi
                    </span>
                    <span class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="h-2 w-2 rounded-full bg-indigo-500"></i>
                        Izin
                    </span>
                    <span class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="h-2 w-2 rounded-full bg-orange-500"></i>
                        Sakit
                    </span>
                    <span class="flex items-center gap-2 text-xs text-slate-500">
                        <i class="h-2 w-2 rounded-full bg-red-500"></i>
                        Alpha
                    </span>
                </div>

                <p class="mt-4 text-xs text-slate-500">
                    Gerbang ditutup pukul 06.55 WIB
                </p>
            </div>
        </div>

        </section>

</div>

</x-layouts.admin>