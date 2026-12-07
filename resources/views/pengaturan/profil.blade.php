
@extends('layouts.app')

@section('title', 'Profil - Pengaturan')

@section('content')
@php

    $peranAktif = \App\Support\AcademicAccess::peranAktif();

    $dashboardUrl = match ($peranAktif) {
        'ADMIN' => route('admin.dashboard'),
        'KURIKULUM' => url('/kurikulum/dashboard'),
        'KESISWAAN' => url('/kesiswaan/dashboard'),
        'WALI_KELAS' => url('/wali-kelas/dashboard'),
        'GURU' => url('/guru/dashboard'),
        'SISWA' => route('siswa.dashboard'),
        'ORANG_TUA' => route('portal.dashboard'),
        default => route('dashboard'),
    };

    $nama = $user->nama ?? 'Pengguna';
    $username = $username ?? $user->username ?? '-';

    $bagian = preg_split('/\s+/', trim($nama), 2);

    $peran = ucwords(strtolower(
        str_replace('_', ' ', $roleAktif ?? $user->role ?? '')
    ));

    $inisial = mb_strtoupper(
        collect($bagian)
            ->map(fn ($w) => mb_substr($w, 0, 1))
            ->implode('')
    );

    $isOrtu = $user->hasRole('ORANG_TUA');
    $isSiswa = $user->hasRole('SISWA');
    $isGuru = $user->hasRole('GURU', 'WALI_KELAS');

    $dataOrangTua = $dataOrangTua ?? collect();
    $dataSiswa = $dataSiswa ?? null;
    $dataGuru = $dataGuru ?? null;
    $kelasWali = $kelasWali ?? collect();

    $email = $email ?? null;
    $wa = $wa ?? null;

    $fotoUrl = !empty($user->foto)
        ? asset('storage/' . $user->foto)
        : null;

    $adaEmail = $adaEmail ?? false;
    $adaWa = $adaWa ?? false;
    $adaFoto = $adaFoto ?? false;

    $input = 'mt-2 h-11 w-full rounded-xl border border-gray-200 bg-white px-4 text-sm text-main placeholder:text-muted focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100 read-only:bg-gray-50 disabled:bg-gray-50';

    $label = 'block text-xs font-medium text-muted';

    $btnOutline = 'inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50';

    $btnPrimary = 'inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition';
@endphp

<div class="space-y-5 p-7">

{{-- BREADCRUMB --}}
<nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
    <a href="{{ $dashboardUrl }}"
       class="text-muted transition hover:text-sky-600">
        Dashboard
    </a>

    <span class="text-muted">›</span>

    <span class="text-muted">Pengaturan</span>

    <span class="text-muted">›</span>

    <span class="font-semibold text-main" aria-current="page">
        Profil
    </span>
</nav>

{{-- JUDUL HALAMAN --}}
<div>
    <h1 class="text-2xl font-bold text-main">
        Pengaturan Profil
    </h1>
    <p class="mt-1 text-sm text-muted">
        Kelola informasi akun dan data profil.
    </p>
</div>

    {{-- NOTIFIKASI --}}
    @if (session('status'))
        <div
            class="flex items-center gap-3 rounded-lg bg-blue-50 px-4 py-3 text-sm font-medium text-link"
            role="status"
        >
            <x-portal.icon name="check" :size="16" />
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->has('foto'))
        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
            {{ $errors->first('foto') }}
        </div>
    @endif


    {{-- =====================================================
         KARTU IDENTITAS AKUN
    ====================================================== --}}

    <x-ui.card>

        <div class="flex flex-wrap items-center justify-between gap-5">

            {{-- FOTO DAN IDENTITAS --}}
            <div class="flex min-w-0 items-center gap-4">

                <div class="relative shrink-0">

                    <img
                        id="foto-preview"
                        src="{{ $fotoUrl ?? '' }}"
                        alt="Foto profil {{ $nama }}"
                        class="h-20 w-20 rounded-full object-cover {{ $fotoUrl ? '' : 'hidden' }}"
                    >

                    <span
                        id="foto-inisial"
                        class="flex h-20 w-20 items-center justify-center rounded-full bg-blue-50 text-xl font-bold text-blue-600 {{ $fotoUrl ? 'hidden' : '' }}"
                    >
                        {{ $inisial }}
                    </span>

                </div>

                <div class="min-w-0 space-y-1">

                    <h2 class="text-xl font-semibold text-main">
                        {{ $nama }}
                    </h2>

                    <p class="text-sm text-muted">
                        {{ '@' . $username }}
                    </p>

                    <p class="break-all text-sm text-muted">
                        {{ $email ?: 'Email belum ditambahkan' }}
                    </p>

                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $peran ?: 'Pengguna' }}
                    </span>

                </div>

            </div>

            {{-- TOMBOL EDIT FOTO --}}
            @if ($adaFoto)
                <button
                    type="button"
                    id="btn-edit-foto"
                    class="{{ $btnOutline }}"
                >
                    Edit &#9998;
                </button>
            @endif

        </div>


