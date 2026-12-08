<x-layouts.admin title="Dashboard Admin - SIAKAD SMA Negeri 1 Malang">
    @php
        $namaAdmin = auth()->user()?->name ?? auth()->user()?->username ?? 'Administrator';

        $jam = (int) now()->format('H');
        $greeting = $greeting ?? ($jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam')));

        $semesterNama = match (strtoupper((string) data_get($semester ?? null, 'nama', ''))) {
            'GASAL' => 'Ganjil',
            'GENAP' => 'Genap',
            default => data_get($semester ?? null, 'nama') ?: 'Ganjil',
        };
        $tahunAjaran = data_get($semester ?? null, 'tahun_ajaran')
            ?? data_get($semester ?? null, 'tahunAjaran.nama')
            ?? '2026/2027';
        $tanggalHariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y');

        // Ganti nama route ini kalau halaman relasi admin A4 memakai nama lain
        $linkRelasi = \Illuminate\Support\Facades\Route::has('admin.relasi.index') ? route('admin.relasi.index') : '#';

        $statCards = [
            [
                'label' => 'Total Akun Orang Tua',
                'nilai' => number_format($accounts, 0, ',', '.'),
                'catatan' => 'Akun dengan role ORANG_TUA',
                'bg' => 'bg-indigo-50', 'warna' => '#089BD5',
                'ikon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
            ],
            [
                'label' => 'Siswa Terhubung',
                'nilai' => number_format($verifiedStudents, 0, ',', '.'),
                'catatan' => 'Siswa dengan relasi terverifikasi',
                'bg' => 'bg-purple-50', 'warna' => '#8B4FE6',
                'ikon' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
            ],
            [
                'label' => 'Menunggu Verifikasi',
                'nilai' => number_format($pendingRelations, 0, ',', '.'),
                'catatan' => 'Relasi yang perlu ditinjau admin',
                'bg' => 'bg-amber-50', 'warna' => '#F59E0B',
                'ikon' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            ],
            [
                'label' => 'Notifikasi Gagal',
                'nilai' => $failedNotifications === null ? '—' : number_format($failedNotifications, 0, ',', '.'),
                'catatan' => $failedNotifications === null ? 'Riwayat pesan belum tersedia' : 'Pesan WhatsApp gagal terkirim',
                'bg' => 'bg-rose-50', 'warna' => '#E11D48',
                'ikon' => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/>',
            ],
        ];
    @endphp

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb Eyebrow --}}
        <div class="text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · ADMIN PORTAL ORANG TUA
        </div>

        {{-- Header Greeting & Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Selamat {{ $greeting }}, {{ $namaAdmin }}
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">
                    Berikut ringkasan pengelolaan Portal Orang Tua hari ini.
                </p>
            </div>
            <div class="flex-none">
                <span class="inline-flex items-center gap-1.5 h-8 px-3 bg-white border border-[#d5dce5] rounded-lg text-xs text-[#3b4658] whitespace-nowrap">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <span>Hari ini · <strong class="font-bold text-slate-900">{{ $tanggalHariIni }}</strong></span>
                </span>
            </div>
        </div>

     
        {{-- 4 Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
            @foreach ($statCards as $kartu)
                <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                    <div class="w-11 h-11 {{ $kartu['bg'] }} rounded-xl flex items-center justify-center flex-none">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $kartu['warna'] }}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            {!! $kartu['ikon'] !!}
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">{{ $kartu['label'] }}</div>
                        <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                            {{ $kartu['nilai'] }}
                        </div>
                        <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                            {{ $kartu['catatan'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Status Integrasi Sistem (lebar penuh) --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col overflow-hidden mb-5">
            <div class="h-16 px-5 py-4 border-b-[0.80px] border-slate-200 flex justify-between items-center">
                <div>
                    <div class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                        Status Integrasi Sistem
                    </div>
                    <!-- <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Ketersediaan tabel sumber data pada database Nava
                    </div> -->
                </div>
                <span class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] hidden sm:block">
                    Dicek saat halaman dibuka
                </span>
            </div>

            <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($integrations as $item)
                    @php $tersedia = $item['status'] === 'Tersedia'; @endphp
                    <div class="px-5 py-4 bg-slate-50 rounded-xl outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider">
                                {{ $item['label'] }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] {{ $tersedia ? 'bg-emerald-100 text-[#157A46]' : 'bg-amber-100 text-amber-700' }}">
                                {{ $item['status'] }}
                            </span>
                        </div>
                        <div class="text-slate-800 text-[12px] font-bold font-['Plus_Jakarta_Sans'] leading-snug">
                            {{ $item['detail'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 pb-5 text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans']">
                Integrasi layanan eksternal tidak diuji dari halaman ini.
            </div>
        </div>

        {{-- Aktivitas Terbaru (di bawah Status Integrasi, lebar penuh) --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex flex-col justify-start overflow-hidden">
            <div class="h-16 px-5 py-4 border-b-[0.80px] border-slate-200 flex justify-between items-center">
                <div>
                    <div class="text-slate-800 text-xs font-semibold font-['Plus_Jakarta_Sans'] leading-tight">
                        Aktivitas Terbaru
                    </div>
                    <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">
                        Catatan dari log_aktivitas
                    </div>
                </div>
                <span class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans'] hidden sm:block">
                    Menampilkan {{ min($recent->count(), 4) }} entri terakhir
                </span>
            </div>

            <div class="p-5 flex flex-col divide-y divide-slate-100">
                @forelse ($recent->take(4) as $item)
                    @php
                        $aksi = strtoupper((string) $item->aksi);
                        $tipe = str_contains($aksi, 'GAGAL') ? 'red'
                            : ((str_contains($aksi, 'VERIFIKASI') || str_contains($aksi, 'SETUJU')) ? 'green' : 'blue');
                        $waktuLabel = $item->created_at
                            ? \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMM Y, HH.mm') . ' WIB'
                            : '-';
                    @endphp
                    <div class="py-3 flex items-start gap-3">
                        @if ($tipe === 'green')
                            <div class="w-9 h-9 bg-emerald-50 rounded-[10px] flex items-center justify-center flex-none">
                                <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.16797 10L7.5013 13.3333L15.8346 5" stroke="#157A46" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        @elseif ($tipe === 'red')
                            <div class="w-9 h-9 bg-rose-50 rounded-[10px] flex items-center justify-center flex-none">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E11D48" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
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
                                {{ str($item->aksi)->replace('_', ' ')->title() }}
                            </div>
                            <div class="text-slate-500 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5 truncate">
                                {{ $item->nama_entitas }} #{{ $item->entitas_id }} · {{ $item->username ?? 'Pengguna' }}
                            </div>
                        </div>

                        <div class="text-slate-400 text-[8px] font-normal font-['Plus_Jakarta_Sans'] whitespace-nowrap text-right pt-0.5">
                            {{ $waktuLabel }}
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        Belum ada catatan aktivitas pada log_aktivitas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>