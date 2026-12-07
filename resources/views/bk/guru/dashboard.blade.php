<x-layouts.admin title="Dashboard Guru BK - SIAKAD SMA Negeri 1 Malang">
    @php
        $tahunAjaran = $semester->tahunAjaran?->nama ?? '2026/2027';
        $semesterNama = match (strtoupper($semester->nama ?? '')) {
            'GASAL' => 'Ganjil',
            'GENAP' => 'Genap',
            default => $semester->nama ?? 'Ganjil',
        };
        $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y');
        $namaGuru = $guru->nama ?? 'Guru BK';

        $totalSiswa = $rekapStats->total_siswa ?? 0;
        $sudahTes = $rekapStats->sudah_tes ?? 0;
        $belumTes = $rekapStats->belum_tes ?? 0;
        $persenSudahTes = $totalSiswa > 0 ? round(($sudahTes / $totalSiswa) * 100, 1) : 0;
        $pengajuanAktif = ($pengajuanStats['menunggu'] ?? 0) + ($pengajuanStats['diproses'] ?? 0);

        // Chart RIASEC data
        $chartData = [
            'R' => ['val' => 0, 'color' => '#3B82F6', 'bg_bar' => 'bg-blue-500', 'nama' => 'Realistic'],
            'I' => ['val' => 0, 'color' => '#6366F1', 'bg_bar' => 'bg-indigo-500', 'nama' => 'Investigative'],
            'A' => ['val' => 0, 'color' => '#EC4899', 'bg_bar' => 'bg-pink-500', 'nama' => 'Artistic'],
            'S' => ['val' => 0, 'color' => '#0D9488', 'bg_bar' => 'bg-teal-600', 'nama' => 'Social'],
            'E' => ['val' => 0, 'color' => '#FB923C', 'bg_bar' => 'bg-orange-400', 'nama' => 'Enterprising'],
            'C' => ['val' => 0, 'color' => '#64748B', 'bg_bar' => 'bg-slate-500', 'nama' => 'Conventional'],
        ];

        if (isset($distribusiMinat) && $distribusiMinat->isNotEmpty()) {
            foreach ($distribusiMinat as $item) {
                $k = strtoupper($item['kode'] ?? '');
                if (isset($chartData[$k])) {
                    $chartData[$k]['val'] = (int) round($item['nilai'] ?? 0);
                }
            }
        }
    @endphp

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb Eyebrow --}}
        <div class="text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · BK
        </div>

        {{-- Header Greeting (LEBIH BOLD SESUAI PERMINTAAN USER) & Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Selamat {{ $greeting }}, {{ $namaGuru }}
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">
                    Berikut ringkasan layanan bimbingan dan pemetaan minat siswa hari ini.
                </p>
            </div>
            <div class="flex-none">
                <span class="inline-flex items-center gap-1.5 h-8 px-3 bg-white border border-[#d5dce5] rounded-lg text-xs text-[#3b4658] whitespace-nowrap">
                    <x-ui.icon name="calendar" :size="14" />
                    <span>Hari ini · <strong class="font-bold text-slate-900">{{ $tanggalHariIni }}</strong></span>
                </span>
            </div>
        </div>

        {{-- 4 Stat Cards Sesuai Desain Figma A3-BK --}}
        @php
            $tingkatTesList = array_values(array_intersect($tingkatDitugaskan ?? [], ['X', 'XII']));
            $labelKelasTes = !empty($tingkatTesList) ? 'Kelas ' . implode(' & ', $tingkatTesList) : 'Belum ada kelas tes';
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
            {{-- Card 1: Total Siswa --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M13.3346 6.66671C13.3346 8.50766 11.8423 10 10.0013 10C8.16035 10 6.66797 8.50766 6.66797 6.66671C6.66797 4.82576 8.16035 3.33337 10.0013 3.33337C11.8423 3.33337 13.3346 4.82576 13.3346 6.66671Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33203 17.5C3.33203 15.7319 4.03441 14.0362 5.28465 12.786C6.5349 11.5358 8.23059 10.8334 9.9987 10.8334C11.7668 10.8334 13.4625 11.5358 14.7127 12.786C15.963 14.0362 16.6654 15.7319 16.6654 17.5" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Total Siswa</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ number_format($totalSiswa) }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $labelKelasTes }}
                    </div>
                </div>
            </div>

            {{-- Card 2: Sudah Tes --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.16797 10L7.5013 13.3333L15.8346 5" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Sudah Tes</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ number_format($sudahTes) }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ str_replace('.', ',', (string) $persenSudahTes) }}% siswa · {{ $labelKelasTes }}
                    </div>
                </div>
            </div>

            {{-- Card 3: Belum Tes --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="10" r="7.5" stroke="#F59E0B" stroke-width="1.5"/>
                        <path d="M10 6.66663V10M10 13.3333H10.01" stroke="#F59E0B" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Belum Tes</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ number_format($belumTes) }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Perlu tindak lanjut · {{ $labelKelasTes }}
                    </div>
                </div>
            </div>

            {{-- Card 4: Pengajuan Aktif --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-violet-100 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M14.875 10.625C14.875 11.3764 14.5765 12.0971 14.0451 12.6285C13.5138 13.1598 12.7931 13.4583 12.0417 13.4583H5.66667L2.125 15.5833V4.95833C2.125 4.20689 2.42351 3.48622 2.95486 2.95486C3.48622 2.42351 4.20689 2.125 4.95833 2.125H12.0417C12.7931 2.125 13.5138 2.42351 14.0451 2.95486C14.5765 3.48622 14.875 4.20689 14.875 4.95833V10.625Z" stroke="#7357D1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.66797 6.375H11.3346M5.66797 9.20833H9.20964" stroke="#7357D1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Pengajuan Aktif</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ number_format($pengajuanAktif) }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Menunggu penanganan
                    </div>
                </div>
            </div>
        </div>

        {{-- Dua Kolom: Distribusi Minat RIASEC & Aktivitas Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
            {{-- Kolom Kiri: Distribusi Minat RIASEC --}}
            @php
                $guruRadarOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
                $gcx = 200;
                $gcy = 158;
                $gMaxR = 104;
                $guruRadarPts = [];
                $guruRadarDots = [];
                $guruMetaJson = [];
                $topGuruKode = collect($guruRadarOrder)->sortByDesc(fn ($k) => $chartData[$k]['val'] ?? 0)->first() ?? 'R';
                foreach ($guruRadarOrder as $idx => $kode) {
                    $ang = deg2rad(-90 + ($idx * 60));
                    $raw = min(100, max(0, round($chartData[$kode]['val'] ?? 0)));
                    $valR = max(10, $raw);
                    $r = $gMaxR * ($valR / 100);
                    $px = round($gcx + $r * cos($ang), 1);
                    $py = round($gcy + $r * sin($ang), 1);
                    $guruRadarPts[] = "{$px},{$py}";
                    $guruRadarDots[] = [
                        'kode' => $kode,
                        'nama' => $chartData[$kode]['nama'],
                        'x' => $px,
                        'y' => $py,
                        'ax' => round($gcx + $gMaxR * cos($ang), 1),
                        'ay' => round($gcy + $gMaxR * sin($ang), 1),
                        'lx' => round($gcx + ($gMaxR + 30) * cos($ang), 1),
                        'ly' => round($gcy + ($gMaxR + 24) * sin($ang), 1),
                        'persen' => $raw,
                        'color' => $chartData[$kode]['color'],
                    ];
                    $guruMetaJson[$kode] = [
                        'kode' => $kode,
                        'nama' => $chartData[$kode]['nama'],
                        'persen' => $raw,
                        'color' => $chartData[$kode]['color'],
                    ];
                }
            @endphp
            <div class="lg:col-span-2 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-between overflow-hidden"
                 x-data="{ chartMode: 'radar', activeKode: @js($topGuruKode), meta: @js($guruMetaJson) }">
                <div class="min-h-16 px-5 py-3.5 border-b-[0.80px] border-slate-200 flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <div class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                            Distribusi Minat RIASEC
                        </div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            Persentase skor dominan siswa yang telah tes
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="inline-flex items-center rounded-xl bg-slate-100 p-0.5 text-[11px] font-bold">
                            <button type="button" x-on:click="chartMode = 'radar'"
                                :class="chartMode === 'radar' ? 'bg-white text-[#089BD5] shadow-2xs' : 'text-slate-500 hover:text-slate-700'"
                                class="px-2.5 py-1 rounded-lg transition cursor-pointer">Hexagon</button>
                            <button type="button" x-on:click="chartMode = 'bar'"
                                :class="chartMode === 'bar' ? 'bg-white text-[#089BD5] shadow-2xs' : 'text-slate-500 hover:text-slate-700'"
                                class="px-2.5 py-1 rounded-lg transition cursor-pointer">Batang</button>
                        </div>
                        <a href="{{ route('bk.rekap-tes') }}" class="px-3 py-1.5 bg-white rounded-[10px] outline outline-[0.80px] outline-slate-200 flex items-center gap-1.5 hover:bg-gray-50 transition shadow-2xs">
                            <span class="text-slate-800 text-[10px] font-bold font-['Plus_Jakarta_Sans']">Lihat Rekap</span>
                            <svg width="14" height="14" viewBox="0 0 15 15" fill="none">
                                <path d="M5.625 11.25L9.375 7.5L5.625 3.75" stroke="#14243D" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Chart Hexagon RIASEC Interaktif --}}
                <div x-show="chartMode === 'radar'" class="px-4 py-3 flex flex-col items-center justify-center">
                    <svg viewBox="0 0 400 318" style="width: 300px; height: 238px;" class="select-none" role="img" aria-label="Diagram Hexagon RIASEC">
                        <defs>
                            <linearGradient id="guruRiasecFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#089bd5" stop-opacity="0.32" />
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.14" />
                            </linearGradient>
                        </defs>
                        @foreach([0.25, 0.5, 0.75, 1] as $scale)
                            @php
                                $ringPts = collect($guruRadarOrder)->values()->map(function ($k, $idx) use ($gcx, $gcy, $gMaxR, $scale) {
                                    $ang = deg2rad(-90 + ($idx * 60));
                                    return round($gcx + $gMaxR * $scale * cos($ang), 1) . ',' . round($gcy + $gMaxR * $scale * sin($ang), 1);
                                })->implode(' ');
                            @endphp
                            <polygon points="{{ $ringPts }}" fill="{{ $scale === 1 ? 'rgba(248, 250, 252, 0.65)' : 'none' }}" stroke="#cbd5e1" stroke-width="{{ $scale === 1 ? '1.3' : '0.9' }}" stroke-dasharray="{{ $scale < 1 ? '3 3' : '' }}" />
                            <text x="{{ $gcx + 4 }}" y="{{ round($gcy - ($gMaxR * $scale) + 3, 1) }}" fill="#94a3b8" font-size="9" font-weight="700">
                                {{ (int) ($scale * 100) }}%
                            </text>
                        @endforeach
                        @foreach($guruRadarDots as $dot)
                            <line x1="{{ $gcx }}" y1="{{ $gcy }}" x2="{{ $dot['ax'] }}" y2="{{ $dot['ay'] }}"
                                  :stroke="activeKode === '{{ $dot['kode'] }}' ? '{{ $dot['color'] }}' : '#e2e8f0'"
                                  :stroke-width="activeKode === '{{ $dot['kode'] }}' ? '1.8' : '1'" />
                        @endforeach
                        <polygon points="{{ implode(' ', $guruRadarPts) }}" fill="url(#guruRiasecFill)" stroke="#089bd5" stroke-width="2.5" stroke-linejoin="round" />
                        @foreach($guruRadarDots as $dot)
                            <g class="cursor-pointer"
                               x-on:mouseenter="activeKode = '{{ $dot['kode'] }}'"
                               x-on:click="activeKode = '{{ $dot['kode'] }}'">
                                <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}"
                                        :r="activeKode === '{{ $dot['kode'] }}' ? 11 : 0"
                                        fill="{{ $dot['color'] }}" fill-opacity="0.18" />
                                <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}"
                                        :r="activeKode === '{{ $dot['kode'] }}' ? 6.5 : 4.5"
                                        fill="{{ $dot['color'] }}" stroke="#ffffff" stroke-width="2" />
                                <rect x="{{ $dot['lx'] - 44 }}" y="{{ $dot['ly'] - 15 }}" width="88" height="30" rx="8"
                                      :fill="activeKode === '{{ $dot['kode'] }}' ? '#f0f9ff' : 'transparent'"
                                      :stroke="activeKode === '{{ $dot['kode'] }}' ? '#bae6fd' : 'transparent'" stroke-width="1" />
                                <text x="{{ $dot['lx'] }}" y="{{ $dot['ly'] - 4 }}" text-anchor="middle" dominant-baseline="middle"
                                      :fill="activeKode === '{{ $dot['kode'] }}' ? '#0369a1' : '#334155'"
                                      font-size="11" font-weight="800">
                                    {{ $dot['nama'] }} ({{ $dot['kode'] }})
                                </text>
                                <text x="{{ $dot['lx'] }}" y="{{ $dot['ly'] + 9 }}" text-anchor="middle" dominant-baseline="middle"
                                      fill="{{ $dot['color'] }}" font-size="10" font-weight="800">
                                    {{ $dot['persen'] }}%
                                </text>
                            </g>
                        @endforeach
                    </svg>
                    <div class="mt-1 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-50 border border-slate-200 text-[11px]">
                        <span class="w-2.5 h-2.5 rounded-full" :style="`background-color: ${meta[activeKode].color};`"></span>
                        <span class="font-bold text-slate-800" x-text="meta[activeKode].nama + ' (' + meta[activeKode].kode + ')'"></span>
                        <span class="font-extrabold text-[#089BD5]" x-text="meta[activeKode].persen + '%'"></span>
                    </div>
                </div>

                {{-- Chart 6 Dimensi (Batang) --}}
                <div x-show="chartMode === 'bar'" x-cloak class="h-64 px-7 pt-6 pb-6 flex justify-between items-end gap-3 sm:gap-4">
                    @foreach (['R', 'I', 'A', 'S', 'E', 'C'] as $dim)
                        @php
                            $dInfo = $chartData[$dim];
                            $val = $dInfo['val'];
                            $barHeight = $val > 0 ? max(8, min(100, $val)) : 0;
                        @endphp
                        <div class="flex-1 flex flex-col justify-end items-center">
                            <div class="pb-1.5 text-slate-500 text-[9px] font-bold font-['Plus_Jakarta_Sans']">
                                {{ $val }}%
                            </div>
                            <div class="w-9 h-40 bg-slate-100 rounded-t-[10px] rounded-b-xs relative overflow-hidden flex items-end">
                                <div class="w-full {{ $dInfo['bg_bar'] }} rounded-t-lg rounded-b-xs transition-all duration-500"
                                     style="height: {{ $barHeight }}%; background-color: {{ $dInfo['color'] }};">
                                </div>
                            </div>
                            <div class="pt-2 text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-none">
                                {{ $dim }}
                            </div>
                            <div class="pt-0.5 text-gray-400 text-[8px] font-normal font-['Plus_Jakarta_Sans'] truncate text-center">
                                {{ $dInfo['nama'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kolom Kanan: Aktivitas Terbaru Sesuai A3-BK --}}
            <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-start overflow-hidden">
                <div class="h-16 px-5 py-4 border-b-[0.80px] border-slate-200 flex items-center">
                    <div>
                        <div class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                            Aktivitas Terbaru
                        </div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            Pembaruan layanan BK
                        </div>
                    </div>
                </div>

                <div class="p-5 flex flex-col divide-y divide-slate-100">
                    @forelse (($aktivitas ?? collect())->take(4) as $item)
                        @php
                            $jenis = $item['jenis'] ?? 'tes_selesai';
                            $waktuLabel = !empty($item['waktu'])
                                ? \Carbon\Carbon::parse($item['waktu'])->locale('id')->diffForHumans()
                                : '-';
                        @endphp
                        <div class="py-3 flex items-start gap-3">
                            @if ($jenis === 'pengajuan')
                                <div class="w-9 h-9 bg-indigo-50 rounded-[10px] flex items-center justify-center flex-none">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                        <path d="M14.875 10.625C14.875 11.3764 14.5765 12.0971 14.0451 12.6285C13.5138 13.1598 12.7931 13.4583 12.0417 13.4583H5.66667L2.125 15.5833V4.95833C2.125 4.20689 2.42351 3.48622 2.95486 2.95486C3.48622 2.42351 4.20689 2.125 4.95833 2.125H12.0417C12.7931 2.125 13.5138 2.42351 14.0451 2.95486C14.5765 3.48622 14.875 4.20689 14.875 4.95833V10.625Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @elseif ($jenis === 'validasi')
                                <div class="w-9 h-9 bg-purple-100 rounded-[10px] flex items-center justify-center flex-none">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                        <circle cx="10" cy="10" r="7.5" stroke="#8B4FE6" stroke-width="1.5"/>
                                        <polyline points="10 6 10 10 13 12" stroke="#8B4FE6" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                            @else
                                <div class="w-9 h-9 bg-emerald-50 rounded-[10px] flex items-center justify-center flex-none">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                        <path d="M4.16797 10L7.5013 13.3333L15.8346 5" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 text-[10.5px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                    {{ $item['judul'] ?? '-' }}
                                </div>
                                <div class="text-slate-500 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5 truncate">
                                    {{ $item['detail'] ?? '-' }}
                                </div>
                                <div class="text-slate-400 text-[8px] font-normal font-['Plus_Jakarta_Sans'] mt-1">
                                    {{ $waktuLabel }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            Belum ada aktivitas terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Antrean Bimbingan Sesuai PDF A3-BK --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans']">Antrean Bimbingan</h2>
                    <p class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">Pengajuan yang perlu ditindaklanjuti</p>
                </div>
                <a href="{{ route('bk.pengajuan') }}" class="text-xs font-semibold text-sky-600 hover:underline">Lihat semua</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($antrean as $pengajuan)
                    @php
                        $namaSiswa = $pengajuan->siswa?->nama ?? 'Siswa';
                        $riwayatAktif = $pengajuan->siswa?->riwayatKelasAktif;
                        $namaKelas = $riwayatAktif?->kelas?->nama ?? 'Kelas tidak tersedia';
                        $inisial = collect(explode(' ', $namaSiswa))->take(2)->map(fn ($b) => mb_substr($b, 0, 1))->implode('');
                    @endphp
                    <a href="{{ route('bk.pengajuan.tindak-lanjut', $pengajuan->id_pengajuan) }}"
                       class="p-3 bg-gray-50 hover:bg-gray-100 rounded-xl flex items-center justify-between gap-3 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-r from-pink-600 to-rose-400 text-white flex items-center justify-center text-xs font-bold flex-none shadow-2xs">
                                {{ $inisial ?: 'SW' }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $namaSiswa }}</div>
                                <div class="text-[10px] text-gray-500 truncate">{{ $pengajuan->topik }} · {{ $namaKelas }}</div>
                            </div>
                        </div>
                        @php
                            $statusBadge = match ($pengajuan->status) {
                                'menunggu' => ['bg-amber-100 text-amber-800', 'Menunggu'],
                                'diproses' => ['bg-sky-100 text-sky-800', 'Diproses'],
                                'dijadwalkan' => ['bg-indigo-100 text-indigo-800', 'Dijadwalkan'],
                                default => ['bg-slate-100 text-slate-700', ucfirst($pengajuan->status ?? 'Tindak lanjut')],
                            };
                        @endphp
                        <span class="px-2.5 py-1 {{ $statusBadge[0] }} text-[9px] font-bold rounded-full flex-none">
                            {{ $statusBadge[1] }}
                        </span>
                    </a>
                @empty
                    <div class="sm:col-span-2 py-8 px-4 bg-gray-50 rounded-xl text-center text-xs text-slate-400">
                        Belum ada pengajuan bimbingan yang perlu ditindaklanjuti.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
