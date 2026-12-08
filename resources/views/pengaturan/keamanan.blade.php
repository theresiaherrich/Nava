@extends('layouts.app')

@section('title', 'Keamanan Akun - Portal Orang Tua')

@section('content')
@php
    $input = 'mt-2 w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-main placeholder:text-muted focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100';
    $label = 'block text-sm font-medium text-muted';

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
@endphp

<div class="space-y-5 p-7">

{{-- BREADCRUMB DAN HEADER --}}
<div class="space-y-3">
    <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
        <a href="{{ $dashboardUrl }}"
           class="text-muted transition hover:text-sky-600">
            Dashboard
        </a>

        <span class="text-muted">›</span>

        <span class="text-muted">Pengaturan</span>

        <span class="text-muted">›</span>

        <span class="font-semibold text-main" aria-current="page">
            Keamanan
        </span>
    </nav>

    <div>
        <h1 class="text-2xl font-bold text-main">
            Pengaturan Keamanan
        </h1>

        <p class="mt-1 text-sm text-muted">
            Kelola kata sandi dan perangkat yang masuk ke akun Anda.
        </p>
    </div>
</div>

    @if (session('status'))
        <div class="flex items-center gap-3 rounded-lg bg-blue-50 px-4 py-3 text-sm font-medium text-link" role="status">
            <x-portal.icon name="check" :size="16" />
            {{ session('status') }}
        </div>
    @endif

    <section class="grid gap-3 lg:grid-cols-3">

        {{-- UBAH KATA SANDI --}}
        <x-ui.card class="lg:col-span-2">
            <form method="POST" action="{{ route('pengaturan.password') }}" class="flex h-full flex-col">
                @csrf
                @method('PUT')

                <header class="flex items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <h2 class="flex items-center gap-3 font-semibold text-main">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <x-portal.icon name="lock" :size="18" />
                        </span>
                        Ubah Kata Sandi
                    </h2>
                </header>

                <div class="mt-5 space-y-5">
                    <div>
                        <label class="{{ $label }}">
                            Kata Sandi Saat Ini
                            <input
                                type="password"
                                name="current_password"
                                class="{{ $input }}"
                                autocomplete="current-password"
                                required
                            >
                        </label>
                        @error('current_password', 'password')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="grid gap-5 md:grid-cols-2">
                            <label class="{{ $label }}">
                                Kata Sandi Baru
                                <input
                                    type="password"
                                    name="password"
                                    class="{{ $input }}"
                                    placeholder="Minimal 8 karakter"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >
                            </label>

                            <label class="{{ $label }}">
                                Konfirmasi Kata Sandi Baru
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="{{ $input }}"
                                    placeholder="Ulangi kata sandi baru"
                                    autocomplete="new-password"
                                    required
                                >
                            </label>
                        </div>
                        @error('password', 'password')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-auto flex flex-wrap gap-2 border-t border-gray-100 pt-4 mt-6">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
                        style="background-color: #0EA5E9;"
                        onmouseover="this.style.backgroundColor='#0284C7'"
                        onmouseout="this.style.backgroundColor='#0EA5E9'"
                    >
                        Simpan Kata Sandi
                        <x-portal.icon name="check" :size="14" />
                    </button>

                    <button
                        type="reset"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </x-ui.card>

        {{-- TIPS KEAMANAN --}}
        <x-ui.card class="flex flex-col gap-4">
            <header class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
                    <x-portal.icon name="shield" :size="18" />
                </span>
                <h2 class="font-semibold text-main">Tips Keamanan</h2>
            </header>

            <ul class="space-y-3 text-sm leading-relaxed text-muted">
                <li class="rounded-lg bg-gray-50 p-3">
                    Gunakan kombinasi huruf, angka, dan simbol minimal 8 karakter.
                </li>
                <li class="rounded-lg bg-gray-50 p-3">
                    Jangan membagikan kata sandi kepada siapa pun, termasuk pihak yang mengaku dari sekolah.
                </li>
                <li class="rounded-lg bg-gray-50 p-3">
                    Keluarkan perangkat yang tidak dikenal dari daftar sesi aktif.
                </li>
            </ul>
        </x-ui.card>

    </section>

    {{-- SESI LOGIN AKTIF --}}
    <x-ui.card class="flex flex-col">

        <header class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-4">
            <h2 class="flex items-center gap-3 font-semibold text-main">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                    <x-portal.icon name="monitor" :size="18" />
                </span>
                Sesi Login Aktif
            </h2>

            <div class="flex items-center gap-3">
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                    {{ count($sesi) }} Perangkat
                </span>

                @if (count($sesi) > 1)
                    <form method="POST" action="{{ route('pengaturan.sesi.semua') }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                        >
                            Keluar dari Semua Perangkat Lain
                        </button>
                    </form>
                @endif
            </div>
        </header>

        <ul class="divide-y divide-gray-100">
            @foreach ($sesi as $s)
                <li class="flex items-center justify-between gap-3 py-4">

                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $s['kunci'] ? 'bg-gray-100 text-gray-600' : 'bg-blue-50 text-blue-600' }}">
                            <x-portal.icon name="monitor" :size="18" />
                        </span>

                        <div class="min-w-0">
                            <strong class="block text-sm font-semibold text-main">
                                {{ $s['perangkat'] }}
                            </strong>
                            <span class="text-xs text-muted">
                                {{ $s['waktu'] }} • {{ $s['ip'] }}
                            </span>
                        </div>
                    </div>

                    @if ($s['kunci'])
                        <form method="POST" action="{{ route('pengaturan.sesi.keluar', $s['kunci']) }}">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-main transition hover:bg-gray-50"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-link">
                            Perangkat ini
                        </span>
                    @endif

                </li>
            @endforeach
        </ul>

        <!-- <div class="mt-auto border-t border-gray-100 pt-4"> -->
            <!-- <a
                href="{{ url('/') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-main transition hover:bg-gray-50"
            >
                &larr; Kembali ke Dashboard
            </a>
        </div> -->

    </x-ui.card>

</div>
@endsection