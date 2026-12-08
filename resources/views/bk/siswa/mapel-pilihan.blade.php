<x-layouts.admin title="Rekomendasi Mapel Pilihan - Peminatan & Konseling">

    <div class="max-w-6xl mx-auto py-3">

    {{-- Breadcrumb & Header --}}
    <div class="mb-6">
        <x-page-label />
        <div class="mt-1">
            <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Rekomendasi Mata Pelajaran Pilihan</h1>
            <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Daftar rekomendasi mapel pilihan berdasarkan hasil asesmen minat RIASEC Kelas X kamu.</p>
        </div>
    </div>

    {{-- Banner Kelas Info --}}
    <div class="mb-5 p-4 sm:p-5 rounded-2xl text-white shadow-sm relative overflow-hidden"
         style="background: linear-gradient(to bottom right, #09A3DE, #089BD5, #0688BC);">
        <span class="pointer-events-none absolute -top-16 -right-12 w-48 h-48 rounded-full bg-white/15" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-20 right-24 w-36 h-36 rounded-full border border-white/20" aria-hidden="true"></span>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative z-10">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-white text-[#089BD5] flex items-center justify-center font-black text-base shadow-sm flex-none">
                    {{ $tingkat ?? 'X' }}
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-white/90 block mb-0.5">
                        INFORMASI KELAS {{ $tingkat ?? 'X' }}
                    </span>
                    <p class="text-sm sm:text-base font-black text-white leading-tight">Pemetaan Minat Mata Pelajaran Pilihan</p>
                    <p class="text-xs text-sky-50 mt-0.5">
                        @if(($tingkat ?? 'X') === 'X')
                            Rekomendasi mata pelajaran pilihan berdasarkan hasil asesmen minat RIASEC kamu saat ini.
                        @else
                            Riwayat rekomendasi mata pelajaran pilihan berdasarkan hasil asesmen minat saat Kelas X.
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex-none bg-white rounded-xl px-4 py-2 shadow-md ring-2 ring-white/25 flex flex-col items-start sm:items-center justify-center">
                <span class="text-[9px] font-extrabold uppercase tracking-widest text-slate-400">KODE RIASEC</span>
                <span class="text-lg font-black font-mono tracking-widest text-[#089BD5]">
                    {{ $sesiTesX->kode_dominan ?? $sesiTesX->kode_holland ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Daftar Rekomendasi Mapel --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mb-6">
        <div class="mb-5">
            <span class="text-[10px] font-bold uppercase tracking-widest block mb-0.5" style="color: #0284c7;">
                REKOMENDASI TERBAIK
            </span>
            <h2 class="text-base font-bold text-slate-900">5 Rekomendasi Mata Pelajaran Pilihan</h2>
            <p class="text-xs text-gray-400">Mata pelajaran yang paling sesuai dengan karakteristik dan potensi belajarmu</p>
        </div>

        <div class="space-y-4">
            @forelse($rekomendasiMapel as $mapel)
                @php
                    $deskripsiMapel = $mapel->deskripsi ?? \App\Services\MapelDetailHelper::getDeskripsi($mapel->nama, null, $mapel->rumpun ?? null);
                @endphp
                <div class="p-5 rounded-2xl border space-y-3.5"
                     style="background-color: #f8fafc; border-color: #e2e8f0;">

                    {{-- Header Rekomendasi --}}
                    <div class="flex items-center justify-between gap-3 flex-wrap sm:flex-nowrap">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl text-white flex items-center justify-center font-black text-sm flex-none shadow-2xs"
                                 style="background-color: #0284c7;">
                                {{ $mapel->peringkat ?? $loop->iteration }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">{{ $mapel->nama }}</h3>
                                    @if(!empty($mapel->kode))
                                        <span class="px-2 py-0.5 text-[9px] font-semibold font-mono rounded bg-slate-200/70 text-slate-600">
                                            {{ $mapel->kode }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[10px] text-gray-500 mt-0.5">{{ $mapel->rumpun ?? 'Mapel Pilihan' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-none">
                            @if(!empty($mapel->kode_riasec))
                                <span class="px-2.5 py-0.5 text-[10px] font-bold font-mono rounded-full border shadow-2xs"
                                      style="background-color: #e0f2fe; color: #0284c7; border-color: #bae6fd;">
                                    RIASEC: {{ $mapel->kode_riasec }}
                                </span>
                            @endif
                            @if(isset($mapel->skor))
                                <span class="px-2.5 py-1 text-[11px] font-extrabold rounded-lg border shadow-2xs"
                                      style="background-color: #ecfdf5; color: #047857; border-color: #a7f3d0;">
                                    {{ round($mapel->skor, 1) }}% Match
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Deskripsi Ringkas & Relevan --}}
                    @if(!empty($deskripsiMapel))
                        <p class="text-xs text-slate-700 leading-relaxed bg-white/80 p-3.5 rounded-xl border border-sky-100">
                            {{ $deskripsiMapel }}
                        </p>
                    @endif

                    {{-- Aksi Konsultasi --}}
                    <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-500">
                            Selaras dengan profil minat RIASEC kamu
                        </span>
                        <a href="{{ route('siswa.pengajuan-bk', ['topik' => 'Konsultasi pilihan mata pelajaran']) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition flex-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>Konsultasi BK</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 text-gray-400">
                    <p class="text-xs">Rekomendasi mapel belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    </div>{{-- /max-w-6xl --}}

</x-layouts.admin>
