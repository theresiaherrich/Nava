<x-layouts.admin title="Dimensi RIASEC - Admin SIAKAD">

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb & Header --}}
        <div class="mb-6">
            <x-page-label />
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-1">
                <div>
                    <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Dimensi RIASEC</h1>
                    <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Daftar 6 dimensi kepribadian Holland (RIASEC).</p>
                </div>
                <button type="button" x-data x-on:click="$dispatch('open-modal', 'tambah-dimensi')"
                    class="px-4 py-2 bg-[#089BD5] text-white text-xs font-bold font-['Plus_Jakarta_Sans'] rounded-xl hover:bg-[#078ec4] transition flex items-center gap-1.5 w-fit shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" stroke-width="2.5" stroke-linecap="round"></line>
                        <line x1="5" y1="12" x2="19" y2="12" stroke-width="2.5" stroke-linecap="round"></line>
                    </svg>
                    Tambah Dimensi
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

        {{-- Error Alert --}}
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500 flex-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs font-semibold text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Table Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50/80 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-16">Kode</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($dimensi as $i => $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-sky-100 text-sky-800 text-[10px] font-bold rounded-lg tracking-widest">
                                        {{ $item->kode }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-800 font-semibold">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-lihat-dimensi', @js([
                                                'kode' => $item->kode,
                                                'nama' => $item->nama,
                                                'deskripsi' => $item->deskripsi,
                                            ])); $dispatch('open-modal', 'lihat-dimensi')"
                                            title="Lihat Detail" aria-label="Lihat Detail"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-edit-dimensi', @js([
                                                'action' => route('admin.dimensi.update', $item->id_dimensi),
                                                'kode' => $item->kode,
                                                'nama' => $item->nama,
                                                'deskripsi' => $item->deskripsi,
                                            ])); $dispatch('open-modal', 'edit-dimensi')"
                                            title="Edit" aria-label="Edit"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2 text-gray-400">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-xs font-medium">Tidak ada data dimensi</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>{{-- /max-w-6xl --}}

    {{-- Pop-up Tambah Dimensi --}}
    <x-ui.modal name="tambah-dimensi" title="Tambah Dimensi" subtitle="Tambahkan data dimensi kepribadian RIASEC baru." width="max-w-[520px]">
        <form method="POST" action="{{ route('admin.dimensi.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tambah-dimensi">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="dim-kode" class="block text-xs font-semibold text-gray-700 mb-1">
                        Kode Dimensi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="dim-kode" name="kode" value="{{ old('kode') }}" maxlength="30" required
                        placeholder="Contoh: R"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 uppercase focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('kode') border-red-400 @enderror">
                    @error('kode') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="dim-nama" class="block text-xs font-semibold text-gray-700 mb-1">
                        Nama Dimensi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="dim-nama" name="nama" value="{{ old('nama') }}" maxlength="120" required
                        placeholder="Contoh: Realistic"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('nama') border-red-400 @enderror">
                    @error('nama') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="dim-deskripsi" class="block text-xs font-semibold text-gray-700 mb-1">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea id="dim-deskripsi" name="deskripsi" rows="4" minlength="10" required
                    placeholder="Masukkan deskripsi dimensi (minimal 10 karakter)..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'tambah-dimensi')"
                    class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                    Simpan Dimensi
                </button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Pop-up Edit Dimensi --}}
    <x-ui.modal name="edit-dimensi" title="Edit Dimensi" subtitle="Perbarui deskripsi dimensi RIASEC." width="max-w-[520px]">
        <div x-data="{ form: @js(['action' => old('_edit_action', ''), 'kode' => old('_edit_kode', ''), 'nama' => old('_edit_nama', ''), 'deskripsi' => old('deskripsi', '')]) }"
             x-on:set-edit-dimensi.window="form = $event.detail">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 p-3.5 bg-gray-50 rounded-xl border border-gray-100">
                <div>
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide mb-0.5">Kode</p>
                    <p class="text-sm font-extrabold text-[#089BD5] tracking-widest" x-text="form.kode"></p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide mb-0.5">Nama</p>
                    <p class="text-sm font-bold text-[#0f1b33]" x-text="form.nama"></p>
                </div>
            </div>

            <form method="POST" :action="form.action" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-dimensi">
                <input type="hidden" name="_edit_action" :value="form.action">
                <input type="hidden" name="_edit_kode" :value="form.kode">
                <input type="hidden" name="_edit_nama" :value="form.nama">

                <div>
                    <label for="edit-dim-deskripsi" class="block text-xs font-semibold text-gray-700 mb-1">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea id="edit-dim-deskripsi" name="deskripsi" rows="4" minlength="10" required
                        x-model="form.deskripsi"
                        placeholder="Masukkan deskripsi dimensi (minimal 10 karakter)..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('deskripsi') border-red-400 @enderror"></textarea>
                    @error('deskripsi') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-dimensi')"
                        class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </x-ui.modal>

    @if ($errors->any())
        @if (old('_modal') === 'edit-dimensi')
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'edit-dimensi'))"></div>
        @else
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'tambah-dimensi'))"></div>
        @endif
    @endif

    {{-- Pop-up Lihat Dimensi --}}
    <x-ui.modal name="lihat-dimensi" title="Detail Dimensi RIASEC" width="max-w-[500px]">
        <div x-data="{ detail: { kode: '', nama: '', deskripsi: '' } }"
             x-on:set-lihat-dimensi.window="detail = $event.detail"
             class="space-y-3 text-xs">
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-1 bg-sky-100 text-sky-800 text-xs font-black rounded-lg tracking-widest" x-text="detail.kode"></span>
                <span class="text-sm font-bold text-slate-900" x-text="detail.nama"></span>
            </div>
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 leading-relaxed" x-text="detail.deskripsi || '-'"></div>
            <div class="pt-2 flex justify-end border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'lihat-dimensi')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Tutup</button>
            </div>
        </div>
    </x-ui.modal>

</x-layouts.admin>
