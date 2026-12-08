<x-layouts.admin title="Manajemen Pengguna - SIAKAD SMA Negeri 1 Malang">
    <style>
        #create-user::backdrop { background: rgba(15, 23, 42, .45); }
    </style>

    <div class="max-w-6xl mx-auto py-3">

        {{-- Breadcrumb Eyebrow (sama dengan dashboard, untuk konsistensi lintas halaman admin) --}}
        <div class="text-[#0b78bd] text-[10px] font-bold font-['Plus_Jakarta_Sans'] tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · ADMIN PORTAL ORANG TUA
        </div>

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black font-['Plus_Jakarta_Sans'] leading-tight tracking-tight">
                    Manajemen Pengguna
                </h1>
                <p class="text-slate-500 text-xs font-normal font-['Plus_Jakarta_Sans'] mt-1.5 max-w-md">
                    Kelola akun orang tua yang memiliki akses ke portal.
                </p>
            </div>

            <a href="{{ route('admin.users.export') }}"
               class="inline-flex items-center justify-center h-9 px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-50 transition flex-none">
                Ekspor Data
            </a>
        </div>

        {{-- ================= TOOLBAR ================= --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <label class="flex items-center gap-2 h-9 px-3 bg-white border border-slate-200 rounded-lg text-slate-400 w-full sm:w-72">
                    <svg class="flex-none" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        name="q" value="{{ request('q') }}" placeholder="Cari nama atau username orang tua..." autocomplete="off"
                        class="bg-transparent outline-none text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700 placeholder:text-slate-400 w-full"
                    >
                </label>

                <select disabled aria-label="Status akun"
                    class="h-9 px-3 bg-slate-50 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-400">
                    <option>Semua Akun Orang Tua</option>
                </select>

                <button type="submit"
                    class="h-9 px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-50 transition">
                    Terapkan
                </button>
            </form>

            <button type="button" onclick="document.getElementById('create-user').showModal()"
                class="h-9 px-4 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] shadow-sm hover:brightness-95 transition flex-none">
                Tambah Akun
            </button>
        </div>

        {{-- ================= TABLE ================= --}}
        <div class="bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Nama Orang Tua</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Email / Username</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Status Akun</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Jumlah Anak</th>
                            <th class="text-left px-5 py-3 text-slate-500 text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wider whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-indigo-50 text-[#089BD5] flex items-center justify-center text-[11px] font-bold font-['Plus_Jakarta_Sans'] flex-none">
                                            {{ strtoupper(substr($user->nama_orang_tua ?: 'OT', 0, 2)) }}
                                        </span>
                                        <div>
                                            <div class="text-slate-800 text-[11.5px] font-semibold font-['Plus_Jakarta_Sans']">
                                                {{ $user->nama_orang_tua ?: 'Nama belum tersedia' }}
                                            </div>
                                            <div class="text-slate-400 text-[10px] font-['Plus_Jakarta_Sans']">Akun orang tua</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-[11.5px] font-['Plus_Jakarta_Sans']">
                                    <div class="text-slate-800 font-semibold">{{ $user->email ?: 'Email belum tersedia' }}</div>
                                    <div class="text-slate-400 text-[10px]">Username: {{ $user->username ?: '-' }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wide {{ $user->id_user ? 'bg-emerald-100 text-[#157A46]' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $user->id_user ? 'Terhubung' : 'Belum memiliki akun' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 text-[11.5px] font-['Plus_Jakarta_Sans']">
                                    {{ $user->jumlah_anak }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($user->id_user)
                                        <button type="button" onclick="document.getElementById('aksi-user-{{ $user->id_user }}').showModal()"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-indigo-50 text-[#089BD5] text-[10px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-indigo-100 transition">
                                            Aksi
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                                        </button>

                                        <dialog id="aksi-user-{{ $user->id_user }}" class="m-auto rounded-2xl border-none p-0 w-full max-w-sm shadow-2xl backdrop:bg-slate-900/45">
                                            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
                                                <div>
                                                    <h2 class="text-slate-900 text-base font-bold font-['Plus_Jakarta_Sans']">Kelola Akun</h2>
                                                    <p class="text-slate-400 text-[11px] font-['Plus_Jakarta_Sans'] mt-0.5">{{ $user->nama_orang_tua ?: 'Akun orang tua' }}</p>
                                                </div>
                                                <button type="button" onclick="this.closest('dialog').close()"
                                                    class="w-7 h-7 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-600 text-sm transition flex-none">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <div class="p-5 flex flex-col gap-5">
                                                <form method="POST" action="{{ route('admin.users.username', $user->id_user) }}" class="flex flex-col gap-2">
                                                    @csrf @method('PUT')
                                                    <label class="block">
                                                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Username baru</span>
                                                        <input name="username" value="{{ $user->username }}" required
                                                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                                                    </label>
                                                    <button class="h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-100 transition">
                                                        Simpan username
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.users.password', $user->id_user) }}" class="flex flex-col gap-2 pt-4 border-t border-slate-100">
                                                    @csrf @method('PUT')
                                                    <label class="block">
                                                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Password baru</span>
                                                        <input type="password" name="password" minlength="8" required
                                                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                                                    </label>
                                                    <label class="block">
                                                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Konfirmasi password</span>
                                                        <input type="password" name="password_confirmation" required
                                                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                                                    </label>
                                                    <button class="h-9 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 text-[12px] font-semibold font-['Plus_Jakarta_Sans'] hover:bg-slate-100 transition">
                                                        Reset password
                                                    </button>
                                                </form>
                                            </div>
                                        </dialog>
                                    @else
                                        <span class="text-slate-300 text-[11px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 text-xs font-['Plus_Jakarta_Sans']">
                                    Belum ada akun orang tua yang cocok dengan pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-5 py-3.5 border-t border-slate-200">
                <span class="text-gray-400 text-[9px] font-normal font-['Plus_Jakarta_Sans']">
                    Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun
                </span>
                <div class="text-[11px] font-['Plus_Jakarta_Sans']">
                    {{ $users->links() }}
                </div>
            </div>
        </div>

        {{-- ================= MODAL: TAMBAH AKUN ================= --}}
        <dialog id="create-user" class="m-auto rounded-2xl border-none p-0 w-full max-w-md shadow-2xl backdrop:bg-slate-900/45">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
                    <h2 class="text-slate-900 text-base font-bold font-['Plus_Jakarta_Sans']">Tambah Akun Orang Tua</h2>
                    <button type="button" onclick="this.closest('dialog').close()"
                        class="w-7 h-7 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-600 text-sm transition">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-5 flex flex-col gap-4">
                    <label class="block">
                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Data orang tua belum memiliki akun</span>
                        <select name="parent_key" required
                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                            @foreach ($unlinked as $parent)
                                <option value="{{ $parent->id_siswa }}|{{ $parent->hubungan }}">
                                    {{ $parent->nama }} ({{ $parent->hubungan }}) - Siswa #{{ $parent->id_siswa }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Username</span>
                        <input name="username" required maxlength="50"
                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                    </label>

                    <label class="block">
                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Password sementara</span>
                        <input type="password" name="password" minlength="8" required
                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                    </label>

                    <label class="block">
                        <span class="block text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600 mb-1.5">Konfirmasi password</span>
                        <input type="password" name="password_confirmation" required
                            class="w-full h-10 px-3 border border-slate-200 rounded-lg text-[12px] font-['Plus_Jakarta_Sans'] text-slate-700">
                    </label>

                    <p class="text-[10.5px] text-slate-400 font-['Plus_Jakarta_Sans']">
                        Email akun dapat dilihat jika sudah tersedia pada data pengguna.
                    </p>

                    <button class="h-10 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold font-['Plus_Jakarta_Sans'] shadow-sm hover:brightness-95 transition">
                        Buat Akun
                    </button>
                </div>
            </form>
        </dialog>

    </div>
</x-layouts.admin>