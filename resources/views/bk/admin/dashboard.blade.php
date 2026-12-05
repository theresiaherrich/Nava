<x-layouts.admin title="Dashboard Admin - SIAKAD SMA Negeri 1 Malang">
    @php
        $namaAdmin = auth()->user()?->name ?? auth()->user()?->username ?? 'Administrator';
        $semesterNama = match (strtoupper($semester?->nama ?? '')) {
            'GASAL' => 'Ganjil',
            'GENAP' => 'Genap',
            default => $semester?->nama ?? 'Ganjil',
        };
        $tahunAjaran = $semester?->tahunAjaran?->nama ?? '2026/2027';
        $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y');

        // Setup 6-dimension data with colors matching Figma
        $dimensiPalette = [
            'R' => ['color' => '#3B82F6', 'bg_bar' => 'bg-blue-500', 'nama' => 'Realistic'],
            'I' => ['color' => '#6366F1', 'bg_bar' => 'bg-indigo-500', 'nama' => 'Investigative'],
            'A' => ['color' => '#EC4899', 'bg_bar' => 'bg-pink-500', 'nama' => 'Artistic'],
            'S' => ['color' => '#0D9488', 'bg_bar' => 'bg-teal-600', 'nama' => 'Social'],
            'E' => ['color' => '#FB923C', 'bg_bar' => 'bg-orange-400', 'nama' => 'Enterprising'],
            'C' => ['color' => '#64748B', 'bg_bar' => 'bg-slate-500', 'nama' => 'Conventional'],
        ];

        $chartData = [
            'R' => ['val' => 0, 'color' => '#3B82F6', 'bg_bar' => 'bg-blue-500', 'nama' => 'Realistic'],
            'I' => ['val' => 0, 'color' => '#6366F1', 'bg_bar' => 'bg-indigo-500', 'nama' => 'Investigative'],
            'A' => ['val' => 0, 'color' => '#EC4899', 'bg_bar' => 'bg-pink-500', 'nama' => 'Artistic'],
            'S' => ['val' => 0, 'color' => '#0D9488', 'bg_bar' => 'bg-teal-600', 'nama' => 'Social'],
            'E' => ['val' => 0, 'color' => '#FB923C', 'bg_bar' => 'bg-orange-400', 'nama' => 'Enterprising'],
            'C' => ['val' => 0, 'color' => '#64748B', 'bg_bar' => 'bg-slate-500', 'nama' => 'Conventional'],
        ];

        if (isset($distribusi) && $distribusi->isNotEmpty()) {
            foreach ($distribusi as $item) {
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
            SMA NEGERI 1 KOTA MALANG · ADMIN
        </div>

        {{-- Header Greeting (LEBIH BOLD SESUAI PERMINTAAN USER) & Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Selamat {{ $greeting }}, {{ $namaAdmin }}
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">
                    Berikut ringkasan data pemetaan minat dan karier siswa hari ini.
                </p>
            </div>
            <div class="flex-none">
                <span class="inline-flex items-center gap-1.5 h-8 px-3 bg-white border border-[#d5dce5] rounded-lg text-xs text-[#3b4658] whitespace-nowrap">
                    <x-ui.icon name="calendar" :size="14" />
                    <span>Hari ini · <strong class="font-bold text-slate-900">{{ $tanggalHariIni }}</strong></span>
                </span>
            </div>
        </div>

        {{-- 4 Stat Cards Sesuai Desain Figma Admin --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
            {{-- Card 1: Total Pertanyaan --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M7.5 7.5C7.5 6.11929 8.61929 5 10 5C11.3807 5 12.5 6.11929 12.5 7.5C12.5 8.5 11.5 9 10 10V11M10 14H10.01" stroke="#089BD5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Total Pertanyaan</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $stats['pertanyaan_aktif'] }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $stats['pertanyaan_aktif'] }} pertanyaan aktif
                    </div>
                </div>
            </div>

            {{-- Card 2: Dimensi RIASEC --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 2.5L16.6667 6.25V13.75L10 17.5L3.33333 13.75V6.25L10 2.5Z" stroke="#8B4FE6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 10V17.5M10 10L16.6667 6.25M10 10L3.33333 6.25" stroke="#8B4FE6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Dimensi RIASEC</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $stats['dimensi'] }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Semua dimensi aktif
                    </div>
                </div>
            </div>

            {{-- Card 3: Mapel Pilihan --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-pink-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M3.33203 3.33337H9.16536C9.82841 3.33337 10.4643 3.59677 10.9331 4.06561C11.402 4.53445 11.6654 5.17033 11.6654 5.83337V17.5C11.6654 16.837 11.402 16.2011 10.9331 15.7323C10.4643 15.2634 9.82841 15 9.16536 15H3.33203V3.33337Z" stroke="#EC4899" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.668 3.33337H14.168C13.5049 3.33337 12.869 3.59677 12.4002 4.06561C11.9314 4.53445 11.668 5.17033 11.668 5.83337V17.5C11.668 16.837 11.9314 16.2011 12.4002 15.7323C12.869 15.2634 13.5049 15 14.168 15H16.668V3.33337Z" stroke="#EC4899" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Mapel Pilihan</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $stats['mapel'] }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $stats['mapel'] }} Mapel dapat dipilih
                    </div>
                </div>
            </div>

            {{-- Card 4: Program Studi --}}
            <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 2.5L18.3333 6.66667L10 10.8333L1.66667 6.66667L10 2.5Z" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4.16667 8.75V13.3333C4.16667 13.3333 6.66667 15.8333 10 15.8333C13.3333 15.8333 15.8333 13.3333 15.8333 13.3333V8.75" stroke="#F59E0B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Program Studi</div>
                    <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $stats['prodi'] }}
                    </div>
                    <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Telah terdata di sistem
                    </div>
                </div>
            </div>
        </div>

        {{-- Dua Kolom: Distribusi Minat RIASEC & Aktivitas Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Kolom Kiri: Distribusi Minat RIASEC --}}
            @php
                $adminRadarOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
                $acx = 200;
                $acy = 158;
                $aMaxR = 104;
                $adminRadarPts = [];
                $adminRadarDots = [];
                $adminMetaJson = [];
                $topAdminKode = collect($adminRadarOrder)->sortByDesc(fn ($k) => $chartData[$k]['val'] ?? 0)->first() ?? 'R';
                foreach ($adminRadarOrder as $idx => $kode) {
                    $ang = deg2rad(-90 + ($idx * 60));
                    $raw = min(100, max(0, round($chartData[$kode]['val'] ?? 0)));
                    $valR = max(10, $raw);
                    $r = $aMaxR * ($valR / 100);
                    $px = round($acx + $r * cos($ang), 1);
                    $py = round($acy + $r * sin($ang), 1);
                    $adminRadarPts[] = "{$px},{$py}";
                    $adminRadarDots[] = [
                        'kode' => $kode,
                        'nama' => $chartData[$kode]['nama'],
                        'x' => $px,
                        'y' => $py,
                        'ax' => round($acx + $aMaxR * cos($ang), 1),
                        'ay' => round($acy + $aMaxR * sin($ang), 1),
                        'lx' => round($acx + ($aMaxR + 30) * cos($ang), 1),
                        'ly' => round($acy + ($aMaxR + 24) * sin($ang), 1),
                        'persen' => $raw,
                        'color' => $chartData[$kode]['color'],
                    ];
                    $adminMetaJson[$kode] = [
                        'kode' => $kode,
                        'nama' => $chartData[$kode]['nama'],
                        'persen' => $raw,
                        'color' => $chartData[$kode]['color'],
                    ];
                }
            @endphp
            <div class="lg:col-span-2 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-between overflow-hidden"
                 x-data="{ chartMode: 'radar', activeKode: @js($topAdminKode), meta: @js($adminMetaJson) }">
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
                        <form method="GET" action="{{ route('admin.dashboard') }}">
                            <select id="jenjang" name="jenjang" onchange="this.form.submit()"
                                class="text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-1.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 font-medium">
                                <option value="">Semua Jenjang</option>
                                <option value="X" @selected(($validated['jenjang'] ?? '') === 'X')>Kelas X</option>
                                <option value="XII" @selected(($validated['jenjang'] ?? '') === 'XII')>Kelas XII</option>
                            </select>
                        </form>
                    </div>
                </div>

                {{-- Chart Hexagon RIASEC Interaktif --}}
                <div x-show="chartMode === 'radar'" class="px-4 py-3 flex flex-col items-center justify-center">
                    <svg viewBox="0 0 400 318" style="width: 300px; height: 238px;" class="select-none" role="img" aria-label="Diagram Hexagon RIASEC">
                        <defs>
                            <linearGradient id="adminRiasecFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#089bd5" stop-opacity="0.32" />
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.14" />
                            </linearGradient>
                        </defs>
                        @foreach([0.25, 0.5, 0.75, 1] as $scale)
                            @php
                                $ringPts = collect($adminRadarOrder)->values()->map(function ($k, $idx) use ($acx, $acy, $aMaxR, $scale) {
                                    $ang = deg2rad(-90 + ($idx * 60));
                                    return round($acx + $aMaxR * $scale * cos($ang), 1) . ',' . round($acy + $aMaxR * $scale * sin($ang), 1);
                                })->implode(' ');
                            @endphp
                            <polygon points="{{ $ringPts }}" fill="{{ $scale === 1 ? 'rgba(248, 250, 252, 0.65)' : 'none' }}" stroke="#cbd5e1" stroke-width="{{ $scale === 1 ? '1.3' : '0.9' }}" stroke-dasharray="{{ $scale < 1 ? '3 3' : '' }}" />
                            <text x="{{ $acx + 4 }}" y="{{ round($acy - ($aMaxR * $scale) + 3, 1) }}" fill="#94a3b8" font-size="9" font-weight="700">
                                {{ (int) ($scale * 100) }}%
                            </text>
                        @endforeach
                        @foreach($adminRadarDots as $dot)
                            <line x1="{{ $acx }}" y1="{{ $acy }}" x2="{{ $dot['ax'] }}" y2="{{ $dot['ay'] }}"
                                  :stroke="activeKode === '{{ $dot['kode'] }}' ? '{{ $dot['color'] }}' : '#e2e8f0'"
                                  :stroke-width="activeKode === '{{ $dot['kode'] }}' ? '1.8' : '1'" />
                        @endforeach
                        <polygon points="{{ implode(' ', $adminRadarPts) }}" fill="url(#adminRiasecFill)" stroke="#089bd5" stroke-width="2.5" stroke-linejoin="round" />
                        @foreach($adminRadarDots as $dot)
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

            {{-- Kolom Kanan: Aktivitas Terbaru Sesuai PDF Admin --}}
            <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-start overflow-hidden">
                <div class="h-16 px-5 py-4 border-b-[0.80px] border-slate-200 flex items-center">
                    <div>
                        <div class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                            Aktivitas Terbaru
                        </div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            Pembaruan sistem terkini
                        </div>
                    </div>
                </div>

                <div class="p-5 flex flex-col divide-y divide-slate-100">
                    @forelse (($activities ?? collect())->take(4) as $item)
                        @php
                            $warna = $item['warna'] ?? 'blue';
                            $waktuLabel = !empty($item['waktu'])
                                ? \Carbon\Carbon::parse($item['waktu'])->locale('id')->diffForHumans()
                                : '-';
                        @endphp
                        <div class="py-3 flex items-start gap-3">
                            @if ($warna === 'green')
                                <div class="w-9 h-9 bg-emerald-50 rounded-[10px] flex items-center justify-center flex-none">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                        <path d="M4.16797 10L7.5013 13.3333L15.8346 5" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            @else
                                <div class="w-9 h-9 bg-indigo-50 rounded-[10px] flex items-center justify-center flex-none">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                        <path d="M10 2.5L18.3333 6.66667L10 10.8333L1.66667 6.66667L10 2.5Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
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
    </div>
</x-layouts.admin>
