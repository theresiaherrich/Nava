@extends('admin.layout')
@section('title', 'Format Rapor')
@section('ad-attr') x-data="adFormatRapor(@js([
    'template' => $template, 'contoh' => $contoh,
    'form' => [
        'kop_1' => $f['kop_1'] ?? '', 'kop_2' => $f['kop_2'] ?? '', 'sekolah' => $sekolah?->nama ?? '', 'alamat' => $sekolah?->alamat ?? '',
        'kontak' => trim(($sekolah?->telepon ?? '').' · '.($f['situs'] ?? $sekolah?->email ?? ''), ' ·'),
        'kepala' => $sekolah?->kepala_sekolah ?? '', 'nip' => $sekolah?->nip_kepala_sekolah ?? '',
        'tempat' => $template['STS']['tempat_cetak'] ?: ($sekolah?->kota ?? ''), 'tgl_sts' => $f['tanggal_sts'] ?? '', 'tgl_sem' => $f['tanggal_semester'] ?? '',
        'komp' => ['capaian' => (bool) $template['SAS']['tampilkan_deskripsi']] + ($f['komponen'] ?? []),
    ],
]))" @endsection

{{-- Format Rapor — Figma 7.01 (2222:72904). Tersimpan: tempat cetak & capaian kompetensi (template_rapor, PUT /api/kurikulum/template-rapor/{id}).
     Identitas sekolah dikelola Operator (PUT /api/master/sekolah hanya untuk ADMIN). Kop/logo/kontak/tanggal/komponen lain: resources/data/a2_dummy.php. --}}
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Format Rapor" subtitle="Atur kop, identitas, dan komponen yang tampil di rapor.">
        <x-slot:actions>
            <span class="ad-note" x-show="berubah()" x-cloak>Perubahan belum disimpan</span>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || !berubah()" x-on:click="simpan()">Simpan Format</button>
        </x-slot:actions>
    </x-admin.head>

    <div class="ad-cols ad-cols--40" style="align-items:start">
        <section class="ad-card">
            <header class="ad-card__head"><h2 class="ad-card__title">Pengaturan</h2></header>
            <div class="ad-card__body ad-form ad-sections">
                <div class="ad-form">
                    <h3 class="ad-sec-title">Kop &amp; Identitas</h3>
                    {{-- TODO: data dari backend — logo & kop baris 1–2 belum punya kolom; unggah belum tersedia. --}}
                    <div class="ad-check" style="align-items:center;cursor:default"><span class="ad-paper__logo" style="width:40px;height:40px;font-size:16px">S</span>
                        <span style="flex:1"><strong>{{ $f['logo']['nama'] ?? 'logo.png' }}</strong><small>{{ $f['logo']['info'] ?? '' }}</small></span>
                        <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" disabled title="Unggah logo belum tersedia"><x-ui.icon name="upload" :size="12" />Ganti</button></div>
                    <div class="ad-field"><label for="fr-k1">Baris 1</label><input id="fr-k1" class="ad-input" x-model="form.kop_1"></div>
                    <div class="ad-field"><label for="fr-k2">Baris 2</label><input id="fr-k2" class="ad-input" x-model="form.kop_2"></div>
                    <div class="ad-field"><label for="fr-nama">Nama sekolah</label><input id="fr-nama" class="ad-input" x-model="form.sekolah" disabled></div>
                    <div class="ad-field"><label for="fr-alamat">Alamat</label><input id="fr-alamat" class="ad-input" x-model="form.alamat" disabled></div>
                    <div class="ad-field"><label for="fr-kontak">Kontak</label><input id="fr-kontak" class="ad-input" x-model="form.kontak"></div>
                    <p class="ad-field__hint">Nama sekolah, alamat, dan kepala sekolah diubah oleh Operator (Identitas Sekolah).</p>
                </div>
                <div class="ad-form">
                    <h3 class="ad-sec-title">Kepala Sekolah</h3>
                    <div class="ad-row-2">
                        <div class="ad-field"><label for="fr-kepala">Nama</label><input id="fr-kepala" class="ad-input" x-model="form.kepala" disabled></div>
                        <div class="ad-field"><label for="fr-nip">NIP</label><input id="fr-nip" class="ad-input" x-model="form.nip" disabled></div>
                    </div>
                    <div class="ad-dropzone"><x-ui.icon name="upload" :size="14" /><span>Unggah tanda tangan (opsional) · PNG transparan</span>
                        <button type="button" class="ad-link" disabled title="Unggah tanda tangan belum tersedia" style="border:0;background:none;opacity:.6">Pilih berkas</button></div>
                </div>
                <div class="ad-form">
                    <h3 class="ad-sec-title">Tanggal Rapor</h3>
                    <div class="ad-field"><label for="fr-tempat">Tempat</label><input id="fr-tempat" class="ad-input" x-model="form.tempat"></div>
                    <div class="ad-row-2">
                        <div class="ad-field"><label for="fr-tsts">Tanggal Rapor STS</label><input id="fr-tsts" type="date" class="ad-input" x-model="form.tgl_sts"></div>
                        <div class="ad-field"><label for="fr-tsem">Tanggal Rapor Semester</label><input id="fr-tsem" type="date" class="ad-input" x-model="form.tgl_sem"></div>
                    </div>
                </div>
                <div class="ad-form">
                    <h3 class="ad-sec-title">Komponen yang ditampilkan</h3>
                    <div class="ad-row-2" style="gap:10px 16px">
                        @foreach (['capaian' => 'Capaian kompetensi', 'kokurikuler' => 'Kokurikuler', 'ekstrakurikuler' => 'Ekstrakurikuler', 'ketidakhadiran' => 'Ketidakhadiran', 'catatan_wali' => 'Catatan wali kelas', 'qr' => 'QR verifikasi'] as $k => $label)
                            <label class="ad-toggle"><input type="checkbox" class="ad-switch" x-model="form.komp.{{ $k }}"><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                    <div class="ad-info"><x-ui.icon name="info" :size="14" /><span>Yang tersimpan ke rapor: tempat cetak dan capaian kompetensi. Kop baris 1–2, kontak, tanggal, dan komponen lain baru berlaku di pratinjau (belum didukung backend).</span></div>
                    <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
                </div>
            </div>
        </section>

        <section class="ad-card ad-sticky-side">
            <header class="ad-card__head">
                <span class="ad-actions"><span class="ad-seg"><button type="button" :class="jenis === 'STS' && 'is-active'" x-on:click="jenis = 'STS'">Rapor STS</button><button type="button" :class="jenis === 'SAS' && 'is-active'" x-on:click="jenis = 'SAS'">Rapor Semester</button></span>
                    <x-admin.badge tone="blue"><span x-text="`${kertas.halaman} halaman`"></span></x-admin.badge></span>
                <span class="ad-note" x-text="`Pratinjau langsung · data contoh ${contoh?.STS?.siswa?.nama ?? '—'}`"></span>
            </header>
            @include('admin.kurikulum._kertas-rapor')
        </section>
    </div>
@endsection
