@extends('admin.layout')
@section('title', 'Data Siswa')
@section('ad-attr') x-data="adSiswa()" @endsection

{{-- Data Siswa — Figma 2.04 (2222:63407), pop-up Impor 2.05 (2222:63767). Aksi lewat /api/master/siswa & /siswa-impor. --}}
@php($A = \App\Http\Controllers\Web\Admin\AdminPageController::class)
@section('halaman')
    <x-admin.head peran="Operator" title="Data Siswa" subtitle="Data induk siswa yang dipakai seluruh modul SIAKAD.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="unduhFormat()"><x-ui.icon name="download" :size="14" />Unduh Format Excel</button>
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('open-modal', 'impor')"><x-ui.icon name="upload" :size="14" />Impor Excel</button>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Siswa</button>
        </x-slot:actions>
    </x-admin.head>

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="tingkat" label="Tingkat" :value="$filter['tingkat']" :options="['' => 'Semua', 'X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <x-admin.select name="kelas" label="Kelas asal" :value="$filter['kelas']" :options="['' => 'Semua'] + $kelas->all()" />
        <x-admin.select name="agama" label="Agama" :value="$filter['agama']" :options="['' => 'Semua'] + $agama->all()" />
        <x-admin.search placeholder="Cari nama, NIS, atau NISN…" />
    </form>

    <section class="ad-card ad-mt">
        <header class="ad-card__head"><div><h2 class="ad-card__title">Daftar Siswa</h2><p class="ad-card__sub">{{ $A::angka($total) }} siswa aktif · urut nama A–Z</p></div></header>
        <div class="ad-table-wrap">
            <table class="ad-table">
                <thead><tr><th>No</th><th>NIS</th><th>NISN</th><th>Nama</th><th class="is-num">L/P</th><th>Agama</th><th>Kelas Asal</th><th>Orang Tua</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($siswa as $i => $s)
                        <tr>
                            <td class="is-muted">{{ $siswa->firstItem() + $i }}</td>
                            <td class="is-muted">{{ $s->nis }}</td>
                            <td class="is-muted">{{ $s->nisn ?? '—' }}</td>
                            <td><strong>{{ $s->nama }}</strong></td>
                            <td class="is-num">{{ $s->jenis_kelamin ?? '—' }}</td>
                            <td>{{ $s->agama ?? '—' }}</td>
                            <td><span class="ad-chip is-kelas">{{ $s->kelas }}</span></td>
                            <td>@if ($s->terhubung)<x-admin.badge tone="green">Terhubung</x-admin.badge>@else<x-admin.badge tone="orange">Belum</x-admin.badge>@endif</td>
                            <td class="is-right"><button type="button" class="ad-icon-btn" title="Ubah siswa" aria-label="Ubah {{ $s->nama }}"
                                x-on:click="ubah(@js(['id' => $s->id_siswa, 'nis' => $s->nis, 'nisn' => $s->nisn ?? '', 'nama' => $s->nama, 'jenis_kelamin' => $s->jenis_kelamin ?? '', 'id_agama' => $s->id_agama ?? '', 'id_kelas' => $s->id_kelas]))"><x-ui.icon name="pencil" :size="13" /></button></td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="9">Tidak ada siswa yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Kelas asal = kelas administratif siswa pada semester ini</span>
            <x-admin.pager :paginator="$siswa" />
        </footer>
    </section>

    {{-- Pop-up Tambah/Ubah Siswa --}}
    <x-ui.modal name="siswa" width="max-w-[520px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="form.id ? 'Ubah Data Siswa' : 'Tambah Siswa'"></h2>
        <p class="ad-card__sub" style="font-size:12px">Data induk dipakai di Presensi, Akademik, BK, dan Portal Orang Tua.</p>
        <form class="ad-form" style="margin-top:16px" x-on:submit.prevent="simpan()" novalidate>
            <div class="ad-row-2">
                <div class="ad-field"><label for="sw-nis">NIS <span class="is-req">*</span></label><input id="sw-nis" class="ad-input" x-model="form.nis"></div>
                <div class="ad-field"><label for="sw-nisn">NISN</label><input id="sw-nisn" class="ad-input" x-model="form.nisn" inputmode="numeric" maxlength="10"></div>
            </div>
            <div class="ad-field"><label for="sw-nama">Nama lengkap <span class="is-req">*</span></label><input id="sw-nama" class="ad-input" x-model="form.nama"></div>
            <div class="ad-row-2">
                <div class="ad-field"><label for="sw-jk">Jenis kelamin</label><select id="sw-jk" x-model="form.jenis_kelamin"><option value="">—</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                <div class="ad-field"><label for="sw-agama">Agama</label><select id="sw-agama" x-model="form.id_agama"><option value="">—</option>@foreach ($agama as $id => $nama)<option value="{{ $id }}">{{ $nama }}</option>@endforeach</select></div>
            </div>
            <div class="ad-field" x-show="!form.id"><label for="sw-kelas">Kelas asal <span class="is-req">*</span></label><select id="sw-kelas" x-model="form.id_kelas"><option value="">Pilih kelas</option>@foreach ($kelas as $id => $nama)<option value="{{ $id }}">{{ $nama }}</option>@endforeach</select></div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
            <div class="ad-modal-foot">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'siswa')">Batal</button>
                <button type="submit" class="ad-btn ad-btn--primary" :disabled="sibuk" x-text="form.id ? 'Simpan Perubahan' : 'Simpan Siswa'"></button>
            </div>
        </form>
    </x-ui.modal>

    {{-- Pop-up Impor Data Siswa (2.05): Unggah berkas → Periksa data → Simpan --}}
    <x-ui.modal name="impor" width="max-w-[640px]">
        <h2 class="ad-card__title" style="font-size:16px">Impor Data Siswa</h2>
        <p class="ad-card__sub" style="font-size:12px">Unggah berkas Excel sesuai format, periksa hasilnya, lalu simpan.</p>
        <ol style="display:flex;gap:18px;margin:14px 0;font-size:12px">
            <template x-for="(l, i) in ['Unggah berkas', 'Periksa data', 'Simpan']" :key="i">
                <li style="display:flex;align-items:center;gap:6px" :style="langkah >= i + 1 ? 'color:#0b6aa8;font-weight:700' : 'color:#6b7789'">
                    <span class="ad-avatar" style="width:20px;height:20px;font-size:10px" x-text="i + 1"></span><span x-text="l"></span></li>
            </template>
        </ol>
        <div class="ad-check" style="cursor:default">
            <x-ui.icon name="sheet" :size="18" class="text-success" />
            <span style="flex:1"><strong x-text="berkas ? berkas.name : 'Belum ada berkas'"></strong>
                <small x-text="hasil ? `${hasil.total} baris · ${Math.max(1, Math.round(berkas.size / 1024))} KB` : 'Format .xlsx, .xls, atau .csv · maks. 5 MB'"></small></span>
            <label class="ad-link" style="cursor:pointer">{{-- --}}<span x-text="berkas ? 'Ganti berkas' : 'Pilih berkas'"></span>
                <input type="file" accept=".xlsx,.xls,.csv" hidden x-on:change="pilih($event.target.files[0])"></label>
        </div>
        <template x-if="hasil">
            <div>
                <div class="ad-badges" style="margin:12px 0">
                    <span class="ad-badge is-green" x-text="`${hasil.valid} baris valid`"></span>
                    <span class="ad-badge is-red" x-show="hasil.gagal.length" x-text="`${hasil.gagal.length} baris bermasalah`"></span>
                </div>
                <div class="ad-table-wrap" x-show="hasil.gagal.length" style="border:1px solid #e6eaf0;border-radius:8px">
                    <table class="ad-table"><thead><tr><th>Baris</th><th>Kolom</th><th>Nilai</th><th>Masalah</th></tr></thead>
                        <tbody><template x-for="m in masalah" :key="m.k"><tr><td x-text="m.baris"></td><td x-text="m.kolom"></td><td x-text="m.nilai"></td><td style="color:#b42323" x-text="m.pesan"></td></tr></template></tbody></table>
                </div>
                <div class="ad-form" style="margin-top:12px" x-show="hasil.gagal.length">
                    <label class="ad-check"><input type="radio" value="valid" x-model="pilihan"><span><strong>Simpan baris valid saja</strong><small x-text="`${hasil.gagal.length} baris bermasalah dilewati`"></small></span></label>
                    <label class="ad-check"><input type="radio" value="ulang" x-model="pilihan"><span><strong>Perbaiki berkas lalu unggah ulang</strong><small>Tidak ada data yang disimpan</small></span></label>
                </div>
            </div>
        </template>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'impor')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || !hasil || !hasil.valid || pilihan === 'ulang'" x-on:click="simpanImpor()"
                    x-text="hasil ? `Simpan ${hasil.valid} Data` : 'Simpan Data'"></button>
        </div>
    </x-ui.modal>
@endsection
