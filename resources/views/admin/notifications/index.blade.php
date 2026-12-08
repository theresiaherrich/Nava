<x-layouts.admin title="Notifikasi WhatsApp - SIAKAD SMA Negeri 1 Malang">
    @php
        // Pemetaan status -> warna, dipakai untuk status integrasi & status pesan.
        // Disamakan dengan palet dashboard: emerald = baik, amber = pending, rose = gagal/bad.
        $serviceGood    = $statusService === 'READY';
        $serviceUnknown = $statusService === null;

        $serviceChip = $serviceUnknown
            ? ['bg' => 'bg-rose-50 border-rose-200 text-rose-700', 'dot' => 'bg-rose-500']
            : ($serviceGood
                ? ['bg' => 'bg-emerald-50 border-emerald-200 text-[#157A46]', 'dot' => 'bg-emerald-500']
                : ['bg' => 'bg-amber-50 border-amber-200 text-amber-700', 'dot' => 'bg-amber-500']);

        $sendChip = $waAktif
            ? ['bg' => 'bg-emerald-50 border-emerald-200 text-[#157A46]', 'dot' => 'bg-emerald-500']
            : ['bg' => 'bg-amber-50 border-amber-200 text-amber-700', 'dot' => 'bg-amber-500'];

        $statusPillMap = [
            'diterima' => 'bg-emerald-100 text-[#157A46]',
            'gagal'    => 'bg-rose-100 text-rose-700',
            'diproses' => 'bg-amber-100 text-amber-700',
        ];
    @endphp

    <div class="max-w-6xl mx-auto py-3">

        {{-- Breadcrumb Eyebrow (sama dengan dashboard, untuk konsistensi lintas halaman admin) --}}
        <div class="text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · ADMIN PORTAL ORANG TUA
        </div>

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Notifikasi WhatsApp
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5 max-w-md">
                    Riwayat pesan yang dikirim ke orang tua. Pesan dikirim otomatis oleh penjadwal.
                </p>

                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <span class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg border text-[11px] font-semibold font-['Plus_Jakarta_Sans'] {{ $serviceChip['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $serviceChip['dot'] }}"></span>
                        WhatsApp: {{ $serviceUnknown ? 'service tidak terjangkau' : $statusService }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg border text-[11px] font-semibold font-['Plus_Jakarta_Sans'] {{ $sendChip['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $sendChip['dot'] }}"></span>
                        Pengiriman otomatis {{ $waAktif ? 'aktif' : 'nonaktif' }}
                    </span>
                </div>
            </div>

            {{-- Summary cards: Diterima / Gagal (bentuk & bayangan sama persis dengan stat card dashboard) --}}
            <div class="grid grid-cols-2 gap-4 flex-none">
                <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                    <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center flex-none">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#089BD5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.16797 12L9.5013 15.3333L17.8346 7" transform="translate(0 -2)"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Diterima</div>
                        <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                            {{ number_format($diterima, 0, ',', '.') }}
                        </div>
                        <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">Pesan terkirim sukses</div>
                    </div>
                </div>

                <div class="min-h-28 p-5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 flex items-center gap-3.5">
                    <div class="w-11 h-11 bg-rose-50 rounded-xl flex items-center justify-center flex-none">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E11D48" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">Gagal</div>
                        <div class="text-slate-900 text-xl font-bold font-['Plus_Jakarta_Sans'] leading-tight mt-0.5">
                            {{ number_format($failed, 0, ',', '.') }}
                        </div>
                        <div class="text-gray-400 text-[8.5px] font-normal font-['Plus_Jakarta_Sans'] mt-0.5">Perlu dikirim ulang</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= FLASH MESSAGE ================= --}}
        @if (session('wa_pesan'))
            <div class="mb-4 px-4 py-3 rounded-lg border border-emerald-200 bg-emerald-50 text-[#157A46] text-xs font-medium font-['Plus_Jakarta_Sans']">
                {{ session('wa_pesan') }}
            </div>
        @endif
        @if (session('wa_error'))
            <div class="mb-4 px-4 py-3 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 text-xs font-medium font-['Plus_Jakarta_Sans']">
                {{ session('wa_error') }}
            </div>
        @endif

        {{-- ================= TOOLBAR ================= --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <label class="flex items-center gap-2 h-9 px-3 bg-white border border-slate-200 rounded-lg text-slate-400 w-full sm:w-60">
                    <svg class="flex-none" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        name="q" value="{{ request('q') }}" placeholder="Cari nama siswa..." autocomplete="off"
                        class="bg-transparent outline-none text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700 placeholder:text-slate-400 w-full"
                    >
                </label>

                <select name="status" class="h-9 px-3 bg-white border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-600">
                    <option value="">Semua Status</option>
                    @foreach (['diterima' => 'Diterima', 'gagal' => 'Gagal', 'diproses' => 'Diproses'] as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit"
                    class="h-9 px-4 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:brightness-95 transition">
                    Filter
                </button>
            </form>

            <div class="flex items-center gap-2.5 flex-none">
                <form method="POST" action="{{ route('admin.notifications.rekap') }}">
                    @csrf
                    <button
                        class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-50 transition disabled:opacity-40 disabled:cursor-not-allowed"
                        @disabled(!$waAktif || !$waConfigured)>
                        Kirim Rekap Mingguan
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.notifications.send') }}">
                    @csrf
                    <button
                        class="h-9 px-4 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] shadow-sm hover:brightness-95 transition disabled:opacity-40 disabled:cursor-not-allowed"
                        @disabled(!$waAktif || !$waConfigured)>
                        Kirim sekarang
                    </button>
                </form>
            </div>
        </div>

        {{-- ================= TABLE ================= --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Waktu</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Siswa</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Penerima</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Jenis</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Status</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Keterangan</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-3.5 text-slate-700 text-[11.5px] font-['Plus_Jakarta_Sans'] whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-800 text-[11.5px] font-semibold font-['Plus_Jakarta_Sans']">
                                    {{ $log->nama_siswa ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-[11.5px] font-['Plus_Jakarta_Sans']">
                                    <div class="text-slate-800 font-semibold">{{ $log->hubungan ?? '-' }}</div>
                                    <div class="text-slate-400 text-[10px]">{{ $log->nomor_samar }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-md bg-indigo-50 text-[#089BD5] text-[10px] font-bold font-['Plus_Jakarta_Sans']">
                                        {{ ucfirst($log->template) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wide {{ $statusPillMap[$log->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-[11px] font-['Plus_Jakarta_Sans'] max-w-[220px]">
                                    {{ $log->error ?: '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($log->status === 'gagal' && str_starts_with($log->kunci, 'presensi-'))
                                        <form method="POST" action="{{ route('admin.notifications.retry', $log->id) }}">
                                            @csrf
                                            <button class="px-2.5 py-1 rounded-md bg-indigo-50 text-[#089BD5] text-[10px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-indigo-100 transition">
                                                Kirim ulang
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-300 text-[11px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400 text-xs font-['Plus_Jakarta_Sans']">
                                    Belum ada riwayat pengiriman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-5 py-3.5 border-t border-slate-200">
                <span class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">
                    {{ $logs->total() }} pesan ditemukan
                </span>
                <div class="text-[11px] font-['Plus_Jakarta_Sans']">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin>