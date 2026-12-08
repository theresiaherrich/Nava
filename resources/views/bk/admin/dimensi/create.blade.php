<x-layouts.admin title="Tambah Dimensi - Admin SIAKAD">

    <div class="max-w-6xl mx-auto py-3">
        {{-- Breadcrumb & Header --}}
        <div class="mb-6">
            <x-page-label />
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-1">
                <div>
                    <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Tambah Dimensi</h1>
                    <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5">Tambahkan data dimensi kepribadian RIASEC baru.</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm max-w-2xl">
            <form method="POST" action="{{ route('admin.dimensi.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kode" class="block text-xs font-semibold text-gray-700 mb-1">
                            Kode Dimensi <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="kode"
                            name="kode"
                            value="{{ old('kode') }}"
                            maxlength="30"
                            required
                            placeholder="Contoh: R"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 uppercase focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('kode') border-red-400 @enderror"
                        >
                        @error('kode')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama" class="block text-xs font-semibold text-gray-700 mb-1">
                            Nama Dimensi <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            maxlength="120"
                            required
                            placeholder="Contoh: Realistic"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('nama') border-red-400 @enderror"
                        >
                        @error('nama')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-semibold text-gray-700 mb-1">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="5"
                        minlength="10"
                        required
                        placeholder="Masukkan deskripsi dimensi (minimal 10 karakter)..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#089BD5]/20 focus:border-[#089BD5] @error('deskripsi') border-red-400 @enderror"
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-4 py-2 bg-[#089BD5] text-white text-xs font-bold rounded-xl hover:bg-[#078ec4] transition">
                        Simpan Dimensi
                    </button>
                    <a href="{{ route('admin.dimensi') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
