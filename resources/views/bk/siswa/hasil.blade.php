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
            <div class="flex items-center gap-2.5 flex-none">
                <a href="{{ route('siswa.hasil.pdf', request()->only('sesi')) }}"
                    class="px-4 py-2 bg-[#089bd5] hover:bg-[#0782b3] rounded-xl text-white text-xs font-bold font-['Plus_Jakarta_Sans'] transition flex items-center gap-1.5 w-fit shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Unduh PDF
                </a>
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

    {{-- Hero Banner: Sesuai Desain Figma PDF (Gradient Biru Kaya) --}}
    <div class="mb-6 p-6 sm:p-8 rounded-2xl text-white shadow-md relative overflow-hidden"
         style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 50%, #075985 100%);">
        {{-- Background decorative glow --}}
        <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full pointer-events-none"
             style="background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);"></div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4 relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide uppercase"
                  style="background-color: #d1fae5; color: #065f46;">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
                TES SELESAI
            </span>
            <div class="flex items-center gap-3 self-start sm:self-auto">
                <span class="text-[10px] font-bold uppercase tracking-widest text-sky-200">KODE RIASEC</span>
                <span class="px-3.5 py-1 text-xl sm:text-2xl font-black font-mono tracking-widest rounded-xl text-white shadow-xs"
                      style="background: rgba(255, 255, 255, 0.22); border: 1px solid rgba(255, 255, 255, 0.4); backdrop-filter: blur(4px);">
                    {{ $kodeHolland ?: 'â€”' }}
                </span>
            </div>
        </div>

        <div class="relative z-10 max-w-2xl">
            <h2 class="text-xl sm:text-2xl font-black text-white mb-2 leading-tight">
                Profil dominanmu adalah {{ $namaDominanString }}
            </h2>
            <p class="text-xs sm:text-sm text-sky-100 leading-relaxed font-medium">
                Kamu memiliki kombinasi potensi unik yang mencerminkan cara berpikir analitis, kreativitas dalam pemecahan masalah, serta orientasi kerja sama yang kuat untuk mendukung masa depanmu.
            </p>
        </div>
    </div>

    {{-- Grid 2 Kolom: Visualisasi & Skor Dimensi (Sesuai Desain Figma PDF) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Kolom Kiri: Visualisasi Peta Minat RIASEC --}}
        @php
            $radarOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
            $cx = 140;
            $cy = 122;
            $maxR = 78;
            $radarPoints = [];
            $radarDots = [];
            foreach ($radarOrder as $idx => $kode) {
                $angle = deg2rad(-90 + ($idx * 60));
                $val = min(100, max(12, round($skorPerKode[$kode] ?? 0)));
                $r = $maxR * ($val / 100);
                $px = round($cx + $r * cos($angle), 1);
                $py = round($cy + $r * sin($angle), 1);
                $radarPoints[] = "{$px},{$py}";
                $lx = round($cx + ($maxR + 22) * cos($angle), 1);
                $ly = round($cy + ($maxR + 20) * sin($angle), 1);
                $radarDots[] = [
                    'kode' => $kode,
                    'x' => $px,
                    'y' => $py,
                    'ax' => round($cx + $maxR * cos($angle), 1),
                    'ay' => round($cy + $maxR * sin($angle), 1),
                    'lx' => $lx,
                    'ly' => $ly,
                    'persen' => min(100, max(0, round($skorPerKode[$kode] ?? 0))),
                    'color' => $dimensiData[$kode]['color'],
                    'top' => in_array($kode, $hurufDominan),
                ];
            }
        @endphp
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between" x-data="{ chartMode: 'radar' }">
            <div>
                <div class="flex items-center justify-between mb-4 gap-2">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-widest block mb-0.5">VISUALISASI</span>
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

                {{-- Chart Hexagon / Radar RIASEC --}}
                <div x-show="chartMode === 'radar'" class="flex items-center justify-center py-1">
                    <svg viewBox="0 0 280 245" class="w-full max-w-[290px] h-64" role="img" aria-label="Diagram Hexagon RIASEC">
                        @foreach([0.33, 0.66, 1] as $scale)
                            @php
                                $ringPts = collect($radarOrder)->values()->map(function ($k, $idx) use ($cx, $cy, $maxR, $scale) {
                                    $ang = deg2rad(-90 + ($idx * 60));
                                    return round($cx + $maxR * $scale * cos($ang), 1) . ',' . round($cy + $maxR * $scale * sin($ang), 1);
                                })->implode(' ');
                            @endphp
                            <polygon points="{{ $ringPts }}" fill="none" stroke="#e2e8f0" stroke-width="1" />
                        @endforeach
                        @foreach($radarDots as $dot)
                            <line x1="{{ $cx }}" y1="{{ $cy }}" x2="{{ $dot['ax'] }}" y2="{{ $dot['ay'] }}" stroke="#e2e8f0" stroke-width="1" />
                        @endforeach
                        <polygon points="{{ implode(' ', $radarPoints) }}" fill="rgba(8, 155, 213, 0.20)" stroke="#089bd5" stroke-width="2.5" stroke-linejoin="round" />
                        @foreach($radarDots as $dot)
                            <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}" r="{{ $dot['top'] ? 5 : 3.5 }}" fill="{{ $dot['color'] }}" stroke="#ffffff" stroke-width="1.5" />
                            <text x="{{ $dot['lx'] }}" y="{{ $dot['ly'] }}" text-anchor="middle" dominant-baseline="middle"
                                  fill="{{ $dot['top'] ? '#0f172a' : '#64748b' }}" font-size="11" font-weight="800">
                                {{ $dot['kode'] }} ({{ $dot['persen'] }}%)
                            </text>
                        @endforeach
                    </svg>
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
               class="px-5 py-2.5 rounded-xl text-xs font-bold text-white shadow-sm hover:opacity-95 transition flex items-center justify-center gap-2 flex-none"
               style="background-color: #0284c7;">
                <span>Lihat Rekomendasi Mapel</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </a>
        @else
            <a href="{{ route('siswa.rekomendasi-prodi', ['sesi' => $sesiTes->id_sesi_tes]) }}"
               class="px-5 py-2.5 rounded-xl text-xs font-bold text-white shadow-sm hover:opacity-95 transition flex items-center justify-center gap-2 flex-none"
               style="background-color: #0284c7;">
                <span>Lihat Rekomendasi Prodi</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></polyline>
                </svg>
            </a>
        @endif
    </div>

    </div>{{-- /max-w-6xl --}}

</x-layouts.admin>
