<x-layouts.admin title="Program Studi - Admin SIAKAD">

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb & Header --}}
        <div class="mb-6">
            <x-page-label />
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-1">
                <div>
                    <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Program Studi</h1>
                    <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Kelola master data program studi, profil RIASEC, dan prospek profesi terkait.</p>
                </div>
                <button type="button" x-data x-on:click="$dispatch('open-modal', 'tambah-prodi')"
                    class="px-4 py-2 bg-[#089BD5] text-white text-xs font-bold font-['Plus_Jakarta_Sans'] rounded-xl hover:bg-[#078ec4] transition flex items-center gap-1.5 w-fit shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" stroke-width="2.5" stroke-linecap="round"></line>
                        <line x1="5" y1="12" x2="19" y2="12" stroke-width="2.5" stroke-linecap="round"></line>
                    </svg>
                    Tambah Program Studi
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
                    <input type="search" data-bk-table-search="bk-prodi-table" placeholder="Cari prodi, rumpun, atau profesi..."
                        class="w-full pl-9 pr-3 py-1.5 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table id="bk-prodi-table" class="min-w-full">
                    <thead class="bg-gray-50/80 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nama Program Studi</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Rumpun</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Profil RIASEC</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Profesi Terkait</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status Validasi</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($prodi as $i => $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3 text-xs text-gray-400 font-medium">{{ $i + 1 }}</td>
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
                                    <div class="flex flex-wrap gap-1 max-w-xs">
                                        @forelse($item->profesi as $pf)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 font-semibold text-[10px] rounded-md whitespace-nowrap">{{ $pf->nama }}</span>
                                        @empty
                                            <span class="text-[10px] text-gray-400 italic">-</span>
                                        @endforelse
                                    </div>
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
                                            x-on:click="$dispatch('set-lihat-prodi', @js([
                                                'nama' => $item->nama,
                                                'rumpun' => $item->rumpun ?? '-',
                                                'kode_riasec' => $item->kode_riasec ?? '-',
                                                'status' => ucfirst(str_replace('_', ' ', $item->status_validasi ?? '-')),
                                                'tentang' => $item->tentang ?? '-',
                                                'deskripsi' => $item->deskripsi ?? '-',
                                                'profesi' => $item->profesi->pluck('nama')->values()->all(),
                                            ])); $dispatch('open-modal', 'lihat-prodi')"
                                            title="Lihat Detail" aria-label="Lihat Detail"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-edit-prodi', @js([
                                                'action' => route('admin.prodi.update', $item->id_prodi),
                                                'nama' => $item->nama,
                                                'rumpun' => $item->rumpun,
                                                'kode_riasec' => $item->kode_riasec,
                                                'tentang' => $item->tentang,
                                                'deskripsi' => $item->deskripsi,
                                                'profesi' => $item->profesi->pluck('id_profesi')->map(fn ($id) => (string) $id)->values()->all(),
                                            ])); $dispatch('open-modal', 'edit-prodi')"
                                            title="Edit" aria-label="Edit"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </button>
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-hapus-prodi', @js([
                                                'action' => route('admin.prodi.destroy', $item->id_prodi),
                                                'nama' => $item->nama,
                                            ])); $dispatch('open-modal', 'hapus-prodi')"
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
                                    Belum ada data program studi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>{{-- /max-w-6xl --}}

    {{-- Pop-up Tambah Program Studi --}}
    <x-ui.modal name="tambah-prodi" title="Tambah Program Studi" subtitle="Tambahkan data program studi baru, profil RIASEC, dan prospek profesi." width="max-w-[560px]">
        <form action="{{ route('admin.prodi.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tambah-prodi">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program Studi</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Teknik Informatika"
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                @error('nama') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rumpun Ilmu</label>
                    <input type="text" name="rumpun" value="{{ old('rumpun') }}" placeholder="Contoh: Sains dan Teknologi"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                    @error('rumpun') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Profil RIASEC (3 Huruf)</label>
                    <input type="text" name="kode_riasec" value="{{ old('kode_riasec') }}" required maxlength="3" placeholder="Contoh: IRC"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono tracking-widest">
                    @error('kode_riasec') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="text-[10px] text-gray-400 -mt-2">Gunakan kombinasi 3 huruf berbeda dari R, I, A, S, E, C tanpa tanda hubung.</p>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tentang Program Studi</label>
                <textarea name="tentang" rows="2" placeholder="Fokus kajian utama..."
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">{{ old('tentang') }}</textarea>
                @error('tentang') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi prospek dan kompetensi..."
                    class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Prospek Profesi Terkait</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 border border-gray-200 rounded-xl max-h-40 overflow-y-auto">
                    @forelse($profesiList ?? [] as $pf)
                        <label class="flex items-center gap-2 text-xs text-slate-700 hover:text-[#089BD5] cursor-pointer">
                            <input type="checkbox" name="profesi[]" value="{{ $pf->id_profesi }}"
                                {{ in_array($pf->id_profesi, old('profesi', [])) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-[#089BD5] focus:ring-[#089BD5]">
                            <span class="truncate">{{ $pf->nama }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-gray-400 col-span-3">Belum ada master profesi aktif.</p>
                    @endforelse
                </div>
                @error('profesi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'tambah-prodi')"
                    class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                    Simpan Program Studi
                </button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Pop-up Edit Program Studi --}}
    <x-ui.modal name="edit-prodi" title="Edit Program Studi" subtitle="Perbarui data program studi, profil RIASEC, dan prospek profesi." width="max-w-[560px]">
        <div x-data="{ form: @js([
                'action' => old('_edit_action', ''),
                'nama' => old('nama', ''),
                'rumpun' => old('rumpun', ''),
                'kode_riasec' => old('kode_riasec', ''),
                'tentang' => old('tentang', ''),
                'deskripsi' => old('deskripsi', ''),
                'profesi' => collect(old('profesi', []))->map(fn ($id) => (string) $id)->values()->all(),
            ]) }"
            x-on:set-edit-prodi.window="form = $event.detail">
            <form :action="form.action" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-prodi">
                <input type="hidden" name="_edit_action" :value="form.action">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program Studi</label>
                    <input type="text" name="nama" x-model="form.nama" required placeholder="Contoh: Teknik Informatika"
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                    @error('nama') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rumpun Ilmu</label>
                        <input type="text" name="rumpun" x-model="form.rumpun" placeholder="Contoh: Sains dan Teknologi"
                            class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden">
                        @error('rumpun') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode Profil RIASEC (3 Huruf)</label>
                        <input type="text" name="kode_riasec" x-model="form.kode_riasec" required maxlength="3" placeholder="Contoh: IRC"
                            class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden uppercase font-mono tracking-widest">
                        @error('kode_riasec') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 -mt-2">Gunakan kombinasi 3 huruf berbeda dari R, I, A, S, E, C tanpa tanda hubung.</p>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tentang Program Studi</label>
                    <textarea name="tentang" rows="2" x-model="form.tentang" placeholder="Fokus kajian utama..."
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden"></textarea>
                    @error('tentang') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap</label>
                    <textarea name="deskripsi" rows="3" x-model="form.deskripsi" placeholder="Deskripsi prospek dan kompetensi..."
                        class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-[#089BD5] focus:ring-2 focus:ring-[#089BD5]/20 outline-hidden"></textarea>
                    @error('deskripsi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Prospek Profesi Terkait</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 border border-gray-200 rounded-xl max-h-40 overflow-y-auto">
                        @forelse($profesiList ?? [] as $pf)
                            <label class="flex items-center gap-2 text-xs text-slate-700 hover:text-[#089BD5] cursor-pointer">
                                <input type="checkbox" name="profesi[]" value="{{ $pf->id_profesi }}" x-model="form.profesi"
                                    class="rounded border-gray-300 text-[#089BD5] focus:ring-[#089BD5]">
                                <span class="truncate">{{ $pf->nama }}</span>
                            </label>
                        @empty
                            <p class="text-xs text-gray-400 col-span-3">Belum ada master profesi aktif.</p>
                        @endforelse
                    </div>
                    @error('profesi') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-prodi')"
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

    {{-- Pop-up Hapus Program Studi --}}
    <x-ui.modal name="hapus-prodi" title="Hapus Program Studi" width="max-w-[420px]">
        <div x-data="{ action: '', nama: '' }" x-on:set-hapus-prodi.window="action = $event.detail.action; nama = $event.detail.nama">
            <p class="text-xs text-slate-600 leading-relaxed">
                Apakah Anda yakin ingin menghapus program studi <strong class="text-slate-900" x-text="nama"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form :action="action" method="POST" class="mt-5 pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                @csrf
                @method('DELETE')
                <button type="button" x-on:click="$dispatch('close-modal', 'hapus-prodi')"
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
        @if (old('_modal') === 'edit-prodi')
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'edit-prodi'))"></div>
        @else
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'tambah-prodi'))"></div>
        @endif
    @endif

    {{-- Pop-up Lihat Prodi --}}
    <x-ui.modal name="lihat-prodi" title="Detail Program Studi" width="max-w-[560px]">
        <div x-data="{ detail: { nama: '', rumpun: '', kode_riasec: '', status: '', tentang: '', deskripsi: '', profesi: [] } }"
             x-on:set-lihat-prodi.window="detail = $event.detail"
             class="space-y-3 text-xs">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900" x-text="detail.nama"></h3>
                    <span class="text-[11px] text-gray-500" x-text="detail.rumpun + ' · ' + detail.status"></span>
                </div>
                <span class="px-2.5 py-1 bg-sky-100 text-sky-800 font-black tracking-widest rounded-lg" x-text="detail.kode_riasec"></span>
            </div>
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed space-y-1.5">
                <p x-show="detail.tentang && detail.tentang !== '-'" x-text="detail.tentang"></p>
                <p x-show="detail.deskripsi && detail.deskripsi !== '-'" class="text-slate-600" x-text="detail.deskripsi"></p>
            </div>
            <div x-show="detail.profesi && detail.profesi.length">
                <p class="text-[11px] font-bold text-slate-700 mb-1.5">Profesi Terkait</p>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="p in detail.profesi" :key="p">
                        <span class="px-2 py-0.5 bg-sky-100/80 text-sky-800 border border-sky-200 font-semibold text-[10px] rounded-md" x-text="p"></span>
                    </template>
                </div>
            </div>
            <div class="pt-2 flex justify-end border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'lihat-prodi')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Tutup</button>
            </div>
        </div>
    </x-ui.modal>

</x-layouts.admin>
