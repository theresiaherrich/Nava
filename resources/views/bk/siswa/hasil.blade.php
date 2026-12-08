<x-layouts.admin title="Hasil Tes RIASEC - Peminatan & Konseling">

    @php
        $kodeHolland = strtoupper($sesiTes->kode_dominan ?? $sesiTes->kode_holland ?? '');
        $hurufDominan = str_split($kodeHolland);
        $skorPerKode = method_exists($sesiTes, 'skorPerDimensi') ? $sesiTes->skorPerDimensi() : [];

        $dimensiData = [
            'R' => [
                'nama' => 'Realistic',
                'label' => 'Praktis & Teknikal',
                'color' => '#0284c7', // Sky Blue
                'bg_soft' => '#e0f2fe',
                'border' => '#bae6fd',
                'desc' => 'Praktis, realistis, dan menyukai aktivitas teknis. Kamu terampil bekerja dengan alat, mesin, atau kegiatan lapangan yang konkret.',
            ],
            'I' => [
                'nama' => 'Investigative',
                'label' => 'Analitis & Ilmiah',
                'color' => '#6366f1', // Indigo
                'bg_soft' => '#e0e7ff',
                'border' => '#c7d2fe',
                'desc' => 'Analitis, penuh rasa ingin tahu, dan menikmati tantangan intelektual. Kamu senang memahami cara kerja fenomena dan memecahkan masalah kompleks.',
            ],
            'A' => [
                'nama' => 'Artistic',
                'label' => 'Kreatif & Ekspresif',
                'color' => '#ec4899', // Pink
                'bg_soft' => '#fce7f3',
                'border' => '#fbcfe8',
                'desc' => 'Imajinatif, ekspresif, dan terbuka pada gagasan baru. Kamu menikmati ruang bebas untuk mengekspresikan ide dan menciptakan karya orisinal.',
            ],
            'S' => [
                'nama' => 'Social',
                'label' => 'Empatik & Kolaboratif',
                'color' => '#10b981', // Emerald
                'bg_soft' => '#d1fae5',
                'border' => '#a7f3d0',
                'desc' => 'Empatik, komunikatif, dan suka berkolaborasi. Kamu merasa berarti ketika dapat membantu, mengajar, dan mendampingi orang lain untuk berkembang.',
            ],
            'E' => [
                'nama' => 'Enterprising',
                'label' => 'Persuasif & Kepemimpinan',
                'color' => '#f59e0b', // Amber
                'bg_soft' => '#fef3c7',
                'border' => '#fde68a',
                'desc' => 'Percaya diri, persuasif, dan berjiwa pemimpin. Kamu senang mengambil inisiatif, mengarahkan kelompok, dan melihat peluang baru.',
            ],
            'C' => [
                'nama' => 'Conventional',
                'label' => 'Terstruktur & Sistematis',
                'color' => '#64748b', // Slate
                'bg_soft' => '#f1f5f9',
                'border' => '#e2e8f0',
                'desc' => 'Teratur, teliti, dan mengutamakan akurasi. Kamu sangat nyaman bekerja dengan data sistematis, alur kerja yang jelas, dan standar mutu.',
            ],
        ];

        // Format nama tiga dimensi dominan (mis. "Investigative – Artistic – Social")
        $namaDominanArr = [];
        foreach ($hurufDominan as $h) {
            if (isset($dimensiData[$h])) {
                $namaDominanArr[] = $dimensiData[$h]['nama'];
            }
        }
        $namaDominanString = !empty($namaDominanArr) ? implode(' – ', $namaDominanArr) : 'Investigative – Artistic – Social';
    @endphp

    <div class="max-w-6xl mx-auto py-3">

    {{-- Breadcrumb & Header --}}
    <div class="mb-6">
        <x-page-label />
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-0 mt-1">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Hasil Tes RIASEC-mu</h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">
                    Diselesaikan pada {{ $sesiTes->waktu_mulai ? \Carbon\Carbon::parse($sesiTes->waktu_mulai)->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-' }} · Kenali pola minat dominanmu sebagai panduan studi.
                </p>
            </div>
            <div class="flex items-center gap-3 flex-none">
                <a href="{{ route('siswa.riwayat-tes') }}"
                    class="px-4 py-2 bg-white rounded-xl outline outline-[0.80px] outline-slate-200 text-slate-600 text-xs font-bold font-['Plus_Jakarta_Sans'] hover:bg-gray-50 transition flex items-center gap-1.5 w-fit shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Riwayat Tes
                </a>
            </div>
        </div>
    </div>

    {{-- Hero Banner: Warna Brand #089bd5 Cerah & Ringkas --}}
    <div class="mb-5 p-4 sm:p-5 rounded-2xl text-white shadow-sm relative overflow-hidden"
         style="background: linear-gradient(to bottom right, #09A3DE, #089BD5, #0688BC);">
        <span class="pointer-events-none absolute -top-16 -right-12 w-48 h-48 rounded-full bg-white/15" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-20 right-24 w-36 h-36 rounded-full border border-white/20" aria-hidden="true"></span>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 relative z-10">
            <div class="max-w-2xl">
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px; margin-bottom:10px;">
                    <span style="display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:9999px; font-size:10px; font-weight:800; letter-spacing:0.04em; text-transform:uppercase; background-color:#d1fae5; color:#065f46; white-space:nowrap;">
                        <svg style="width:12px; height:12px; flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>TES SELESAI</span>
                    </span>
                    <span style="color:rgba(255,255,255,0.92); font-size:10px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase; white-space:nowrap;">
                        HASIL PROFIL RIASEC
                    </span>
                </div>
                <h2 class="text-lg sm:text-xl font-black text-white mb-1 leading-tight">
                    Profil dominanmu adalah {{ $namaDominanString }}
                </h2>
                <p class="text-xs text-sky-50 leading-relaxed font-medium">
                    Kombinasi minat ini mencerminkan kekuatan utama dari pola jawabanmu sebagai panduan memilih peminatan studi yang paling sesuai.
                </p>
            </div>

            <div class="flex-none bg-white rounded-xl px-5 py-2.5 shadow-md ring-2 ring-white/25 flex flex-col items-start md:items-center justify-center min-w-[140px]">
                <span class="text-[9px] font-extrabold uppercase tracking-widest text-slate-400 mb-0.5">KODE RIASEC</span>
                <span class="text-2xl font-black font-mono tracking-widest text-[#089BD5]">
                    {{ $kodeHolland ?: '—' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Visualisasi & Skor Dimensi (Sesuai Desain Figma PDF) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Kolom Kiri: Visualisasi Peta Minat RIASEC --}}
        @php
            $radarOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
            $cx = 200;
            $cy = 158;
            $maxR = 104;
            $radarPoints = [];
            $radarDots = [];
            $radarMetaJson = [];
            foreach ($radarOrder as $idx => $kode) {
                $angle = deg2rad(-90 + ($idx * 60));
                $rawPersen = min(100, max(0, round($skorPerKode[$kode] ?? 0)));
                $val = max(10, $rawPersen);
                $r = $maxR * ($val / 100);
                $px = round($cx + $r * cos($angle), 1);
                $py = round($cy + $r * sin($angle), 1);
                $radarPoints[] = "{$px},{$py}";
                $lx = round($cx + ($maxR + 30) * cos($angle), 1);
                $ly = round($cy + ($maxR + 24) * sin($angle), 1);
                $isTop = in_array($kode, $hurufDominan);
                $dInfo = $dimensiData[$kode];
                $radarDots[] = [
                    'kode' => $kode,
                    'nama' => $dInfo['nama'],
                    'x' => $px,
                    'y' => $py,
                    'ax' => round($cx + $maxR * cos($angle), 1),
                    'ay' => round($cy + $maxR * sin($angle), 1),
                    'lx' => $lx,
                    'ly' => $ly,
                    'persen' => $rawPersen,
                    'color' => $dInfo['color'],
                    'top' => $isTop,
                ];
                $radarMetaJson[$kode] = [
                    'kode' => $kode,
                    'nama' => $dInfo['nama'],
                    'label' => $dInfo['label'],
                    'desc' => $dInfo['desc'],
                    'persen' => $rawPersen,
                    'color' => $dInfo['color'],
                    'bg_soft' => $dInfo['bg_soft'],
                    'border' => $dInfo['border'],
                    'top' => $isTop,
                ];
            }
            $defaultActiveKode = $hurufDominan[0] ?? 'R';
        @endphp
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between"
             x-data="{ chartMode: 'radar', activeKode: @js($defaultActiveKode), meta: @js($radarMetaJson) }">
            <div>
                <div class="flex items-center justify-between mb-3 gap-2">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest block mb-0.5">VISUALISASI INTERAKTIF</span>
                        <h2 class="text-sm font-bold text-slate-900">Peta Minat RIASEC</h2>
                    </div>
                    <div class="inline-flex items-center rounded-xl bg-slate-100 p-0.5 text-[11px] font-bold">
                        <button type="button" x-on:click="chartMode = 'radar'"
                            :class="chartMode === 'radar' ? 'bg-white text-sky-700 shadow-2xs' : 'text-slate-500 hover:text-slate-700'"
                            class="px-2.5 py-1 rounded-lg transition cursor-pointer">Hexagon</button>
                        <button type="button" x-on:click="chartMode = 'bar'"
                            :class="chartMode === 'bar' ? 'bg-white text-sky-700 shadow-2xs' : 'text-slate-500 hover:text-slate-700'"
                            class="px-2.5 py-1 rounded-lg transition cursor-pointer">Batang</button>
                    </div>
                </div>

                {{-- Chart Hexagon / Radar RIASEC Interaktif --}}
                <div x-show="chartMode === 'radar'" class="flex flex-col items-center">
                    <svg viewBox="0 0 400 318" style="width: 300px; height: 238px;" class="select-none" role="img" aria-label="Diagram Hexagon RIASEC">
                        <defs>
                            <linearGradient id="riasecRadarFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#089bd5" stop-opacity="0.32" />
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.14" />
                            </linearGradient>
                        </defs>

                        {{-- 4 Ring Skala (25%, 50%, 75%, 100%) --}}
                        @foreach([0.25, 0.5, 0.75, 1] as $scale)
                            @php
                                $ringPts = collect($radarOrder)->values()->map(function ($k, $idx) use ($cx, $cy, $maxR, $scale) {
                                    $ang = deg2rad(-90 + ($idx * 60));
                                    return round($cx + $maxR * $scale * cos($ang), 1) . ',' . round($cy + $maxR * $scale * sin($ang), 1);
                                })->implode(' ');
                            @endphp
                            <polygon points="{{ $ringPts }}" fill="{{ $scale === 1 ? 'rgba(248, 250, 252, 0.65)' : 'none' }}" stroke="#cbd5e1" stroke-width="{{ $scale === 1 ? '1.3' : '0.9' }}" stroke-dasharray="{{ $scale < 1 ? '3 3' : '' }}" />
                            <text x="{{ $cx + 4 }}" y="{{ round($cy - ($maxR * $scale) + 3, 1) }}" fill="#94a3b8" font-size="9" font-weight="700">
                                {{ (int) ($scale * 100) }}%
                            </text>
                        @endforeach

                        {{-- Garis Sumbu --}}
                        @foreach($radarDots as $dot)
                            <line x1="{{ $cx }}" y1="{{ $cy }}" x2="{{ $dot['ax'] }}" y2="{{ $dot['ay'] }}"
                                  :stroke="activeKode === '{{ $dot['kode'] }}' ? '{{ $dot['color'] }}' : '#e2e8f0'"
                                  :stroke-width="activeKode === '{{ $dot['kode'] }}' ? '1.8' : '1'" />
                        @endforeach

                        {{-- Area Poligon Skor Siswa --}}
                        <polygon points="{{ implode(' ', $radarPoints) }}" fill="url(#riasecRadarFill)" stroke="#089bd5" stroke-width="2.5" stroke-linejoin="round" />

                        {{-- Titik & Label Interaktif per Dimensi --}}
                        @foreach($radarDots as $dot)
                            <g class="cursor-pointer"
                               x-on:mouseenter="activeKode = '{{ $dot['kode'] }}'"
                               x-on:click="activeKode = '{{ $dot['kode'] }}'">
                                {{-- Halo aktif --}}
                                <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}"
                                        :r="activeKode === '{{ $dot['kode'] }}' ? 11 : 0"
                                        fill="{{ $dot['color'] }}" fill-opacity="0.18" />
                                {{-- Titik nilai --}}
                                <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}"
                                        :r="activeKode === '{{ $dot['kode'] }}' ? 6.5 : {{ $dot['top'] ? 5 : 4 }}"
                                        fill="{{ $dot['color'] }}" stroke="#ffffff" stroke-width="2" />
                                {{-- Area klik/hover lebih luas di label --}}
                                <rect x="{{ $dot['lx'] - 44 }}" y="{{ $dot['ly'] - 15 }}" width="88" height="30" rx="8"
                                      :fill="activeKode === '{{ $dot['kode'] }}' ? '#f0f9ff' : 'transparent'"
                                      :stroke="activeKode === '{{ $dot['kode'] }}' ? '#bae6fd' : 'transparent'" stroke-width="1" />
                                <text x="{{ $dot['lx'] }}" y="{{ $dot['ly'] - 4 }}" text-anchor="middle" dominant-baseline="middle"
                                      :fill="activeKode === '{{ $dot['kode'] }}' ? '#0369a1' : '{{ $dot['top'] ? '#0f172a' : '#475569' }}'"
                                      font-size="11" font-weight="800">
                                    {{ $dot['nama'] }} ({{ $dot['kode'] }})
                                </text>
                                <text x="{{ $dot['lx'] }}" y="{{ $dot['ly'] + 9 }}" text-anchor="middle" dominant-baseline="middle"
                                      fill="{{ $dot['color'] }}" font-size="10" font-weight="800">
                                    {{ $dot['persen'] }}%{{ $dot['top'] ? ' ★' : '' }}
                                </text>
                            </g>
                        @endforeach
                    </svg>

                    {{-- Panel Info Detail Dimensi Terpilih --}}
                    <div class="w-full mt-1.5 p-2.5 rounded-xl border transition-all"
                         :style="`background-color: ${meta[activeKode].bg_soft}; border-color: ${meta[activeKode].border};`">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg inline-flex items-center justify-center text-xs font-black text-white shadow-2xs"
                                      :style="`background-color: ${meta[activeKode].color};`"
                                      x-text="meta[activeKode].kode"></span>
                                <span class="text-xs font-extrabold text-slate-900" x-text="meta[activeKode].nama + ' · ' + meta[activeKode].label"></span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <template x-if="meta[activeKode].top">
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Top 3</span>
                                </template>
                                <span class="text-xs font-black text-slate-900" x-text="meta[activeKode].persen + '%'"></span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-600 leading-relaxed" x-text="meta[activeKode].desc"></p>
                    </div>
                </div>

                {{-- Chart Diagram Batang Modern dengan Warna Khas Tiap Dimensi --}}
                <div x-show="chartMode === 'bar'" x-cloak class="h-64 flex items-end justify-between gap-3 sm:gap-4 pt-8 pb-3 px-2">
                    @foreach(['R','I','A','S','E','C'] as $kode)
                        @php
                            $skor = $skorPerKode[$kode] ?? 0;
                            $persen = min(100, max(0, round($skor)));
                            $dInfo = $dimensiData[$kode];
                            $isDominan = in_array($kode, $hurufDominan);
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                            <span class="text-[11px] font-black {{ $isDominan ? 'text-slate-900' : 'text-gray-400' }}">
                                {{ $persen }}%
                            </span>
                            <div class="w-full max-w-[44px] rounded-t-xl relative overflow-hidden h-full flex items-end"
                                 style="background-color: {{ $dInfo['bg_soft'] }}; border: 1px solid {{ $dInfo['border'] }};">
                                <div class="w-full rounded-t-xl transition-all duration-700 relative"
                                     style="height: {{ max(6, $persen) }}%; background-color: {{ $dInfo['color'] }};">
                                    @if($isDominan)
                                        <div class="absolute inset-x-0 top-0 h-1 bg-white/40"></div>
                                    @endif
                                </div>
                            </div>
                            <div class="text-center mt-1">
                                <span class="w-6 h-6 rounded-lg inline-flex items-center justify-center text-xs font-black text-white shadow-xs"
                                      style="background-color: {{ $dInfo['color'] }};">
                                    {{ $kode }}
                                </span>
                                <p class="text-[10px] font-bold text-slate-700 mt-1 truncate">{{ $dInfo['nama'] }}</p>
                                @if($isDominan)
                                    <span class="inline-block px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[8px] font-bold rounded mt-0.5">Top</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="text-[11px] text-gray-400 text-center mt-3 pt-3 border-t border-gray-50">
                Pilar berwarna penuh menunjukkan 3 dimensi tertinggi yang membentuk kode dominanmu.
            </p>
        </div>

        {{-- Kolom Kanan: Rincian Hasil Skor Dimensi (Skala 100) --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest block mb-0.5">SKOR DIMENSI</span>
                        <h2 class="text-sm font-bold text-slate-900">Rincian Hasil</h2>
                    </div>
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg">
                        Skala 100
                    </span>
                </div>

                {{-- List 6 Bar Skor --}}
                <div class="space-y-3.5 pt-1">
                    @foreach(['R','I','A','S','E','C'] as $kode)
                        @php
                            $skor = $skorPerKode[$kode] ?? 0;
                            $persen = min(100, max(0, round($skor)));
                            $dInfo = $dimensiData[$kode];
                            $isDominan = in_array($kode, $hurufDominan);
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-md inline-flex items-center justify-center text-[10px] font-black text-white flex-none"
                                          style="background-color: {{ $dInfo['color'] }};">
                                        {{ $kode }}
                                    </span>
                                    <span class="font-bold text-slate-800">{{ $dInfo['nama'] }}</span>
                                    <span class="text-[10px] text-gray-400 hidden sm:inline">&bull; {{ $dInfo['label'] }}</span>
                                </div>
                                <span class="font-black text-slate-900 text-xs">{{ $persen }}</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full overflow-hidden"
                                 style="background-color: {{ $dInfo['bg_soft'] }};">
                                <div class="h-full rounded-full transition-all duration-700"
                                     style="width: {{ $persen }}%; background-color: {{ $dInfo['color'] }};"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                <span>Rata-rata Skor: <strong>{{ count($skorPerKode) > 0 ? round(array_sum($skorPerKode) / count($skorPerKode), 1) : 0 }}</strong></span>
                <span class="text-sky-600 font-bold">Terverifikasi SIAKAD</span>
            </div>
        </div>

    </div>

    {{-- Tiga Tipe Dominan: Kekuatan Utamamu (Sesuai Desain Figma PDF) --}}
    <div class="mb-6">
        <div class="mb-4">
            <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest block mb-0.5">TIGA TIPE DOMINAN</span>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Kekuatan Utamamu</h2>
            <p class="text-xs text-gray-500">Penjelasan karakteristik kepribadian dari tiga dimensi minat tertinggimu</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($hurufDominan as $idx => $kode)
                @php
                    $dInfo = $dimensiData[$kode] ?? [
                        'nama' => 'Dimensi ' . $kode,
                        'label' => 'Karakteristik Minat',
                        'color' => '#0284c7',
                        'bg_soft' => '#e0f2fe',
                        'border' => '#bae6fd',
                        'desc' => 'Menunjukkan potensi dan minat belajar yang kuat pada kelompok dimensi ini.',
                    ];
                @endphp
                <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="w-10 h-10 rounded-xl inline-flex items-center justify-center text-white text-base font-black shadow-xs"
                                  style="background-color: {{ $dInfo['color'] }};">
                                {{ $kode }}
                            </span>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md">
                                Dominan #{{ $idx + 1 }}
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 mb-0.5">{{ $dInfo['nama'] }}</h3>
                        <p class="text-[11px] font-semibold text-sky-600 mb-2">{{ $dInfo['label'] }}</p>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            {{ $dInfo['desc'] }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-[11px]">
                        <span class="text-gray-400">Tingkat Skor:</span>
                        <span class="font-extrabold text-slate-800">{{ $skorPerKode[$kode] ?? 0 }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Call-To-Action (CTA) Banner Menuju Rekomendasi (Sesuai Desain Figma PDF) --}}
    <div class="mb-6 p-5 sm:p-6 rounded-2xl border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
         style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-color: #bae6fd;">
        <div>
            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 mb-1">
                Siap melihat pilihan yang cocok?
            </h3>
            <p class="text-xs text-slate-600">
                Kami telah menyusun 5 rekomendasi {{ $tingkat === 'XII' ? 'program studi & prospek karir' : 'mata pelajaran pilihan' }} berdasarkan profil {{ $kodeHolland }}-mu.
            </p>
        </div>
        @if(in_array($tingkat, ['X', 'XI']))
            <a href="{{ route('siswa.mapel-pilihan', ['sesi' => $sesiTes->id_sesi_tes]) }}"
               class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#089bd5] hover:bg-[#0782b3] shadow-sm transition flex items-center justify-center gap-2 flex-none">
                <span>Lihat Rekomendasi Mapel</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </a>
        @else
            <a href="{{ route('siswa.rekomendasi-prodi', ['sesi' => $sesiTes->id_sesi_tes]) }}"
               class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#089bd5] hover:bg-[#0782b3] shadow-sm transition flex items-center justify-center gap-2 flex-none">
                <span>Lihat Rekomendasi Prodi</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </a>
        @endif
    </div>

    </div>{{-- /max-w-6xl --}}

</x-layouts.admin>