{{-- INFORMASI TAMBAHAN BERDASARKAN ROLE --}}
<div class="mt-5 border-t border-gray-100 pt-4">

    <h3 class="mb-4 text-sm font-semibold text-main">
        Informasi Akun
    </h3>

    @if ($isOrtu)

        @forelse ($dataOrangTua as $orangTua)

            <div class="mb-4 rounded-xl border border-gray-100 p-4 last:mb-0">

                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-sm font-semibold text-main">
                        Data Orang Tua
                    </h4>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ ucwords(str_replace('_', ' ', $orangTua->status_verifikasi ?? 'Belum diverifikasi')) }}
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-muted">Nama Orang Tua</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Hubungan</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->hubungan ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Nama Anak</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->siswa?->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Kelas</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->siswa?->riwayatKelasAktif?->kelas?->nama_kelas ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">NIS</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->siswa?->nis ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">NISN</p>
                        <p class="mt-1 text-sm font-medium text-main">
                            {{ $orangTua->siswa?->nisn ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

        @empty

            <p class="text-sm text-muted">
                Belum ada data siswa yang terhubung dengan akun ini.
            </p>

        @endforelse

    @elseif ($isSiswa)

        <div class="grid gap-4 sm:grid-cols-2">

            <div>
                <p class="text-xs text-muted">Nama Siswa</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->nama ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Kelas</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->riwayatKelasAktif?->kelas?->nama_kelas ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">NIS</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->nis ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">NISN</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->nisn ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Jenis Kelamin</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->jenis_kelamin ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Tahun Masuk</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataSiswa?->tahun_masuk ?? '-' }}
                </p>
            </div>

        </div>

    @elseif ($isGuru)

        <div class="grid gap-4 sm:grid-cols-2">

            <div>
                <p class="text-xs text-muted">Nama Guru</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataGuru?->nama ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">NIP</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataGuru?->nip ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Status Kepegawaian</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataGuru?->status_kepegawaian ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Nomor Telepon</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataGuru?->no_telepon ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Status Guru</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $dataGuru?->aktif ? 'Aktif' : 'Tidak Aktif' }}
                </p>
            </div>

        </div>

        @if ($kelasWali->isNotEmpty())

            <div class="mt-5 border-t border-gray-100 pt-4">

                <h4 class="mb-3 text-sm font-semibold text-main">
                    Kelas Wali
                </h4>

                <div class="space-y-2">

                    @foreach ($kelasWali as $wali)

                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-gray-50 px-4 py-3">

                            <span class="text-sm font-medium text-main">
                                {{ $wali->kelas?->nama_kelas ?? '-' }}
                            </span>

                            <span class="text-xs text-muted">
                                {{ $wali->semester?->nama_semester ?? '-' }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    @else

        <div class="grid gap-4 sm:grid-cols-2">

            <div>
                <p class="text-xs text-muted">Username</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $username }}
                </p>
            </div>

            <div>
                <p class="text-xs text-muted">Role</p>
                <p class="mt-1 text-sm font-medium text-main">
                    {{ $peran ?: 'Pengguna' }}
                </p>
            </div>

        </div>

    @endif

</div>

    </x-ui.card>


    {{-- =====================================================
         MODAL EDIT FOTO PROFIL
    ====================================================== --}}

    @if ($adaFoto)

        <div
            id="modal-foto"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
            aria-hidden="true"
        >

            <div
                class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
                role="dialog"
                aria-modal="true"
                aria-labelledby="judul-modal-foto"
            >

                {{-- HEADER MODAL --}}
                <div class="flex items-center justify-between">

                    <h2
                        id="judul-modal-foto"
                        class="text-lg font-bold text-main"
                    >
                        Edit Foto Profil
                    </h2>

                    <button
                        type="button"
                        data-modal-tutup
                        class="rounded-lg p-2 text-muted transition hover:bg-gray-100"
                        aria-label="Tutup"
                    >
                        &times;
                    </button>

                </div>


                {{-- PREVIEW FOTO --}}
                <div class="mt-5 flex flex-col items-center gap-3">

                    <img
                        id="foto-modal-preview"
                        src="{{ $fotoUrl ?? '' }}"
                        alt="Preview foto profil"
                        class="h-28 w-28 rounded-full border border-gray-200 object-cover {{ $fotoUrl ? '' : 'hidden' }}"
                    >

                    <span
                        id="foto-modal-inisial"
                        class="flex h-28 w-28 items-center justify-center rounded-full bg-blue-50 text-2xl font-bold text-blue-600 {{ $fotoUrl ? 'hidden' : '' }}"
                    >
                        {{ $inisial }}
                    </span>

                    <p class="text-center text-xs text-muted">
                        JPG, PNG, atau WEBP. Maksimal 5 MB.
                    </p>

                </div>


                {{-- PILIHAN FOTO --}}
                <div class="mt-6 space-y-2">

                    {{-- UPLOAD --}}
                    <button
                        type="button"
                        id="btn-upload-foto"
                        class="flex w-full items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-main transition hover:bg-gray-50"
                    >
                        <x-portal.icon name="upload" :size="18" />

                        <span>
                            Upload a photo
                        </span>
                    </button>


                    {{-- VIEW PHOTO --}}
                    @if ($fotoUrl)

                        <a
                            href="{{ $fotoUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-main transition hover:bg-gray-50"
                        >
                            <x-portal.icon name="eye" :size="18" />

                            <span>
                                View photo
                            </span>
                        </a>

                    @endif


                    {{-- REMOVE PHOTO --}}
                    @if ($fotoUrl)

                        <button
                            type="submit"
                            form="form-hapus-foto"
                            onclick="return confirm('Hapus foto profil?')"
                            class="flex w-full items-center gap-3 rounded-xl border border-red-100 px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
                        >
                            <x-portal.icon name="trash" :size="18" />

                            <span>
                                Remove photo
                            </span>
                        </button>

                    @endif

                </div>


                {{-- FORM UPLOAD FOTO --}}
                <form
                    id="form-foto"
                    method="POST"
                    action="{{ route('pengaturan.profil.foto') }}"
                    enctype="multipart/form-data"
                    class="mt-5"
                >

                    @csrf

                    <input
                        type="file"
                        name="foto"
                        id="foto-input"
                        accept="image/png,image/jpeg,image/webp"
                        class="hidden"
                    >

                    <p
                        id="foto-error"
                        class="mb-3 hidden text-xs font-medium text-red-600"
                    ></p>

                    <div class="flex justify-end gap-2">

                        <button
                            type="button"
                            data-modal-tutup
                            class="{{ $btnOutline }}"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            id="btn-simpan-foto"
                            class="{{ $btnPrimary }}"
                            style="background-color: #0EA5E9;"
                            hidden
                        >
                            Simpan Foto
                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- FORM HAPUS FOTO --}}
        <form
            id="form-hapus-foto"
            method="POST"
            action="{{ route('pengaturan.profil.foto.hapus') }}"
            class="hidden"
        >
            @csrf
            @method('DELETE')
        </form>

    @endif



    {{-- =====================================================
         INFORMASI PRIBADI
    ====================================================== --}}

    <x-ui.card>

        <form
            method="POST"
            action="{{ route('pengaturan.profil.update') }}"
        >

            @csrf
            @method('PUT')

            <header class="flex items-center justify-between gap-2">

                <h2 class="text-base font-bold text-main">
                    Informasi Pribadi
                </h2>

                @if ($adaEmail || $adaWa)

                    <button
                        type="button"
                        class="{{ $btnOutline }}"
                        data-edit
                    >
                        Edit &#9998;
                    </button>

                @endif

            </header>


            <div class="mt-6 grid gap-x-6 gap-y-5 md:grid-cols-2">

                {{-- NAMA DEPAN --}}
                <label class="{{ $label }}">

                    Nama Depan

                    <input
                        class="{{ $input }}"
                        value="{{ $bagian[0] ?? '' }}"
                        disabled
                    >

                </label>


                {{-- NAMA BELAKANG --}}
                <label class="{{ $label }}">

                    Nama Belakang

                    <input
                        class="{{ $input }}"
                        value="{{ $bagian[1] ?? '' }}"
                        disabled
                    >

                </label>


                {{-- EMAIL --}}
                @if ($adaEmail)

                    <label class="{{ $label }}">

                        Alamat Email

                        <input
                            type="email"
                            name="email"
                            class="{{ $input }}"
                            value="{{ old('email', $email) }}"
                            readonly
                            data-editable
                        >

                        @error('email')
                            <span class="mt-1 block text-xs font-medium text-red-600">
                                {{ $message }}
                            </span>
                        @enderror

                    </label>

                @endif


                {{-- WHATSAPP --}}
                @if ($adaWa)

                    <label class="{{ $label }}">

                        Nomor WhatsApp

                        <input
                            type="tel"
                            name="no_wa"
                            class="{{ $input }}"
                            value="{{ old('no_wa', $wa) }}"
                            readonly
                            data-editable
                        >

                        @error('no_wa')
                            <span class="mt-1 block text-xs font-medium text-red-600">
                                {{ $message }}
                            </span>
                        @enderror

                    </label>

                @endif

            </div>


            {{-- TOMBOL SIMPAN --}}
            <div
                class="mt-6 flex flex-wrap gap-2 border-t border-gray-100 pt-4"
                data-actions
                @unless ($errors->has('email') || $errors->has('no_wa'))
                    hidden
                @endunless
            >

                <button
                    type="submit"
                    class="{{ $btnPrimary }}"
                    style="background-color: #0EA5E9;"
                >
                    Simpan
                </button>

                <a
                    href="{{ route('pengaturan.profil') }}"
                    class="{{ $btnOutline }}"
                >
                    Batal
                </a>

            </div>

        </form>

    </x-ui.card>



    <!-- {{-- =====================================================
         INFORMASI AKADEMIK ANAK
    ====================================================== --}}

    @if ($isOrtu)

        <x-ui.card>

            <header class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-base font-bold text-main">
                    Informasi Siswa / Akademik Anak
                </h2>

                <a
                    href="{{ route('portal.profil') }}"
                    class="{{ $btnOutline }}"
                >
                    Lihat Profil Siswa
                </a>

            </header>


            <div class="mt-6 grid gap-x-6 gap-y-5 md:grid-cols-2">

                <label class="{{ $label }}">

                    Nama Siswa

                    <input
                        class="{{ $input }}"
                        value="{{ $siswa->nama ?? '-' }}"
                        disabled
                    >

                </label>


                <label class="{{ $label }}">

                    Kelas

                    <input
                        class="{{ $input }}"
                        value="{{ $siswa->kelas ?? '-' }}"
                        disabled
                    >

                </label>


                <label class="{{ $label }}">

                    NIS / NISN

                    <input
                        class="{{ $input }}"
                        value="{{ $siswa->nis ?? $siswa->nisn ?? '-' }}"
                        disabled
                    >

                </label>


                <label class="{{ $label }}">

                    Hubungan dengan Siswa

                    <input
                        class="{{ $input }}"
                        value="{{ $siswa->relasi ?? '-' }}"
                        disabled
                    >

                </label>

            </div>

        </x-ui.card>

    @endif

</div>
 -->


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>

// =====================================================
// EDIT INFORMASI PRIBADI
// =====================================================

(function () {

    var btn = document.querySelector('[data-edit]');
    var fields = document.querySelectorAll('[data-editable]');
    var actions = document.querySelector('[data-actions]');

    if (!actions) return;

    function bukaEdit() {

        fields.forEach(function (field) {
            field.readOnly = false;
        });

        actions.hidden = false;

    }

    if (btn) {

        btn.addEventListener('click', function () {

            bukaEdit();

            if (fields[0]) {
                fields[0].focus();
            }

        });

    }

    if (!actions.hidden) {
        bukaEdit();
    }

})();



// =====================================================
// MODAL DAN PENGELOLAAN FOTO PROFIL
// =====================================================

(function () {

    var modal = document.getElementById('modal-foto');
    var btnEdit = document.getElementById('btn-edit-foto');

    if (!modal || !btnEdit) return;

    var input = document.getElementById('foto-input');

    var preview = document.getElementById('foto-preview');
    var inisial = document.getElementById('foto-inisial');

    var modalPreview = document.getElementById('foto-modal-preview');
    var modalInisial = document.getElementById('foto-modal-inisial');

    var btnUpload = document.getElementById('btn-upload-foto');
    var btnSimpan = document.getElementById('btn-simpan-foto');

    var error = document.getElementById('foto-error');

    var srcAsli = preview.getAttribute('src');

    var MAKS = 5 * 1024 * 1024;

    var objectUrl = null;


    // MEMBUKA MODAL

    function bukaModal() {

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        modal.setAttribute('aria-hidden', 'false');

    }


    // MENUTUP MODAL

    function tutupModal() {

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        modal.setAttribute('aria-hidden', 'true');

        resetPreview();

    }


    // RESET PREVIEW

    function resetPreview() {

        input.value = '';

        btnSimpan.hidden = true;

        error.classList.add('hidden');
        error.textContent = '';

        if (objectUrl) {

            URL.revokeObjectURL(objectUrl);
            objectUrl = null;

        }

        if (srcAsli) {

            preview.src = srcAsli;
            preview.classList.remove('hidden');

            inisial.classList.add('hidden');

            modalPreview.src = srcAsli;
            modalPreview.classList.remove('hidden');

            modalInisial.classList.add('hidden');

        } else {

            preview.classList.add('hidden');
            inisial.classList.remove('hidden');

            modalPreview.classList.add('hidden');
            modalInisial.classList.remove('hidden');

        }

    }


    // EVENT TOMBOL

    btnEdit.addEventListener('click', bukaModal);

    btnUpload.addEventListener('click', function () {

        input.click();

    });


    // TUTUP MODAL

    document.querySelectorAll('[data-modal-tutup]').forEach(function (btn) {

        btn.addEventListener('click', tutupModal);

    });


    // KLIK AREA DI LUAR MODAL

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {

            tutupModal();

        }

    });


    // TOMBOL ESCAPE

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            !modal.classList.contains('hidden')
        ) {

            tutupModal();

        }

    });


    // MEMILIH FOTO

    input.addEventListener('change', function () {

        var file = input.files[0];

        if (!file) return;


        // VALIDASI FORMAT

        if (!/^image\/(png|jpeg|webp)$/.test(file.type)) {

            error.textContent = 'Format harus JPG, PNG, atau WEBP.';

            error.classList.remove('hidden');

            input.value = '';

            return;

        }


        // VALIDASI UKURAN

        if (file.size > MAKS) {

            error.textContent = 'Ukuran foto maksimal 5 MB.';

            error.classList.remove('hidden');

            input.value = '';

            return;

        }


        // PREVIEW FOTO

        error.classList.add('hidden');

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
        }

        objectUrl = URL.createObjectURL(file);

        preview.src = objectUrl;
        preview.classList.remove('hidden');

        inisial.classList.add('hidden');

        modalPreview.src = objectUrl;
        modalPreview.classList.remove('hidden');

        modalInisial.classList.add('hidden');


        // TAMPILKAN TOMBOL SIMPAN

        btnSimpan.hidden = false;

    });


    // JIKA VALIDASI SERVER GAGAL, MODAL DIBUKA KEMBALI

    @if ($errors->has('foto'))
        bukaModal();
    @endif

})();

</script>

@endsection
