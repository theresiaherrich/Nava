<x-layouts.admin title="Daftar Soal Tes - Admin SIAKAD">

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb & Header --}}
        <div class="mb-6">
            <x-page-label />
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-1">
                <div>
                    <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Soal Tes RIASEC</h1>
                    <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Kelola bank soal pemetaan minat siswa.</p>
                </div>
                <button type="button" x-data x-on:click="$dispatch('open-modal', 'tambah-soal')"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#089BD5] text-white text-xs font-bold font-['Plus_Jakarta_Sans'] rounded-xl hover:bg-[#078ec4] transition w-fit shadow-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Soal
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
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-3 bg-white">
                <div class="relative w-full max-w-xs">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
                    </svg>
                    <input type="search" data-bk-table-search="bk-soal-table" placeholder="Cari soal atau dimensi..."
                        class="w-full pl-9 pr-3 py-1.5 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table id="bk-soal-table" class="min-w-full">
                    <thead class="bg-gray-50/80 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Teks Soal</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Dimensi</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($soal as $i => $item)
                            <tr class="hover:bg-gray-50/50 transition" data-bk-soal-aktif="{{ $item->aktif ? '1' : '0' }}">
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 text-xs text-gray-800">
                                    {{ \Illuminate\Support\Str::limit($item->teks, 60) }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-sky-100 text-sky-800 text-[10px] font-bold rounded-lg">
                                        {{ $item->dimensi->kode ?? '-' }}
                                    </span>
                                    <span class="ml-1 text-xs text-gray-500">{{ $item->dimensi->nama ?? '' }}</span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <form method="POST" action="{{ route('admin.soal.toggle', $item->id_soal_riasec) }}" data-bk-toggle-form class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            role="switch"
                                            data-bk-toggle-btn
                                            aria-checked="{{ $item->aktif ? 'true' : 'false' }}"
                                            title="{{ $item->aktif ? 'Klik untuk menonaktifkan soal' : 'Klik untuk mengaktifkan soal' }}"
                                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-emerald-400/40 {{ $item->aktif ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                            <span data-bk-toggle-knob class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition duration-200 ease-in-out {{ $item->aktif ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                        </button>
                                        <span data-bk-toggle-label class="text-[11px] font-semibold {{ $item->aktif ? 'text-emerald-700' : 'text-slate-500' }}">
                                            {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </form>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="flex items-center gap-1.5">
                                        {{-- Lihat --}}
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-lihat-soal', {
                                                kode: @js($item->dimensi->kode ?? '-'),
                                                dimensi: @js($item->dimensi->nama ?? '-'),
                                                teks: @js($item->teks),
                                                aktif: $el.closest('tr')?.dataset.bkSoalAktif === '1',
                                            }); $dispatch('open-modal', 'lihat-soal')"
                                            title="Lihat Detail" aria-label="Lihat Detail"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>

                                        {{-- Edit --}}
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-edit-soal', {
                                                action: @js(route('admin.soal.update', $item->id_soal_riasec)),
                                                id_dimensi: @js((string) $item->id_dimensi),
                                                teks: @js($item->teks),
                                                aktif: $el.closest('tr')?.dataset.bkSoalAktif === '1',
                                            }); $dispatch('open-modal', 'edit-soal')"
                                            title="Edit" aria-label="Edit"
                                            class="inline-flex items-center justify-center p-1.5 bg-gray-50 text-gray-500 hover:text-slate-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </button>

                                        {{-- Hapus --}}
                                        <button type="button" x-data
                                            x-on:click="$dispatch('set-hapus-soal', @js([
                                                'action' => route('admin.soal.destroy', $item->id_soal_riasec),
                                                'teks' => \Illuminate\Support\Str::limit($item->teks, 60),
                                            ])); $dispatch('open-modal', 'hapus-soal')"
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
                                <td colspan="5" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2 text-gray-400">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-xs font-medium">Belum ada soal. Tambahkan soal pertama!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>{{-- /max-w-6xl --}}

    {{-- Pop-up Tambah Soal --}}
    <x-ui.modal name="tambah-soal" title="Tambah Soal" subtitle="Tambahkan soal baru ke bank soal RIASEC." width="max-w-[520px]">
        <form method="POST" action="{{ route('admin.soal.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tambah-soal">

            <div>
                <label for="soal-id_dimensi" class="block text-xs font-semibold text-gray-700 mb-1">
                    Dimensi <span class="text-red-500">*</span>
                </label>
                <select id="soal-id_dimensi" name="id_dimensi" required
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('id_dimensi') border-red-400 @enderror">
                    <option value="">-- Pilih Dimensi --</option>
                    @foreach($dimensiList ?? [] as $dimensi)
                        <option value="{{ $dimensi->id_dimensi }}" {{ old('id_dimensi') == $dimensi->id_dimensi ? 'selected' : '' }}>
                            [{{ $dimensi->kode }}] {{ $dimensi->nama }}
                        </option>
                    @endforeach
                </select>
                @error('id_dimensi') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="soal-teks" class="block text-xs font-semibold text-gray-700 mb-1">
                    Teks Soal <span class="text-red-500">*</span>
                </label>
                <textarea id="soal-teks" name="teks" rows="4" minlength="10" required
                    placeholder="Tuliskan teks soal (minimal 10 karakter)..."
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('teks') border-red-400 @enderror">{{ old('teks') }}</textarea>
                @error('teks') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="aktif" value="1"
                        {{ old('aktif', '1') == '1' ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-[#089BD5] focus:ring-[#089BD5]/30">
                    <span class="text-xs font-semibold text-gray-700">Aktifkan soal ini</span>
                </label>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'tambah-soal')"
                    class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition shadow-sm">
                    Simpan Soal
                </button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Pop-up Edit Soal --}}
    <x-ui.modal name="edit-soal" title="Edit Soal" subtitle="Perbarui pertanyaan dan dimensi soal RIASEC." width="max-w-[520px]">
        <div x-data="{ form: @js([
                'action' => old('_edit_action', ''),
                'id_dimensi' => (string) old('id_dimensi', ''),
                'teks' => old('teks', ''),
                'aktif' => (bool) old('aktif', false),
            ]) }"
            x-on:set-edit-soal.window="form = $event.detail">
            <form method="POST" :action="form.action" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit-soal">
                <input type="hidden" name="_edit_action" :value="form.action">

                <div>
                    <label for="edit-soal-id_dimensi" class="block text-xs font-semibold text-gray-700 mb-1">
                        Dimensi <span class="text-red-500">*</span>
                    </label>
                    <select id="edit-soal-id_dimensi" name="id_dimensi" x-model="form.id_dimensi" required
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('id_dimensi') border-red-400 @enderror">
                        <option value="">-- Pilih Dimensi --</option>
                        @foreach($dimensiList ?? [] as $dimensi)
                            <option value="{{ $dimensi->id_dimensi }}">
                                [{{ $dimensi->kode }}] {{ $dimensi->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_dimensi') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="edit-soal-teks" class="block text-xs font-semibold text-gray-700 mb-1">
                        Teks Soal <span class="text-red-500">*</span>
                    </label>
                    <textarea id="edit-soal-teks" name="teks" rows="4" minlength="10" required
                        x-model="form.teks"
                        placeholder="Tuliskan teks soal (minimal 10 karakter)..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('teks') border-red-400 @enderror"></textarea>
                    @error('teks') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="aktif" value="1" x-model="form.aktif"
                            class="w-4 h-4 rounded border-gray-300 text-[#089BD5] focus:ring-[#089BD5]/30">
                        <span class="text-xs font-semibold text-gray-700">Aktifkan soal ini</span>
                    </label>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-soal')"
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

    {{-- Pop-up Hapus Soal --}}
    <x-ui.modal name="hapus-soal" title="Hapus Soal" width="max-w-[420px]">
        <div x-data="{ action: '', teks: '' }" x-on:set-hapus-soal.window="action = $event.detail.action; teks = $event.detail.teks">
            <p class="text-xs text-slate-600 leading-relaxed">
                Apakah Anda yakin ingin menghapus soal <strong class="text-slate-900" x-text="teks"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <form :action="action" method="POST" class="mt-5 pt-3 flex items-center justify-end gap-2 border-t border-gray-100">
                @csrf
                @method('DELETE')
                <button type="button" x-on:click="$dispatch('close-modal', 'hapus-soal')"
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
        @if (old('_modal') === 'edit-soal')
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'edit-soal'))"></div>
        @else
            <div x-data x-init="$nextTick(() => $dispatch('open-modal', 'tambah-soal'))"></div>
        @endif
    @endif

    {{-- Pop-up Lihat Soal --}}
    <x-ui.modal name="lihat-soal" title="Detail Soal RIASEC" width="max-w-[520px]">
        <div x-data="{ detail: { kode: '', dimensi: '', teks: '', aktif: true } }"
             x-on:set-lihat-soal.window="detail = $event.detail"
             class="space-y-3 text-xs">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-sky-100 text-sky-800 text-[11px] font-black rounded-lg" x-text="detail.kode"></span>
                    <span class="font-bold text-slate-800" x-text="detail.dimensi"></span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                      :class="detail.aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'"
                      x-text="detail.aktif ? 'Aktif' : 'Nonaktif'"></span>
            </div>
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-800 leading-relaxed" x-text="detail.teks"></div>
            <div class="pt-2 flex justify-end border-t border-gray-100">
                <button type="button" x-on:click="$dispatch('close-modal', 'lihat-soal')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-200 transition">Tutup</button>
            </div>
        </div>
    </x-ui.modal>

</x-layouts.admin>
