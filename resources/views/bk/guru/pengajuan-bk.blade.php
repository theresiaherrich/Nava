<x-layouts.admin title="Pengajuan BK - SIAKAD SMAN 1 Malang">

    <div class="w-full py-3">

    {{-- Breadcrumb & Header --}}
    <div class="mb-6">
        <x-page-label />
        <div class="mt-1">
            <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Pengajuan BK</h1>
            <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Daftar pengajuan bimbingan dan konseling dari siswa.</p>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs font-semibold text-emerald-700">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-4">
        <form method="GET" action="{{ route('bk.pengajuan') }}" class="flex flex-wrap gap-3 items-center">
            {{-- Search --}}
            <div class="relative flex-1 min-w-[180px]">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" stroke-width="2"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / topik..."
                    class="w-full pl-9 border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>

            {{-- Filter Status --}}
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                <option value="">Semua Status</option>
                <option value="menunggu"    {{ request('status') === 'menunggu'    ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses"    {{ request('status') === 'diproses'    ? 'selected' : '' }}>Diproses</option>
                <option value="dijadwalkan" {{ request('status') === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-[#009bf2] text-white text-xs font-bold rounded-xl hover:bg-blue-600 transition">
                Filter
            </button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('bk.pengajuan') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50/80 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Topik</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($data as $i => $item)
                        @php
                            $namaSiswa = $item->siswa->nama ?? $item->nama_siswa ?? '-';
                            $initials = collect(explode(' ', $namaSiswa))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                            $status = strtolower($item->status ?? '');
                            $badgeMap = [
                                'menunggu'    => 'bg-amber-100/80 text-amber-800',
                                'diproses'    => 'bg-sky-100/80 text-sky-800',
                                'dijadwalkan' => 'bg-purple-100/80 text-purple-800',
                                'selesai'     => 'bg-emerald-100/80 text-emerald-800',
                                'ditolak'     => 'bg-red-100/80 text-red-800',
                            ];
                            $badgeClass = $badgeMap[$status] ?? 'bg-gray-100 text-gray-700';
                            $statusLabel = ucfirst($status);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $data->firstItem() + $i }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#009bf2] text-white flex items-center justify-center text-xs font-bold flex-none">
                                        {{ $initials }}
                                    </div>
                                    <span class="text-xs font-semibold text-gray-800">{{ $namaSiswa }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-800">{{ $item->siswa?->riwayatKelasAktif?->kelas?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-800 max-w-[160px] truncate" title="{{ $item->topik ?? '-' }}">{{ $item->topik ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-800">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 {{ $badgeClass }} text-[10px] font-bold rounded-full">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-4 py-3 align-middle">
                                @php
                                    $defaultJadwal = '';
                                    if (!empty($item->tanggal_bimbingan)) {
                                        $tgl = \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('Y-m-d');
                                        $jam = substr($item->jam_bimbingan ?? '08:00:00', 0, 5);
                                        $defaultJadwal = $tgl . 'T' . $jam;
                                    }
                                @endphp
                                <button type="button" x-data
                                    x-on:click="$dispatch('set-tindak-lanjut', @js([
                                        'action' => route('bk.pengajuan.update', $item->getKey()),
                                        'kode' => 'BK-' . str_pad($item->getKey(), 4, '0', STR_PAD_LEFT),
                                        'siswa' => $namaSiswa,
                                        'kelas' => $item->siswa?->riwayatKelasAktif?->kelas?->nama ?? '-',
                                        'topik' => $item->topik ?? '-',
                                        'deskripsi' => $item->deskripsi ?? '-',
                                        'waktu' => $item->created_at ? \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-',
                                        'status' => $status === 'menunggu' ? '' : $status,
                                        'jadwal_bimbingan' => $defaultJadwal,
                                        'balasan' => $item->balasan ?? '',
                                    ])); $dispatch('open-modal', 'tindak-lanjut')"
                                    title="Tindak Lanjut" aria-label="Tindak Lanjut"
                                    class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-xs font-medium">Belum ada pengajuan BK</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($data->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
                <p class="text-[11px] text-gray-500">
                    Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }} data
                </p>
                <div class="flex gap-1">
                    {{ $data->appends(request()->query())->links('vendor.pagination.simple-tailwind') }}
                </div>
            </div>
        @endif
    </div>

    </div>{{-- /w-full --}}

    {{-- Pop-up Tindak Lanjut Pengajuan BK --}}
    <x-ui.modal name="tindak-lanjut" title="Tindak Lanjut Pengajuan BK" subtitle="Perbarui status, jadwal, dan catatan bimbingan siswa." width="max-w-[580px]">
        <div x-data="{ form: @js([
                'action' => old('_edit_action', ''),
                'kode' => old('_edit_kode', ''),
                'siswa' => old('_edit_siswa', ''),
                'kelas' => old('_edit_kelas', ''),
                'topik' => old('_edit_topik', ''),
                'deskripsi' => old('_edit_deskripsi', ''),
                'waktu' => old('_edit_waktu', ''),
                'status' => old('status', ''),
                'jadwal_bimbingan' => old('jadwal_bimbingan', ''),
                'balasan' => old('balasan', ''),
            ]) }"
            x-on:set-tindak-lanjut.window="form = $event.detail">

            {{-- Ringkasan Pengajuan --}}
            <div class="mb-4 p-3.5 bg-gray-50 border border-gray-200/80 rounded-xl space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold text-slate-900" x-text="form.siswa"></p>
                        <p class="text-[11px] text-gray-500">
                            <span x-text="form.kelas"></span> &middot; <span x-text="form.waktu"></span>
                        </p>
                    </div>
                    <span class="px-2.5 py-0.5 bg-sky-50 text-[#0b78bd] border border-sky-200 text-[10px] font-bold rounded-lg" x-text="form.kode"></span>
                </div>
                <div class="pt-2 border-t border-gray-200/70">
                    <p class="text-[11px] font-bold text-slate-800" x-text="form.topik"></p>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed" x-text="form.deskripsi"></p>
                </div>
            </div>

            <form method="POST" :action="form.action" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_edit_action" :value="form.action">
                <input type="hidden" name="_edit_kode" :value="form.kode">
                <input type="hidden" name="_edit_siswa" :value="form.siswa">
                <input type="hidden" name="_edit_kelas" :value="form.kelas">
                <input type="hidden" name="_edit_topik" :value="form.topik">
                <input type="hidden" name="_edit_deskripsi" :value="form.deskripsi">
                <input type="hidden" name="_edit_waktu" :value="form.waktu">

                <div>
                    <label for="tl-status" class="block text-xs font-bold text-gray-700 mb-1">
                        Status Pengajuan <span class="text-red-500">*</span>
                    </label>
                    <select id="tl-status" name="status" x-model="form.status" required
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('status') border-red-400 @enderror">
                        <option value="">— Pilih Status —</option>
                        <option value="diproses">Diproses</option>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                    @error('status') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div x-show="form.status === 'dijadwalkan'" x-cloak>
                    <label for="tl-jadwal" class="block text-xs font-bold text-gray-700 mb-1">
                        Jadwal Bimbingan <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="tl-jadwal" name="jadwal_bimbingan"
                        x-model="form.jadwal_bimbingan" :required="form.status === 'dijadwalkan'"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('jadwal_bimbingan') border-red-400 @enderror">
                    @error('jadwal_bimbingan') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tl-balasan" class="block text-xs font-bold text-gray-700 mb-1">
                        Balasan / Catatan
                        <span class="text-red-500" x-show="['selesai', 'ditolak'].includes(form.status)">*</span>
                    </label>
                    <textarea id="tl-balasan" name="balasan" rows="3" x-model="form.balasan"
                        :required="['selesai', 'ditolak'].includes(form.status)"
                        placeholder="Tulis catatan, jadwal, atau alasan penolakan..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] resize-none @error('balasan') border-red-400 @enderror"></textarea>
                    @error('balasan') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" x-on:click="$dispatch('close-modal', 'tindak-lanjut')"
                        class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                        Simpan Tindak Lanjut
                    </button>
                </div>
            </form>
        </div>
    </x-ui.modal>

    @if ($errors->any())
        <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'tindak-lanjut'))"></div>
    @endif

</x-layouts.admin>
