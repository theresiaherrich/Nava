<x-layouts.admin title="Pengaturan - SIAKAD SMA Negeri 1 Malang">
    @php
        $kartu    = "bg-white rounded-xl shadow-[0px_3px_12px_0px_rgba(32,48,75,0.04)] outline outline-[0.80px] outline-offset-[-0.80px] outline-slate-200";
        $label    = "grid gap-1.5 text-[11px] font-semibold font-['Plus_Jakarta_Sans'] text-slate-600";
        $inputRO  = "w-full h-10 px-3 border border-slate-200 rounded-lg bg-slate-50 text-[12px] font-['Plus_Jakarta_Sans'] font-normal text-slate-500 cursor-default outline-none";
        $inputCls = "w-full h-10 px-3 border border-slate-200 rounded-lg bg-white text-[12px] font-['Plus_Jakarta_Sans'] font-normal text-slate-700 outline-none focus:ring-2 focus:ring-[#089BD5]/30";
        $chipBaik = "inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wide bg-emerald-100 text-[#157A46] whitespace-nowrap flex-none";
        $chipNetral = "inline-flex px-2.5 py-1 rounded-full text-[9px] font-extrabold font-['Plus_Jakarta_Sans'] uppercase tracking-wide bg-slate-100 text-slate-500 whitespace-nowrap flex-none";
    @endphp

    <div class="max-w-6xl mx-auto py-3 font-['Plus_Jakarta_Sans']">

        {{-- Breadcrumb Eyebrow (sama dengan halaman admin lain) --}}
        <div class="text-[#0b78bd] text-[10px] font-bold tracking-wider uppercase mb-1">
            SMA NEGERI 1 KOTA MALANG · ADMIN PORTAL ORANG TUA
        </div>

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-slate-900 text-3xl sm:text-4xl font-black leading-tight tracking-tight">Pengaturan</h1>
                <p class="text-slate-500 text-xs font-normal mt-1.5 max-w-md">Kelola keamanan akun administrator Portal Orang Tua.</p>
            </div>
            <span class="{{ $chipBaik }}">Sesi admin aktif</span>
        </div>

        {{-- ================= PROFIL ADMINISTRATOR ================= --}}
        <section class="{{ $kartu }} p-5 mb-5">
            <div class="flex items-start justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-slate-900 text-sm font-bold">Profil Administrator</h2>
                    <p class="text-slate-400 text-[10px] mt-0.5">Informasi identitas akun yang tersimpan pada database Nava.</p>
                </div>
                <span class="{{ $chipNetral }}">Read only</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="{{ $label }}">Nama Lengkap
                    <input value="{{ $user->nama ?? '-' }}" readonly class="{{ $inputRO }}">
                </label>
                <label class="{{ $label }}">Username Login
                    <input value="{{ $user->username ?? '-' }}" readonly class="{{ $inputRO }}">
                </label>
                <label class="{{ $label }}">Role Akses
                    <input value="{{ $user->role ?? '-' }}" readonly class="{{ $inputRO }}">
                </label>
                <label class="{{ $label }}">Email
                    <input value="{{ $user->email ?? '-' }}" readonly class="{{ $inputRO }}">
                </label>
            </div>

            <p class="text-[10.5px] text-slate-400 mt-4">
                Informasi profil mengikuti data akun yang tersimpan pada database Nava.
                Perubahan identitas akun dilakukan melalui manajemen pengguna.
            </p>
        </section>

        {{-- ================= KEAMANAN & KATA SANDI ================= --}}
        <section class="{{ $kartu }} p-5">
            <div class="flex items-start justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-slate-900 text-sm font-bold">Keamanan &amp; Kata Sandi</h2>
                    <p class="text-slate-400 text-[10px] mt-0.5">Perbarui kata sandi akun administrator.</p>
                </div>
                <span class="{{ $chipBaik }}">Terproteksi</span>
            </div>

            <form method="POST" action="{{ route('admin.settings.password') }}" class="grid gap-4">
                @csrf @method('PUT')

                <label class="{{ $label }}">Kata Sandi Saat Ini
                    <input type="password" name="current_password" required autocomplete="current-password" class="{{ $inputCls }}">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="{{ $label }}">Kata Sandi Baru
                        <input type="password" name="password" minlength="8" required autocomplete="new-password" class="{{ $inputCls }}">
                        <small class="text-[10px] font-normal text-slate-400">Minimal 8 karakter.</small>
                    </label>
                    <label class="{{ $label }}">Konfirmasi Kata Sandi Baru
                        <input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password" class="{{ $inputCls }}">
                    </label>
                </div>

                <button class="justify-self-start h-10 px-5 rounded-lg bg-[#089BD5] text-white text-[12px] font-semibold shadow-sm hover:brightness-95 transition">
                    Simpan Perubahan
                </button>
            </form>
        </section>

    </div>
</x-layouts.admin>