@extends('admin.layout')
@section('title', 'Tahun Ajaran & Semester')
@section('ad-attr') x-data="adTahunAjaran(@js($saran))" @endsection

{{-- Tahun Ajaran & Semester — Figma 3.02 (2222:66779), pop-up Aktifkan 3.03 (2222:67019).
     Aksi lewat /api/kurikulum/tahun-ajaran & /semester/{id}/aktifkan. Tanggal semester dari resources/data/a2_dummy.php. --}}
@php($tgl = fn ($d, $f = 'j M Y') => $d?->locale('id')->translatedFormat($f) ?? '—')
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Tahun Ajaran & Semester" subtitle="Atur semester aktif untuk seluruh modul SIAKAD.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Tahun Ajaran</button>
        </x-slot:actions>
    </x-admin.head>

    @if ($aktif)
        <div class="ad-hero">
            <span class="ad-hero__icon"><x-ui.icon name="calendar" :size="20" /></span>
            <div style="flex:1;min-width:0">
                <p class="ad-hero__label">Semester aktif</p>
                <p class="ad-hero__title">{{ $aktif->ta }} · {{ $aktif->nama }}</p>
                <p class="ad-hero__sub">{{ $tgl($aktif->mulai, 'j F') }} – {{ $tgl($aktif->selesai, 'j F Y') }} · dipakai oleh Presensi, Akademik, BK, dan Portal Orang Tua</p>
            </div>
            <x-admin.badge tone="blue"><x-ui.icon name="check" :size="11" />Aktif</x-admin.badge>
        </div>
    @endif

    <div class="ad-cols ad-cols--68">
        <section class="ad-card">
            <header class="ad-card__head"><div><h2 class="ad-card__title">Daftar Tahun Ajaran</h2><p class="ad-card__sub">{{ $jumlahTa }} tahun ajaran · {{ $daftar->count() }} semester</p></div></header>
            <div class="ad-table-wrap"><table class="ad-table">
                <thead><tr><th>Tahun Ajaran</th><th>Semester</th><th>Mulai</th><th>Selesai</th><th>Status</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($daftar as $s)
                        <tr>
                            <td><strong>{{ $s->ta }}</strong></td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $tgl($s->mulai) }}</td>
                            <td>{{ $tgl($s->selesai) }}</td>
                            <td><x-admin.badge :tone="['Aktif' => 'blue', 'Akan datang' => 'gray', 'Selesai' => 'gray'][$s->status]">{{ $s->status }}</x-admin.badge></td>
                            <td class="is-right" style="white-space:nowrap">
                                @if ($s->status === 'Akan datang')
                                    <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" style="margin-right:6px" x-on:click="konfirmasi(@js(['id' => $s->id, 'label' => $s->ta.' '.$s->nama, 'nama' => $s->nama]))">Aktifkan</button>
                                @endif
                                {{-- TODO: data dari backend — tanggal semester belum punya kolom/endpoint ubah. --}}
                                <button type="button" class="ad-icon-btn" disabled title="Tanggal semester belum dapat diubah (belum ada di backend)" aria-label="Ubah {{ $s->ta }} {{ $s->nama }}"><x-ui.icon name="pencil" :size="13" /></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody></table></div>
        </section>

        <section class="ad-card" style="align-self:start">
            <header class="ad-card__head"><h2 class="ad-card__title">Ketentuan</h2></header>
            <ul class="ad-rules">
                <li><x-ui.icon name="info" :size="14" />Hanya satu semester yang dapat aktif.</li>
                <li><x-ui.icon name="archive" :size="14" />Data semester sebelumnya tetap tersimpan dan dapat dilihat di Arsip Rapor.</li>
                <li class="is-warn"><x-ui.icon name="alert" :size="14" />Pastikan rapor semester berjalan sudah diterbitkan sebelum mengaktifkan semester berikutnya.</li>
            </ul>
        </section>
    </div>

    {{-- Pop-up Aktifkan Semester (3.03) --}}
    <x-ui.modal name="aktifkan" width="max-w-[460px]">
        <span class="ad-modal-icon"><x-ui.icon name="calendar" :size="18" /></span>
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Aktifkan ${pilih.label}?`"></h2>
        <p class="ad-card__sub" style="font-size:12px;margin-top:6px" x-text="`Seluruh menu akan memakai semester ${pilih.nama}. Pastikan rapor {{ $aktivasi['semester'] }} sudah diterbitkan.`"></p>
        <div class="ad-form" style="margin-top:14px">
            <div @class(['ad-info', 'is-warn' => $aktivasi['kelasTerbit'] < $aktivasi['kelas'], 'is-green' => $aktivasi['kelasTerbit'] >= $aktivasi['kelas']])>
                <x-ui.icon name="alert" :size="14" /><span>Rapor STS {{ $aktivasi['semester'] }}: <strong>{{ $aktivasi['kelasTerbit'] }} dari {{ $aktivasi['kelas'] }} kelas</strong> sudah terbit.</span></div>
            {{-- TODO: data dari backend — endpoint aktifkan semester belum mendukung penyalinan rombel & wali kelas. --}}
            <label class="ad-check is-disabled" title="Penyalinan otomatis belum tersedia di backend"><input type="checkbox" disabled>
                <span><strong>Salin rombel dan wali kelas dari semester sebelumnya</strong><small>{{ $aktivasi['rombel'] }} rombel dan {{ $aktivasi['wali'] }} wali kelas · penyalinan otomatis belum tersedia, atur manual setelah aktif</small></span></label>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'aktifkan')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="aktifkan()">Aktifkan</button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Tambah Tahun Ajaran --}}
    <x-ui.modal name="ta-baru" width="max-w-[420px]">
        <h2 class="ad-card__title" style="font-size:16px">Tambah Tahun Ajaran</h2>
        <p class="ad-card__sub" style="font-size:12px">Semester Ganjil dan Genap dibuat otomatis, belum aktif.</p>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-field"><label for="ta-nama">Tahun ajaran <span class="is-req">*</span></label>
                <input id="ta-nama" class="ad-input" x-model="nama" placeholder="Contoh: {{ $saran }}" inputmode="numeric"><p class="ad-field__hint">Format TTTT/TTTT</p></div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'ta-baru')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpan()">Simpan</button>
        </div>
    </x-ui.modal>
@endsection
