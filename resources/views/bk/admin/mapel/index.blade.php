<x-layouts.admin title="Mata Pelajaran Pilihan - Admin SIAKAD">

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb & Header --}}
        <div class="mb-6">
            <x-page-label />
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-1">
                <div>
                    <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Mata Pelajaran Pilihan</h1>
                    <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Kelola master mata pelajaran pilihan beserta kode profil RIASEC.</p>
                </div>
                <button type="button" x-data x-on:click="$dispatch('open-modal', 'tambah-mapel')"
                    class="px-4 py-2 bg-[#089BD5] text-white text-xs font-bold font-['Plus_Jakarta_Sans'] rounded-xl hover:bg-[#078ec4] transition flex items-center gap-1.5 w-fit shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" stroke-width="2.5" stroke-linecap="round"></line>
                        <line x1="5" y1="12" x2="19" y2="12" stroke-width="2.5" stroke-linecap="round"></line>
                    </svg>
                    Tambah Mapel Pilihan
                </button>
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

        {{-- Table Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-3 bg-white">
                <div class="relative w-full max-w-xs">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
                    </svg>
                    <input type="search" data-bk-table-search="bk-mapel-table" placeholder="Cari mapel, rumpun, atau kode..."
                        class="w-full pl-9 pr-3 py-1.5 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table id="bk-mapel-table" class="min-w-full">
                    <thead class="bg-gray-50/80 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nama Mata Pelajaran</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Rumpun</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Profil RIASEC</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status Validasi</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($mapel as $i => $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3 text-xs text-gray-400 font-medium">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 text-xs font-mono font-bold text-slate-700">{{ $item->kode }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-800">
                                    {{ $item->nama }}
                                    @if($item->deskripsi)
                                        <p class="text-[10px] text-gray-400 font-normal line-clamp-1 mt-0.5">{{ $item->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ $item->rumpun ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 bg-sky-100 text-sky-800 text-[11px] font-mono font-black rounded-lg tracking-wider">
                                        {{ $item->kode_riasec ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status_validasi === 'tervalidasi')
                                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full">Tervalidasi</span>
                                    @elseif($item->status_validasi === 'menunggu')
                                        <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full">Menunggu</span>
                                    @elseif($item->status_validasi === 'perlu_revisi')
                                        <span class="px-2.5 py-0.5 bg-rose-100 text-rose-800 text-[10px] font-bold rounded-full">Perlu revisi</span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-gray-100 text-gray-700 text-[10px] font-bold rounded-full">{{ ucfirst($item->status_validasi ?? '-') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-lihat-mapel', @js([
                                                'kode' => $item->kode,
                                                'nama' => $item->nama,
                                                'rumpun' => $item->rumpun ?? ($item->kelompok ?? '-'),
                                                'kode_riasec' => $item->kode_riasec ?? '-',
                                                'status' => ucfirst(str_replace('_', ' ', $item->status_validasi ?? '-')),
                                                'deskripsi' => $item->deskripsi ?? '-',
                                            ])); $dispatch('open-modal', 'lihat-mapel')"
                                            title="Lihat Detail" aria-label="Lihat Detail"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-edit-mapel', @js([
                                                'action' => route('admin.mapel.update', $item->id_mapel),
                                                'kode' => $item->kode,
                                                'nama' => $item->nama,
                                                'rumpun' => $item->rumpun,
                                                'kode_riasec' => $item->kode_riasec,
                                                'deskripsi' => $item->deskripsi,
                                            ])); $dispatch('open-modal', 'edit-mapel')"
                                            title="Edit" aria-label="Edit"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </button>
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-hapus-mapel', @js([
                                                'action' => route('admin.mapel.destroy', $item->id_mapel),
                                                'nama' => $item->nama,
                                            ])); $dispatch('open-modal', 'hapus-mapel')"
                                            title="Hapus" aria-label="Hapus"
                                            class="inline-flex items-center justify-center p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-xs text-gray-400">
                                    Belum ada data mata pelajaran pilihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>{{-- /max-w-6xl --}}

    {{-- Pop-up Tambah Mapel Pilihan --}}
    <x-ui.modal name="tambah-mapel" title="Tambah Mata Pelajaran Pilihan" subtitle="Tambahkan data mata pelajaran pilihan baru beserta profil RIASEC." width="max-w-[520px]">
        <form action="{{ route('admin.mapel.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tambah-mapel">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Mata Pelajaran</label>
                <input type="text" name="kode" value="{{ old('kode') }}" required placeholder="Contoh: KODE-FIS"
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono">
                @error('kode') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mata Pelajaran</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Fisika Lanjut"
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                @error('nama') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rumpun</label>
                <input type="text" name="rumpun" value="{{ old('rumpun') }}" required placeholder="Contoh: Sains & Teknologi"
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                @error('rumpun') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Profil RIASEC (3 Huruf Unik)</label>
                <input type="text" name="kode_riasec" value="{{ old('kode_riasec') }}" required maxlength="3" placeholder="Contoh: IRS"
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono tracking-widest">
                <p class="text-[10px] text-gray-400 mt-1">Gunakan kombinasi 3 huruf berbeda dari R, I, A, S, E, C tanpa tanda hubung.</p>
                @error('kode_riasec') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi mata pelajaran dan orientasi pembelajarannya..."
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'tambah-mapel')"
                    class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                    Simpan Mapel
                </button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Pop-up Edit Mapel Pilihan --}}
    <x-ui.modal name="edit-mapel" title="Edit Mata Pelajaran Pilihan" subtitle="Perbarui data mata pelajaran pilihan dan profil RIASEC." width="max-w-[520px]">
        <div x-data="{ form: @js([
                'action' => old('_edit_action', ''),
                'kode' => old('kode', ''),
                'nama' => old('nama', ''),
                'rumpun' => old('rumpun', ''),
                'kode_riasec' => old('kode_riasec', ''),
                'deskripsi' => old('deskripsi', ''),
            ]) }"
            x-on:set-edit-mapel.window="form = $event.detail">
            <form :action="form.action" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-mapel">
                <input type="hidden" name="_edit_action" :value="form.action">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Mata Pelajaran</label>
                    <input type="text" name="kode" x-model="form.kode" required placeholder="Contoh: KODE-FIS"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono">
                    @error('kode') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mata Pelajaran</label>
                    <input type="text" name="nama" x-model="form.nama" required placeholder="Contoh: Fisika Lanjut"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                    @error('nama') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rumpun</label>
                    <input type="text" name="rumpun" x-model="form.rumpun" required placeholder="Contoh: Sains & Teknologi"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                    @error('rumpun') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Profil RIASEC (3 Huruf Unik)</label>
                    <input type="text" name="kode_riasec" x-model="form.kode_riasec" required maxlength="3" placeholder="Contoh: IRS"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono tracking-widest">
                    <p class="text-[10px] text-gray-400 mt-1">Gunakan kombinasi 3 huruf berbeda dari R, I, A, S, E, C tanpa tanda hubung.</p>
                    @error('kode_riasec') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" x-model="form.deskripsi" placeholder="Deskripsi mata pelajaran dan orientasi pembelajarannya..."
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden"></textarea>
                    @error('deskripsi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-mapel')"
                        class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </x-ui.modal>

    {{-- Pop-up Hapus Mapel Pilihan --}}
    <x-ui.modal name="hapus-mapel" title="Hapus Mata Pelajaran" width="max-w-[420px]">
        <div x-data="{ action: '', nama: '' }" x-on:set-hapus-mapel.window="action = $event.detail.action; nama = $event.detail.nama">
            <p class="text-xs text-slate-600 leading-relaxed">
                Apakah Anda yakin ingin menghapus mata pelajaran <strong class="text-slate-900" x-text="nama"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form :action="action" method="POST" class="mt-5 pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                @csrf
                @method('DELETE')
                <button type="button" x-on:click="$dispatch('close-modal', 'hapus-mapel')"
                    class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-bold rounded-xl hover:bg-red-700 transition shadow-sm">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </x-ui.modal>

    @if ($errors->any())
        @if (old('_modal') === 'edit-mapel')
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'edit-mapel'))"></div>
        @else
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'tambah-mapel'))"></div>
        @endif
    @endif

    {{-- Pop-up Lihat Mapel Pilihan --}}
    <x-ui.modal name="lihat-mapel" title="Detail Mata Pelajaran Pilihan" width="max-w-[540px]">
        <div x-data="{ detail: { kode: '', nama: '', rumpun: '', kode_riasec: '', status: '', deskripsi: '' } }"
             x-on:set-lihat-mapel.window="detail = $event.detail"
             class="space-y-3 text-xs">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] font-mono text-gray-400" x-text="detail.kode"></span>
                    <h3 class="text-sm font-bold text-slate-900" x-text="detail.nama"></h3>
                </div>
                <span class="px-2.5 py-1 bg-sky-100 text-sky-800 font-black tracking-widest rounded-lg" x-text="detail.kode_riasec"></span>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-slate-600">
                <span class="px-2 py-0.5 bg-slate-100 rounded-md font-semibold" x-text="detail.rumpun"></span>
                <span class="px-2 py-0.5 bg-slate-100 rounded-md font-semibold" x-text="detail.status"></span>
            </div>
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed" x-text="detail.deskripsi || '-'"></div>
            <div class="pt-2 flex justify-end border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'lihat-mapel')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Tutup</button>
            </div>
        </div>
    </x-ui.modal>

</x-layouts.admin>
