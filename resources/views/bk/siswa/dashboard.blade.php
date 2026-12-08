<x-layouts.admin title="Dashboard Siswa - SIAKAD SMA Negeri 1 Malang">
    @php
        $tahunAjaran = $semester->tahunAjaran?->nama ?? '-';
        $semesterNama = match (strtoupper($semester->nama ?? '')) {
            'GASAL' => 'Ganjil',
            'GENAP' => 'Genap',
            default => $semester->nama ?? '-',
        };
        $tingkatClean = $tingkat ?? '-';
        $kelasNama = $riwayat->kelas->nama ?? '-';
        $namaSiswa = $siswa->nama ?? 'Siswa';
        $namaPanggilan = explode(' ', trim($namaSiswa))[0] ?: 'Siswa';
        $nisSiswa = $siswa->nis ?? '-';
        
        $jumlahRekomendasi = $tingkatClean === 'XII'
            ? ($rekomendasiProdi?->count() ?? 0)
            : ($rekomendasiMapel?->count() ?? 0);

        $kodeHolland = $sesiTes
            ? strtoupper($sesiTes->kode_dominan ?? $sesiTes->kode_holland ?? '-')
            : '-';
        $skorTertinggi = 0;

        $scores = [
            'R' => ['val' => 0, 'color' => '#3B82F6', 'bg_bar' => 'bg-blue-500', 'name' => 'Realistic'],
            'I' => ['val' => 0, 'color' => '#6366F1', 'bg_bar' => 'bg-indigo-500', 'name' => 'Investigative'],
            'A' => ['val' => 0, 'color' => '#EC4899', 'bg_bar' => 'bg-pink-500', 'name' => 'Artistic'],
            'S' => ['val' => 0, 'color' => '#0D9488', 'bg_bar' => 'bg-teal-600', 'name' => 'Social'],
            'E' => ['val' => 0, 'color' => '#FB923C', 'bg_bar' => 'bg-orange-400', 'name' => 'Enterprising'],
            'C' => ['val' => 0, 'color' => '#64748B', 'bg_bar' => 'bg-slate-500', 'name' => 'Conventional'],
        ];

        if ($sesiTes && $profilRiasec && $profilRiasec->isNotEmpty()) {
            foreach ($profilRiasec as $item) {
                $k = strtoupper($item['kode'] ?? '');
                if (isset($scores[$k])) {
                    $val = (int) round($item['nilai'] ?? 0);
                    $scores[$k]['val'] = $val;
                    if ($val > $skorTertinggi) {
                        $skorTertinggi = $val;
                    }
                }
            }
        }

        $tanggalTes = $sesiTes?->waktu_selesai
            ? \Carbon\Carbon::parse($sesiTes->waktu_selesai)->locale('id')->isoFormat('D MMMM Y')
            : 'Belum tes';

        $tanggalHariIni = now()->locale('id')->isoFormat('dddd, D MMMM Y');
    @endphp

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb Eyebrow --}}
        <div class="text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · {{ $kelasNama }} · NIS {{ $nisSiswa }}
        </div>

        {{-- Header Greeting (LEBIH BOLD SESUAI PERMINTAAN USER) & Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Selamat {{ $greeting }}, {{ $namaPanggilan }}
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">
                    Berikut ringkasan pemetaan minat dan rekomendasi belajarmu hari ini.
                </p>
            </div>
            <div class="flex-none">
                <span class="inline-flex items-center gap-1.5 h-8 px-3 bg-white border border-[#d5dce5] rounded-lg text-xs text-[#3b4658] whitespace-nowrap">
                    <x-ui.icon name="calendar" :size="14" />
                    <span>Hari ini · <strong class="font-bold text-slate-900">{{ $tanggalHariIni }}</strong></span>
                </span>
            </div>
        </div>

        {{-- 3 Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            {{-- Card 1: Status Tes --}}
            <div class="min-h-28 p-5 bg-white rounded-2xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="22" height="22" viewBox="0 0 20 20" fill="none">
                        <path d="M4.16797 10L7.5013 13.3333L15.8346 5" stroke="#157A46" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[10px] font-normal font-['Plus_Jakarta_Sans']">Status Tes</div>
                    <div class="text-slate-900 text-2xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $sesiTes ? 'Selesai' : 'Belum Tes' }}
                    </div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $sesiTes ? $tanggalTes : 'Perlu tes' }}
                    </div>
                </div>
            </div>

            {{-- Card 3: Kode Dominan --}}
            <div class="min-h-28 p-5 bg-white rounded-2xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center flex-none">
                    <svg width="22" height="22" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="10" r="7.5" stroke="#E89917" stroke-width="1.5"/>
                        <circle cx="10" cy="10" r="4.16" stroke="#E89917" stroke-width="1.5"/>
                        <circle cx="10" cy="10" r="1" fill="#E89917"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[10px] font-normal font-['Plus_Jakarta_Sans']">Kode Dominan</div>
                    <div class="text-slate-900 text-2xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $kodeHolland }}
                    </div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $sesiTes ? 'Skor tertinggi ' . $skorTertinggi : 'Belum ada hasil tes' }}
                    </div>
                </div>
            </div>

            {{-- Card 4: Rekomendasi --}}
            <a href="{{ route($tingkatClean === 'XII' ? 'siswa.rekomendasi-prodi' : 'siswa.mapel-pilihan') }}"
               class="min-h-28 p-5 bg-white rounded-2xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-4 hover:shadow-md transition group">
                <div class="w-12 h-12 bg-sky-50 rounded-xl flex items-center justify-center flex-none group-hover:scale-105 transition-transform">
                    <svg width="22" height="22" viewBox="0 0 20 20" fill="none">
                        <path d="M3.33203 3.33337H9.16536C9.82841 3.33337 10.4643 3.59677 10.9331 4.06561C11.402 4.53445 11.6654 5.17033 11.6654 5.83337V17.5C11.6654 16.837 11.402 16.2011 10.9331 15.7323C10.4643 15.2634 9.82841 15 9.16536 15H3.33203V3.33337Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.668 3.33337H14.168C13.5049 3.33337 12.869 3.59677 12.4002 4.06561C11.9314 4.53445 11.668 5.17033 11.668 5.83337V17.5C11.668 16.837 11.9314 16.2011 12.4002 15.7323C12.869 15.2634 13.5049 15 14.168 15H16.668V3.33337Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-400 text-[10px] font-normal font-['Plus_Jakarta_Sans']">Rekomendasi</div>
                    <div class="text-slate-900 text-2xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                        {{ $jumlahRekomendasi }} Pilihan
                    </div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        {{ $tingkatClean === 'XII' ? 'Program Studi' : 'Mata Pelajaran' }} &rarr;
                    </div>
                </div>
            </a>
        </div>

        {{-- Profil Minat RIASEC & Aktivitas Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom Kiri: Profil Minat RIASEC (Hexagon Interaktif & Batang) --}}
            @php
                $dashRadarOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
                $dcx = 200;
                $dcy = 158;
                $dMaxR = 104;
                $dashRadarPts = [];
                $dashRadarDots = [];
                $dashMetaJson = [];
                $topDashKode = collect($dashRadarOrder)->sortByDesc(fn ($k) => $scores[$k]['val'] ?? 0)->first() ?? 'R';
                foreach ($dashRadarOrder as $idx => $kode) {
                    $ang = deg2rad(-90 + ($idx * 60));
                    $raw = min(100, max(0, round($scores[$kode]['val'] ?? 0)));
                    $valR = max(10, $raw);
                    $r = $dMaxR * ($valR / 100);
                    $px = round($dcx + $r * cos($ang), 1);
                    $py = round($dcy + $r * sin($ang), 1);
                    $dashRadarPts[] = "{$px},{$py}";
                    $dashRadarDots[] = [
                        'kode' => $kode,
                        'nama' => $scores[$kode]['name'],
                        'x' => $px,
                        'y' => $py,
                        'ax' => round($dcx + $dMaxR * cos($ang), 1),
                        'ay' => round($dcy + $dMaxR * sin($ang), 1),
                        'lx' => round($dcx + ($dMaxR + 30) * cos($ang), 1),
                        'ly' => round($dcy + ($dMaxR + 24) * sin($ang), 1),
                        'persen' => $raw,
                        'color' => $scores[$kode]['color'],
                    ];
                    $dashMetaJson[$kode] = [
                        'kode' => $kode,
                        'nama' => $scores[$kode]['name'],
                        'persen' => $raw,
                        'color' => $scores[$kode]['color'],
                    ];
                }
            @endphp
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-between overflow-hidden"
                 x-data="{ chartMode: 'radar', activeKode: @js($topDashKode), meta: @js($dashMetaJson) }">
                {{-- Header Card --}}
                <div class="min-h-16 px-6 py-3.5 border-b-[0.80px] border-slate-200 flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <div class="text-slate-800 text-sm font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                            Profil Minat RIASEC
                        </div>
                        <div class="text-gray-400 text-[10px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            Skor enam dimensi dari tes terakhirmu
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
                        <a href="{{ route('siswa.hasil') }}" class="px-3.5 py-1.5 bg-white rounded-xl outline outline-[0.80px] outline-slate-200 flex items-center gap-1.5 hover:bg-gray-50 transition shadow-2xs">
                            <span class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans']">Lihat hasil</span>
                            <svg width="14" height="14" viewBox="0 0 15 15" fill="none">
                                <path d="M5.625 11.25L9.375 7.5L5.625 3.75" stroke="#14243D" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Chart Hexagon RIASEC Interaktif --}}
                <div x-show="chartMode === 'radar'" class="px-4 py-3 flex flex-col items-center justify-center">
                    <svg viewBox="0 0 400 318" style="width: 300px; height: 238px;" class="select-none" role="img" aria-label="Diagram Hexagon RIASEC">
                        <defs>
                            <linearGradient id="dashRiasecFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#089bd5" stop-opacity="0.32" />
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.14" />
                            </linearGradient>
                        </defs>
                        @foreach([0.25, 0.5, 0.75, 1] as $scale)
                            @php
                                $ringPts = collect($dashRadarOrder)->values()->map(function ($k, $idx) use ($dcx, $dcy, $dMaxR, $scale) {
                                    $ang = deg2rad(-90 + ($idx * 60));
                                    return round($dcx + $dMaxR * $scale * cos($ang), 1) . ',' . round($dcy + $dMaxR * $scale * sin($ang), 1);
                                })->implode(' ');
                            @endphp
                            <polygon points="{{ $ringPts }}" fill="{{ $scale === 1 ? 'rgba(248, 250, 252, 0.65)' : 'none' }}" stroke="#cbd5e1" stroke-width="{{ $scale === 1 ? '1.3' : '0.9' }}" stroke-dasharray="{{ $scale < 1 ? '3 3' : '' }}" />
                            <text x="{{ $dcx + 4 }}" y="{{ round($dcy - ($dMaxR * $scale) + 3, 1) }}" fill="#94a3b8" font-size="9" font-weight="700">
                                {{ (int) ($scale * 100) }}%
                            </text>
                        @endforeach
                        @foreach($dashRadarDots as $dot)
                            <line x1="{{ $dcx }}" y1="{{ $dcy }}" x2="{{ $dot['ax'] }}" y2="{{ $dot['ay'] }}"
                                  :stroke="activeKode === '{{ $dot['kode'] }}' ? '{{ $dot['color'] }}' : '#e2e8f0'"
                                  :stroke-width="activeKode === '{{ $dot['kode'] }}' ? '1.8' : '1'" />
                        @endforeach
                        <polygon points="{{ implode(' ', $dashRadarPts) }}" fill="url(#dashRiasecFill)" stroke="#089bd5" stroke-width="2.5" stroke-linejoin="round" />
                        @foreach($dashRadarDots as $dot)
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
                <div x-show="chartMode === 'bar'" x-cloak class="h-64 px-3 sm:px-8 pt-6 pb-5 flex justify-between items-end gap-2 sm:gap-5">
                    @foreach (['R', 'I', 'A', 'S', 'E', 'C'] as $dim)
                        @php
                            $dInfo = $scores[$dim];
                            $val = $dInfo['val'];
                            $barHeight = $val > 0 ? max(8, min(100, $val)) : 0;
                        @endphp
                        <div class="flex-1 min-w-0 flex flex-col justify-end items-center">
                            {{-- Persentase di atas --}}
                            <div class="pb-1.5 text-slate-500 text-[10px] font-bold font-['Plus_Jakarta_Sans']">
                                {{ $val }}%
                            </div>
                            {{-- Bar Track & Fill --}}
                            <div class="w-full max-w-[40px] h-40 bg-slate-100 rounded-t-xl rounded-b-xs relative overflow-hidden flex items-end">
                                <div class="w-full {{ $dInfo['bg_bar'] }} rounded-t-lg rounded-b-xs transition-all duration-500"
                                     style="height: {{ $barHeight }}%; background-color: {{ $dInfo['color'] }};">
                                </div>
                            </div>
                            {{-- Huruf Dimensi --}}
                            <div class="pt-2 text-slate-800 text-xs font-bold font-['Plus_Jakarta_Sans'] leading-none">
                                {{ $dim }}
                            </div>
                            {{-- Nama Dimensi --}}
                            <div class="pt-0.5 text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] truncate text-center">
                                {{ $dInfo['name'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Banner CTA di bawah chart (Persis Screenshot) --}}
                <div class="p-5 pt-1">
                    <div class="px-4 py-3 bg-sky-50/70 rounded-xl flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg width="22" height="22" viewBox="0 0 20 20" fill="none" class="flex-none">
                                <path d="M10 2.5L11.1667 6.33333L15 7.5L11.1667 8.66667L10 12.5L8.83333 8.66667L5 7.5L8.83333 6.33333L10 2.5Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15.8346 12.5L16.418 14.4167L18.3346 15L16.418 15.5833L15.8346 17.5L15.2513 15.5833L13.3346 15L15.2513 14.4167L15.8346 12.5ZM4.16797 2.5L4.7513 4.41667L6.66797 5L4.7513 5.58333L4.16797 7.5L3.58464 5.58333L1.66797 5L3.58464 4.41667L4.16797 2.5Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="min-w-0">
                                <div class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                    Kenali Minat dan Potensimu
                                </div>
                                <div class="text-slate-500 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5 truncate">
                                    {{ $tingkatClean === 'XI' ? 'Berdasarkan hasil asesmen yang telah dikerjakan di kelas X.' : 'Perbarui hasil untuk rekomendasi yang lebih akurat.' }}
                                </div>
                            </div>
                        </div>
                        @if (in_array($tingkatClean, ['X', 'XII'], true))
                            <a href="{{ route('siswa.tes.petunjuk') }}"
                               class="flex-none px-4 py-2 bg-[#009bf2] hover:bg-[#0088d4] rounded-xl shadow-[0px_5px_14px_0px_rgba(30,136,229,0.20)] text-white text-[11px] font-bold font-['Plus_Jakarta_Sans'] transition">
                                Mulai Tes
                            </a>
                        @else
                            <a href="{{ route('siswa.hasil') }}"
                               class="flex-none px-4 py-2 bg-[#009bf2] hover:bg-[#0088d4] rounded-xl shadow-[0px_5px_14px_0px_rgba(30,136,229,0.20)] text-white text-[11px] font-bold font-['Plus_Jakarta_Sans'] transition">
                                Lihat Rekomendasi
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Aktivitas Terbaru (Persis Screenshot) --}}
            <div class="bg-white rounded-2xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-start overflow-hidden">
                <div class="h-16 px-6 py-4 border-b-[0.80px] border-slate-200 flex items-center">
                    <div>
                        <div class="text-slate-800 text-sm font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                            Aktivitas Terbaru
                        </div>
                        <div class="text-gray-400 text-[10px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            Pembaruan layanan BK
                        </div>
                    </div>
                </div>

                <div class="p-6 flex flex-col divide-y divide-slate-100">
                    @if ($sesiTes && $jumlahRekomendasi > 0)
                        <a href="{{ route($tingkatClean === 'XII' ? 'siswa.rekomendasi-prodi' : 'siswa.mapel-pilihan') }}"
                           class="py-3 flex items-start gap-3.5 hover:bg-slate-50/80 -mx-3 px-3 rounded-xl transition">
                            <div class="w-10 h-10 bg-sky-50 rounded-xl flex items-center justify-center flex-none">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M3.33203 3.33331H9.16536C9.82841 3.33331 10.4643 3.59671 10.9331 4.06555C11.402 4.53439 11.6654 5.17027 11.6654 5.83331V17.5C11.6654 16.8369 11.402 16.2011 10.9331 15.7322C10.4643 15.2634 9.82841 15 9.16536 15H3.33203V3.33331Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.668 3.33331H14.168C13.5049 3.33331 12.869 3.59671 12.4002 4.06555C11.9314 4.53439 11.668 5.17027 11.668 5.83331V17.5C11.668 16.8369 11.9314 16.2011 12.4002 15.7322C12.869 15.2634 13.5049 15 14.168 15H16.668V3.33331Z" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                    {{ $jumlahRekomendasi }} rekomendasi {{ $tingkatClean === 'XII' ? 'prodi' : 'mapel' }} tersedia
                                </div>
                                <div class="text-slate-500 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                                    Disusun sesuai profil minat {{ $kodeHolland }}
                                </div>
                                <div class="text-slate-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-1">
                                    {{ $tanggalTes }} &bull; <span class="text-sky-600 font-semibold">Buka &rarr;</span>
                                </div>
                            </div>
                        </a>
                    @endif

                    @if ($sesiTes)
                        <a href="{{ route('siswa.hasil') }}"
                           class="py-3 flex items-start gap-3.5 hover:bg-slate-50/80 -mx-3 px-3 rounded-xl transition">
                            <div class="w-10 h-10 bg-sky-50 rounded-xl flex items-center justify-center flex-none">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M3.33464 15.8334V7.50002M3.33464 15.8334H8.33464M3.33464 15.8334H1.66797M8.33464 15.8334V4.16669M8.33464 15.8334H13.3346M13.3346 15.8334V10M13.3346 15.8334H18.3346" stroke="#089BD5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                    Tes RIASEC selesai
                                </div>
                                <div class="text-slate-500 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                                    Profil dominanmu adalah {{ $kodeHolland }}
                                </div>
                                <div class="text-slate-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-1">
                                    {{ $tanggalTes }}
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="py-3 flex items-start gap-3.5">
                            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center flex-none">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M3.33464 15.8334V7.50002M3.33464 15.8334H8.33464M3.33464 15.8334H1.66797M8.33464 15.8334V4.16669M8.33464 15.8334H13.3346M13.3346 15.8334V10M13.3346 15.8334H18.3346" stroke="#D97706" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                    Belum ada hasil tes RIASEC
                                </div>
                                <div class="text-slate-500 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                                    {{ $tingkatClean === 'XI' ? 'Menunggu riwayat hasil tes kelas X' : 'Ikuti tes untuk melihat profil minat & rekomendasi' }}
                                </div>
                                @if (in_array($tingkatClean, ['X', 'XII'], true))
                                    <div class="text-slate-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-1">
                                        <a href="{{ route('siswa.tes.petunjuk') }}" class="text-sky-600 font-semibold hover:underline">Mulai tes &rarr;</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Layanan BK --}}
                    <a href="{{ route('siswa.pengajuan-bk') }}"
                       class="py-3 flex items-start gap-3.5 hover:bg-slate-50/80 -mx-3 px-3 rounded-xl transition">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center flex-none">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M17.5 12.5C17.5 13.3841 17.1488 14.2319 16.5237 14.857C15.8986 15.4821 15.0507 15.8333 14.1667 15.8333H6.66667L2.5 18.3333V5.83333C2.5 4.94928 2.85119 4.10143 3.47631 3.47631C4.10143 2.85119 4.94928 2.5 5.83333 2.5H14.1667C15.0507 2.5 15.8986 2.85119 16.5237 3.47631C17.1488 4.10143 17.5 4.94928 17.5 5.83333V12.5Z" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.66797 7.5H13.3346M6.66797 10.8333H10.8346" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-slate-800 text-[11px] font-bold font-['Plus_Jakarta_Sans'] leading-tight">
                                Layanan bimbingan konseling
                            </div>
                            <div class="text-slate-500 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                                Diskusikan pilihan mapel dengan guru BK
                            </div>
                            <div class="text-slate-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-1">
                                Tersedia setiap hari sekolah
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
