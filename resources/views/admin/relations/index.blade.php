<x-layouts.admin title="Relasi Orang Tua dan Siswa - SIAKAD SMA Negeri 1 Malang">
    @php
        // Inisial 2 huruf dari nama, gelar/sapaan di depan dilewati (Bpk., Ibu, Hj., Drs., Dr., H.)
        $inisial = function (?string $nama) {
            $kata = collect(preg_split('/\s+/', trim((string) $nama)))
                ->filter()
                ->reject(fn ($k) => in_array(strtolower(rtrim($k, '.')), ['bpk', 'bapak', 'ibu', 'hj', 'h', 'drs', 'dra', 'dr']))
                ->take(2)
                ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)));

            return $kata->isEmpty() ? '—' : $kata->implode('');
        };

        $statusUi = [
            'verified' => ['Terverifikasi', 'bg-emerald-100 text-[#157A46]', ''],
            'pending'  => ['Menunggu',      'bg-amber-100 text-amber-700',    ''],
            'rejected' => ['Ditolak',       'bg-rose-100 text-rose-700',      ''],
        ];

        $inputCls = "w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700";
    @endphp

    <div class="max-w-6xl mx-auto py-3 font-['Plus_Jakarta_Sans']">

        {{-- Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="flex items-center gap-1.5 text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
                    SMA NEGERI 1 KOTA MALANG · ADMIN PORTAL ORANG TUA
                </p>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">Relasi Orang Tua dan Siswa</h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5 max-w-md">Hubungkan akun orang tua dengan data siswa untuk sinkronisasi portal mandiri.</p>
            </div>

            <div class="flex-none flex items-center gap-3 px-4 py-2.5 bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                <span class="w-2 h-2 rounded-full bg-[#089BD5]"></span>
                <small class="text-slate-500 text-[10px] font-['Plus_Jakarta_Sans'] leading-tight">Relasi terverifikasi</small>
                <b class="text-slate-900 text-xl font-black font-['Plus_Jakarta_Sans'] leading-none">{{ number_format($verifiedCount, 0, ',', '.') }}</b>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-5">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative flex-1 min-w-[240px] max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input name="q" value="{{ request('q') }}" placeholder="Cari nama orang tua, siswa, atau NIS..."
                           class="w-full h-9 pl-9 pr-3 bg-white border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700 placeholder:text-slate-400 outline-none focus:ring-2 focus:ring-[#089BD5]/30">
                </div>

                <select name="tingkat" class="h-9 px-3 bg-white border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700 outline-none focus:ring-2 focus:ring-[#089BD5]/30">
                    <option value="">Semua Kelas</option>
                    @foreach (['X', 'XI', 'XII'] as $level)
                        <option value="{{ $level }}" @selected(request('tingkat') === $level)>Kelas {{ $level }}</option>
                    @endforeach
                </select>

                <select name="status" class="h-9 px-3 bg-white border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700 outline-none focus:ring-2 focus:ring-[#089BD5]/30">
                    <option value="">Semua Status</option>
                    <option value="verified" @selected(request('status') === 'verified')>Terverifikasi</option>
                    <option value="pending"  @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>

                <button class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-50 transition">Filter</button>
            </form>

            <button type="button" onclick="document.getElementById('create-relation').showModal()"
                    class="inline-flex items-center justify-center gap-2 h-9 px-4 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] shadow-sm hover:brightness-95 transition flex-none">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Relasi
            </button>
        </div>

        {{-- Tabel (ukuran card & tabel disamakan dengan halaman Manajemen Pengguna) --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
            <div class="overflow-x-auto lg:overflow-visible">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            @foreach (['Nama Orang Tua', 'Akun Portal', 'Nama Siswa', 'NIS', 'Kelas', 'Status Verifikasi', 'Aksi'] as $kolom)
                                <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold uppercase tracking-wider whitespace-nowrap first:rounded-tl-xl last:rounded-tr-xl">{{ $kolom }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($relations as $rel)
                            @php
                                $st = $statusUi[$rel->status_verifikasi] ?? $statusUi['pending'];
                                $kelasX = $rel->nama_kelas && preg_match('/^X(?!I)/i', $rel->nama_kelas);
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                {{-- Identitas orang tua --}}
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-indigo-50 text-[#089BD5] flex items-center justify-center text-[11px] font-bold flex-none">
                                            {{ $inisial($rel->nama_orang_tua) }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-slate-800 text-[11.5px] font-semibold">{{ $rel->nama_orang_tua }}</div>
                                            <div class="text-slate-400 text-[10px]">
                                                {{ $rel->hubungan }} · {{ $rel->no_telepon ?: 'Nomor belum tersedia' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Informasi akun --}}
                                <td class="px-5 py-3.5">
                                    @if ($rel->id_user && $rel->username_akun)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wide bg-emerald-100 text-[#157A46]">Terhubung</span>
                                        <div class="text-slate-400 text-[10px] mt-1">{{ $rel->username_akun }}</div>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wide bg-amber-100 text-amber-700">Belum terhubung</span>
                                    @endif
                                </td>

                                {{-- Identitas siswa --}}
                                <td class="px-5 py-3.5">
                                    <span class="flex items-center gap-2 text-slate-800 text-[11.5px] font-semibold">
                                        <svg class="text-slate-400 flex-none" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m22 9-10-5L2 9l10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>
                                        </svg>
                                        {{ $rel->nama_siswa }}
                                    </span>
                                </td>

                                <td class="px-5 py-3.5 text-slate-700 text-[11.5px] font-mono">{{ $rel->nis }}</td>

                                {{-- Kelas --}}
                                <td class="px-5 py-3.5">
                                    @if ($rel->nama_kelas)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wide whitespace-nowrap {{ $kelasX ? 'bg-pink-100 text-pink-700' : 'bg-indigo-50 text-[#089BD5]' }}">
                                            {{ $rel->nama_kelas }}
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wide whitespace-nowrap bg-slate-100 text-slate-500">
                                            Belum ada kelas aktif
                                        </span>
                                    @endif
                                </td>

                                {{-- Status verifikasi --}}
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wide {{ $st[1] }}">
                                        {{ $st[0] }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-3.5">
                                    <details class="relative">
                                        <summary class="list-none [&::-webkit-details-marker]:hidden cursor-pointer inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-indigo-50 text-[#089BD5] text-[10px] font-semibold hover:bg-indigo-100 transition select-none">
                                            Aksi
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                        </summary>

                                        <div class="absolute right-0 top-full z-20 mt-1.5 w-40 rounded-lg bg-white p-1 shadow-xl outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200">
                                            @foreach ([
                                                'verified' => 'Setujui',
                                                'rejected' => 'Tolak',
                                                'pending'  => 'Jadikan pending',
                                            ] as $status => $label)
                                                <form method="POST" action="{{ route('admin.relations.verify', [$rel->id_siswa, $rel->hubungan]) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $status }}">
                                                    <button class="w-full text-left px-2.5 py-1.5 rounded-md text-[11px] font-medium text-slate-700 hover:bg-slate-50">
                                                        {{ $label }}
                                                    </button>
                                                </form>
                                            @endforeach

                                            <form method="POST"
                                                  action="{{ route('admin.relations.destroy', [$rel->id_siswa, $rel->hubungan]) }}"
                                                  onsubmit="return confirm('Hapus relasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="w-full text-left px-2.5 py-1.5 rounded-md text-[11px] font-medium text-rose-600 hover:bg-rose-50">
                                                    Hapus relasi
                                                </button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400 text-xs">
                                    Belum ada data relasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-5 py-3.5 border-t border-slate-200">
                <span class="text-gray-400 text-[9px] font-normal">
                    @if ($relations->total() > 0)
                        Menampilkan {{ $relations->firstItem() }}-{{ $relations->lastItem() }} dari {{ number_format($relations->total(), 0, ',', '.') }} relasi
                    @else
                        0 relasi ditemukan
                    @endif
                </span>
                <div class="text-[11px]">
                    {{ $relations->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Relasi --}}
    <dialog id="create-relation" class="m-auto w-[min(448px,92vw)] rounded-2xl border-none p-0 shadow-2xl backdrop:bg-slate-900/45 font-['Plus_Jakarta_Sans']">
        <form method="POST" action="{{ route('admin.relations.store') }}" class="p-5 grid gap-4">
            @csrf

            <div class="flex items-center justify-between -mx-5 -mt-5 px-5 py-4 border-b border-slate-200">
                <h2 class="text-slate-900 text-base font-bold">Tambah Relasi Orang Tua</h2>
                <button type="button" onclick="this.closest('dialog').close()"
                        class="w-7 h-7 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition flex-none" aria-label="Tutup">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Siswa
                <select name="id_siswa" required class="{{ $inputCls }}">
                    @foreach ($students as $student)
                        <option value="{{ $student->id_siswa }}">{{ $student->nama }} - NIS {{ $student->nis }}</option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Hubungan
                <select name="hubungan" class="{{ $inputCls }}">
                    <option>Ayah</option>
                    <option>Ibu</option>
                    <option>Wali</option>
                </select>
            </label>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Nama orang tua/wali
                <input name="nama" required maxlength="120" class="{{ $inputCls }}">
            </label>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Nomor WhatsApp
                <input name="no_telepon" maxlength="25" class="{{ $inputCls }}">
            </label>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Jenis kelamin
                <select name="jenis_kelamin" class="{{ $inputCls }}">
                    <option value="">Tidak diisi</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </label>

            <label class="grid gap-1.5 text-[11px] font-semibold text-slate-600">Alamat
                <textarea name="alamat" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700"></textarea>
            </label>

            <p class="text-[10.5px] text-slate-400 font-['Plus_Jakarta_Sans']">Relasi baru otomatis berstatus pending dan harus diverifikasi.</p>

            <button class="w-full h-10 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] shadow-sm hover:brightness-95 transition">
                Simpan Relasi
            </button>
        </form>
    </dialog>
</x-layouts.admin>