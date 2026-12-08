@extends('layouts.app')

@section('title', 'Pelengkap Rapor')

@push('styles')
    @vite(['resources/css/walas-pelengkap.css', 'resources/js/walas-pelengkap.js'])
@endpush

{{-- Pelengkap Rapor Wali Kelas — Figma wali kelas 3.01 (utama), 3.02 (data A1 belum ada), 3.03 (terkunci). --}}
@section('content')
@php($namaKelas = $halaman['kelas']['nama'] ?? '')
<div class="pl-page" x-data="walasPelengkap(JSON.parse(document.getElementById('data-pelengkap').textContent))">
    <x-ui.json-data id="data-pelengkap" :data="$halaman" />

    <header class="pl-head">
        <div>
            <p class="pl-eyebrow">SMA Negeri 1 Kota Malang · Wali Kelas</p>
            <h1 class="pl-title">Pelengkap Rapor — {{ $namaKelas }}</h1>
            <p class="pl-subtitle">Lengkapi catatan wali kelas dan periksa kehadiran serta ekstrakurikuler sebelum rapor dicetak.</p>
        </div>
        <div class="pl-head__aksi" x-show="!memuat" x-cloak>
            <template x-if="!terkunci">
                <div class="pl-head__aksi">
                    <span class="pl-badge" :class="jumlahBelum ? 'is-warning' : 'is-success'" x-text="`${jumlahLengkap}/${baris.length} lengkap`"></span>
                    <span class="pl-status" :class="`is-${simpan}`" role="status">
                        <span class="pl-spin" x-show="simpan === 'menyimpan'"></span>
                        <x-ui.icon name="check-circle" :size="14" x-show="simpan === 'tersimpan'" />
                        <x-ui.icon name="alert" :size="14" x-show="simpan === 'gagal'" />
                        <x-ui.icon name="alert-circle" :size="14" x-show="simpan === 'offline'" />
                        <span x-show="simpan === 'tersimpan'" x-text="waktuSimpan ? `Tersimpan otomatis · ${waktuSimpan}` : 'Tersimpan'"></span>
                        <span x-show="simpan === 'menyimpan'">Menyimpan…</span>
                        <span x-show="simpan === 'gagal'">Gagal menyimpan ·</span>
                        <button type="button" x-show="simpan === 'gagal'" x-on:click="cobaLagi()">Coba lagi</button>
                        <span x-show="simpan === 'offline'">Offline — perubahan belum tersimpan</span>
                    </span>
                    <button type="button" class="pl-btn" x-on:click="simpanSemua()" :disabled="simpan === 'menyimpan'">Simpan</button>
                </div>
            </template>
            <template x-if="terkunci">
                <span class="pl-badge is-kunci"><x-ui.icon name="lock" :size="12" /><span x-text="`${jumlahLengkap}/${baris.length} · Terkunci`"></span></span>
            </template>
        </div>
    </header>

    <section class="pl-card pl-filter">
        <span class="pl-label">Periode</span>
        <div class="pl-seg" role="group" aria-label="Periode rapor">
            <button type="button" :class="periode === 'STS' && 'is-active'" :aria-pressed="periode === 'STS'" x-on:click="gantiPeriode('STS')">Rapor STS</button>
            <button type="button" :class="periode === 'SAS' && 'is-active'" :aria-pressed="periode === 'SAS'" x-on:click="gantiPeriode('SAS')">Rapor Semester</button>
        </div>
        <label class="pl-select">
            <span>Status:</span>
            <select x-model="filterStatus" aria-label="Filter status">
                <option value="semua">Semua siswa</option>
                <option value="belum">Belum lengkap</option>
                <option value="lengkap">Lengkap</option>
            </select>
            <x-ui.icon name="chevron-down" :size="12" />
        </label>
        <label class="pl-search">
            <x-ui.icon name="search" :size="13" />
            <input type="search" x-model="cari" placeholder="Cari nama atau NIS…" aria-label="Cari nama atau NIS">
        </label>
        <a class="pl-link" href="{{ url('/wali-kelas/cetak-rapor') }}">Lihat pratinjau rapor →</a>
    </section>

    <p class="pl-error" role="alert" x-show="error" x-text="error" x-cloak></p>

    {{-- Banner: terkunci / data A1 belum ada / data dari modul lain --}}
    <section class="pl-banner is-kunci" x-show="!memuat && terkunci" x-cloak>
        <span class="pl-banner__icon"><x-ui.icon name="lock" :size="14" /></span>
        <div><p class="pl-banner__title" x-text="`Pelengkap rapor ${labelPeriode} terkunci`"></p>
            <p class="pl-banner__text" x-text="`Terkunci bersama nilai${tanggalKunci ? ' pada ' + tanggalKunci : ''}. Catatan wali kelas tidak dapat diubah lagi.`"></p></div>
    </section>
    <section class="pl-banner is-a1" x-show="!memuat && !terkunci && !a1Tersedia" x-cloak>
        <span class="pl-banner__icon"><x-ui.icon name="alert" :size="14" /></span>
        <div><p class="pl-banner__title">Data kehadiran belum tersedia</p>
            <p class="pl-banner__text">Rekap kehadiran resmi dari Presensi (A1) belum tersedia untuk periode ini. Catatan wali kelas tetap dapat diisi.</p></div>
    </section>
    <section class="pl-banner" x-show="!memuat && !terkunci && a1Tersedia" x-cloak>
        <span class="pl-banner__icon"><x-ui.icon name="lock" :size="14" /></span>
        <div><p class="pl-banner__title">Data dari modul lain</p>
            <p class="pl-banner__text">Kehadiran diambil otomatis dari Presensi (A1) dan predikat ekstrakurikuler dari Kesiswaan. Kolom abu-abu tidak dapat diubah di halaman ini.</p></div>
    </section>

    <div class="pl-cards">
        <section class="pl-card pl-stat">
            <p class="pl-stat__label">Catatan wali kelas</p>
            <p class="pl-stat__value"><span x-text="jumlahLengkap"></span><small x-text="`/ ${baris.length}`"></small></p>
            <div class="pl-bar"><span :class="terkunci && 'is-kunci'" :style="`width: ${persenCatatan}%`"></span></div>
        </section>
        <section class="pl-card pl-stat">
            <p class="pl-stat__label">Kehadiran (Presensi A1)</p>
            <span class="pl-badge pl-badge--lg" :class="a1Tersedia ? 'is-success' : 'is-warning'" x-text="a1Tersedia ? 'Tersedia' : 'Belum tersedia'"></span>
            {{-- TODO: data dari backend — waktu sinkron rekap A1 belum dicatat terpisah; dipakai waktu simpan data A1 terakhir. --}}
            <p class="pl-stat__hint" x-text="a1Tersedia ? `Diperbarui ${waktuA1}` : 'Menunggu rekap resmi dari Presensi (A1)'"></p>
        </section>
        <section class="pl-card pl-stat">
            <p class="pl-stat__label">Predikat ekstrakurikuler</p>
            <p class="pl-stat__value"><span x-text="jumlahEkskul"></span><small x-text="`/ ${baris.length}`"></small></p>
            <p class="pl-stat__hint" x-text="baris.length - jumlahEkskul ? `${baris.length - jumlahEkskul} siswa belum dinilai Kesiswaan` : 'Semua siswa sudah dinilai'"></p>
        </section>
        <section class="pl-card pl-templat" :class="terkunci && 'is-kunci'">
            <p class="pl-templat__title">Templat catatan cepat</p>
            <div class="pl-templat__chips">
                @foreach ($halaman['templat_catatan'] as $label => $teks)
                    <button type="button" class="pl-chip" :disabled="terkunci" x-on:mousedown.prevent x-on:click="sisipkan(@js($teks))">+ {{ $label }}</button>
                @endforeach
            </div>
            <p class="pl-templat__hint">Klik untuk menyisipkan, lalu sesuaikan.</p>
        </section>
    </div>

    <section class="pl-card pl-tablecard" id="pl-tabel">
        <header class="pl-tablecard__head">
            <h2>Daftar Peserta Didik</h2>
            <p x-text="`${baris.length} siswa · Kelas {{ $namaKelas }} · menampilkan ${tampil.length}`"></p>
        </header>
        <div class="pl-scroll">
            <table class="pl-table">
                <colgroup>
                    <col class="pl-c-no"><col class="pl-c-nis"><col class="pl-c-nama"><col class="pl-c-hadir"><col class="pl-c-hadir"><col class="pl-c-hadir">
                    <col class="pl-c-ekskul"><col class="pl-c-catatan"><col class="pl-c-status">
                </colgroup>
                <thead>
                    <tr class="pl-thead-1">
                        <th rowspan="2">No</th><th rowspan="2">NIS</th><th rowspan="2">Nama Siswa</th>
                        <th colspan="3" class="is-abu pl-grup"><x-ui.icon name="lock" :size="10" />KEHADIRAN · dari A1</th>
                        <th rowspan="2" class="is-abu"><span class="pl-th-ikon"><x-ui.icon name="lock" :size="10" />Ekstrakurikuler</span></th>
                        <th rowspan="2">Catatan Wali Kelas</th><th rowspan="2">Status</th>
                    </tr>
                    <tr class="pl-thead-2"><th class="is-abu">Sakit</th><th class="is-abu">Izin</th><th class="is-abu">Alpa</th></tr>
                </thead>
                <tbody>
                    <template x-for="(b, i) in tampil" :key="b.id">
                        <tr>
                            <td class="pl-muted" x-text="baris.indexOf(b) + 1"></td>
                            <td class="pl-muted" x-text="b.nis"></td>
                            <td class="pl-nama" x-text="b.nama"></td>
                            <td class="is-abu pl-angka" x-text="angkaHadir(b.sakit)"></td>
                            <td class="is-abu pl-angka" x-text="angkaHadir(b.izin)"></td>
                            <td class="is-abu pl-angka" x-text="angkaHadir(b.alpa)"></td>
                            <td class="is-abu">
                                <template x-if="adaPredikat(b)">
                                    <div class="pl-ekskul">
                                        <template x-for="e in b.ekskul.filter(x => x.predikat)" :key="e.nama">
                                            <span class="pl-ekskul__chip"><span x-text="`${e.nama} · `"></span><strong x-text="e.predikat"></strong></span>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="!adaPredikat(b)">
                                    <span class="pl-belum-dinilai"><x-ui.icon name="alert-circle" :size="12" />Belum dinilai</span>
                                </template>
                            </td>
                            <td class="pl-catatan">
                                <textarea rows="2" :maxlength="maks" :readonly="terkunci" :data-catatan="b.id"
                                          :aria-label="`Catatan wali kelas untuk ${b.nama}`" placeholder="Tulis catatan untuk siswa…"
                                          :class="{ 'is-kosong': !lengkap(b) && !terkunci, 'is-kunci': terkunci }"
                                          :value="b.catatan" x-on:input="ubah(b, $event.target.value)"
                                          x-on:focus="aktif = b.id; fokus = b.id" x-on:blur="fokus = null"></textarea>
                                <small :class="{ 'is-fokus': fokus === b.id, 'is-lebih': b.catatan.length > maks }" x-text="`${b.catatan.length}/${maks}`"></small>
                            </td>
                            <td><span class="pl-badge" :class="lengkap(b) ? 'is-success' : 'is-warning'" x-text="lengkap(b) ? 'Lengkap' : 'Belum lengkap'"></span></td>
                        </tr>
                    </template>
                    <tr x-show="memuat"><td colspan="9" class="pl-empty">Memuat pelengkap rapor…</td></tr>
                    <tr x-show="!memuat && !tampil.length" x-cloak><td colspan="9" class="pl-empty">Tidak ada siswa yang cocok.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="pl-sticky" x-show="!memuat && !terkunci" x-cloak>
        <p x-show="jumlahBelum"><x-ui.icon name="alert-circle" :size="14" /><strong x-text="`${jumlahBelum} siswa belum lengkap.`"></strong>
            <span>Rapor tetap bisa dicetak setelah nilai dikunci, namun kolom catatan akan kosong.</span></p>
        <p x-show="!jumlahBelum" class="is-ok"><x-ui.icon name="check-circle" :size="14" /><strong>Semua catatan wali kelas sudah lengkap.</strong></p>
        <div>
            <button type="button" class="pl-btn-outline" x-show="jumlahBelum" x-on:click="tampilkanBelum()">Tampilkan yang belum lengkap</button>
            <button type="button" class="pl-btn" x-on:click="simpanSemua()" :disabled="simpan === 'menyimpan'">Simpan</button>
        </div>
    </footer>

    {{-- Toast gagal simpan dengan aksi "Coba lagi" (store toast global belum mendukung aksi). --}}
    <div class="pl-toast" role="alert" x-show="gagal" x-transition.opacity x-cloak>
        <span class="pl-toast__icon"><x-ui.icon name="alert-circle" :size="14" /></span>
        <span class="pl-toast__text">Gagal menyimpan catatan</span>
        <button type="button" x-on:click="cobaLagi()">Coba lagi</button>
    </div>
</div>
@endsection
