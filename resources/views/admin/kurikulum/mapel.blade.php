@extends('admin.layout')
@section('title', 'Mata Pelajaran')
@section('ad-attr') x-data="adMapel(@js($fase))" @endsection

{{-- Mata Pelajaran — Figma 3.04 (2222:67288), pop-up Tambah/Edit 3.05 (2222:67720). Simpan lewat /api/kurikulum/mapel.
     Pengelompokan per fase dari resources/data/a2_dummy.php ('mapel_fase'); jumlah rombel dari database. --}}
@php
    $kartu = [
        'kiri' => ['Wajib' => ['Mata Pelajaran Wajib', null], 'Pilihan' => ['Mata Pelajaran Pilihan', null]],
        'kanan' => ['Bahasa Asing' => ['Bahasa Asing Pilihan', 'badge'], 'Muatan Lokal' => ['Muatan Lokal', null], 'Agama' => ['Pendidikan Agama', 'Rombel campuran per agama']],
    ];
    // Kelompok lain (di luar lima kelompok baku) ikut ditampilkan di kolom kanan.
    foreach ($mapel->keys()->diff(['Wajib', 'Pilihan', 'Bahasa Asing', 'Muatan Lokal', 'Agama']) as $lain) { $kartu['kanan'][$lain] = [$lain, null]; }
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Mata Pelajaran" subtitle="Daftar mata pelajaran per fase sesuai Kurikulum Merdeka.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Mapel</button>
        </x-slot:actions>
    </x-admin.head>

    <form method="GET" style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px">
        <nav class="ad-tabs" style="flex:1;border-bottom:0">
            @foreach (['E' => 'Fase E (Kelas X)', 'F' => 'Fase F (Kelas XI & XII)'] as $f => $label)
                <a @class(['ad-tab', 'is-active' => $fase === $f]) href="{{ request()->fullUrlWithQuery(['fase' => $f]) }}">{{ $label }}</a>
            @endforeach
        </nav>
        <input type="hidden" name="fase" value="{{ $fase }}">
        <x-admin.search placeholder="Cari mapel…" />
    </form>

    <div class="ad-cols ad-cols--2" style="align-items:start">
        @foreach ($kartu as $kolom)
            <div class="ad-stack">
                @foreach ($kolom as $kelompok => [$judul, $ket])
                    @php($daftar = $mapel[$kelompok] ?? collect())
                    @continue($daftar->isEmpty() && request('q'))
                    <section class="ad-card">
                        <header class="ad-card__head">
                            <h2 class="ad-card__title">{{ $judul }}<span class="ad-count is-blue">{{ $daftar->count() }}</span></h2>
                            @if ($ket === 'badge')<x-admin.badge tone="violet">Identitas sekolah</x-admin.badge>@elseif ($ket)<span class="ad-note">{{ $ket }}</span>@endif
                        </header>
                        <div class="ad-table-wrap"><table class="ad-table">
                            <thead><tr><th style="width:18%">Kode</th><th>Nama</th><th style="width:20%">Jumlah rombel</th><th style="width:14%">Status</th><th style="width:44px"></th></tr></thead>
                            <tbody>
                                @forelse ($daftar as $m)
                                    <tr>
                                        <td class="is-muted">{{ $m->kode }}</td>
                                        <td><strong>{{ $m->nama }}</strong></td>
                                        <td>{{ $m->rombel }}</td>
                                        <td>@if ($m->aktif)<x-admin.badge tone="green">Aktif</x-admin.badge>@else<x-admin.badge tone="gray">Nonaktif</x-admin.badge>@endif</td>
                                        <td class="is-right"><button type="button" class="ad-icon-btn" title="Ubah mapel" aria-label="Ubah {{ $m->nama }}"
                                            x-on:click="ubah(@js(['id' => $m->id, 'kode' => $m->kode, 'nama' => $m->nama, 'kelompok' => $m->kelompokAsli ?? 'Wajib', 'aktif' => (bool) $m->aktif]))"><x-ui.icon name="pencil" :size="13" /></button></td>
                                    </tr>
                                @empty
                                    <tr class="ad-empty-row"><td colspan="5">Belum ada mapel di kelompok ini.</td></tr>
                                @endforelse
                            </tbody></table></div>
                    </section>
                @endforeach
            </div>
        @endforeach
    </div>

    {{-- Pop-up Tambah/Edit Mata Pelajaran (3.05) --}}
    <x-ui.modal name="mapel" width="max-w-[460px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="form.id ? 'Ubah Mata Pelajaran' : 'Tambah Mata Pelajaran'"></h2>
        <p class="ad-card__sub" style="font-size:12px">Mapel baru langsung dapat dipakai untuk membuat rombel.</p>
        <form class="ad-form" style="margin-top:14px" x-on:submit.prevent="simpan()" novalidate>
            <div class="ad-row-2">
                <div class="ad-field"><label for="mp-kode">Kode <span class="is-req">*</span></label><input id="mp-kode" class="ad-input" x-model="form.kode" placeholder="BA-05"></div>
                <div class="ad-field"><label for="mp-nama">Nama <span class="is-req">*</span></label><input id="mp-nama" class="ad-input" x-model="form.nama" placeholder="Bahasa Korea"></div>
            </div>
            {{-- TODO: data dari backend — fase belum disimpan (tabel mapel belum punya kolom fase). --}}
            <div class="ad-field" style="display:flex;align-items:center;justify-content:space-between"><span>Fase <span class="is-req">*</span></span>
                <div class="ad-seg"><button type="button" :class="form.fase === 'E' && 'is-active'" x-on:click="form.fase = 'E'">E</button><button type="button" :class="form.fase === 'F' && 'is-active'" x-on:click="form.fase = 'F'">F</button></div></div>
            <div class="ad-field"><label for="mp-kelompok">Kelompok <span class="is-req">*</span></label>
                <select id="mp-kelompok" x-model="form.kelompok">
                    <option value="Wajib">Mata Pelajaran Wajib</option><option value="Pilihan">Mata Pelajaran Pilihan</option>
                    <option value="Bahasa Asing">Bahasa Asing Pilihan</option><option value="Muatan Lokal">Muatan Lokal</option><option value="Agama">Pendidikan Agama</option>
                </select></div>
            <label class="ad-check" style="align-items:center"><input type="checkbox" class="ad-switch" x-model="form.aktif">
                <span><strong>Aktif</strong><small>Mapel muncul di daftar pembuatan rombel</small></span></label>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
            <div class="ad-modal-foot">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'mapel')">Batal</button>
                <button type="submit" class="ad-btn ad-btn--primary" :disabled="sibuk">Simpan Mapel</button>
            </div>
        </form>
    </x-ui.modal>
@endsection
