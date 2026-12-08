@extends('layouts.app')

@section('title', 'Rekap Nilai (DKN)')

@push('styles')
    @vite(['resources/css/walas-rekap.css', 'resources/js/walas-rekap.js'])
@endpush

{{-- Rekap Nilai (DKN) Wali Kelas — Figma wali kelas 4.01 (per siswa), 4.02 (kelengkapan per mapel), 4.03 (dropdown ekspor). --}}
@section('content')
<div class="rk-page" x-data="walasRekap(JSON.parse(document.getElementById('data-rekap').textContent))">
    <x-ui.json-data id="data-rekap" :data="$halaman" />

    <header class="rk-head">
        <div>
            <p class="rk-eyebrow">SMA Negeri 1 Kota Malang · Wali Kelas</p>
            <h1 class="rk-title">Rekap Nilai (DKN)</h1>
            <p class="rk-subtitle">Pantau kelengkapan dan ringkasan nilai seluruh mata pelajaran kelas {{ $halaman['kelas']['nama'] ?? '' }}.</p>
        </div>
        <div class="rk-ekspor" x-on:click.outside="eksporBuka = false" x-on:keydown.escape="eksporBuka = false">
            <button type="button" class="rk-btn-outline" x-on:click="eksporBuka = !eksporBuka" :aria-expanded="eksporBuka" aria-haspopup="menu" :disabled="!dkn || sibuk">
                <x-ui.icon name="download" :size="14" /><span>Ekspor Excel</span><x-ui.icon name="chevron-down" :size="12" />
            </button>
            <div class="rk-menu" role="menu" x-show="eksporBuka" x-cloak>
                <button type="button" role="menuitem" class="rk-menu__item" x-on:click="ekspor('xlsx')">
                    <x-ui.icon name="sheet" :size="14" class="rk-menu__icon" />
                    <span><strong x-text="`DKN kelas ${konteks.kelas?.nama ?? ''} (semua mapel)`"></strong>
                        <small x-text="`${dkn?.siswa.length ?? 0} siswa · ${mapel.length} mapel`"></small></span>
                </button>
                {{-- TODO: data dari backend — belum ada endpoint ekspor kelengkapan per mapel. --}}
                <button type="button" role="menuitem" class="rk-menu__item" disabled title="Ekspor kelengkapan per mapel belum tersedia">
                    <x-ui.icon name="sheet" :size="14" class="rk-menu__icon" />
                    <span><strong>Kelengkapan per mapel</strong><small x-text="`${mapel.length} baris`"></small></span>
                </button>
                <button type="button" role="menuitem" class="rk-menu__item" x-on:click="ekspor('pdf')">
                    <x-ui.icon name="file-text" :size="14" class="rk-menu__icon rk-menu__icon--pdf" />
                    <span><strong class="rk-menu__pdf">DKN kelas (PDF)</strong><small>Untuk dicetak · lanskap</small></span>
                </button>
                <p class="rk-menu__foot">Format .xlsx · PDF untuk cetak</p>
            </div>
        </div>
    </header>

    <nav class="rk-tabs" role="tablist" aria-label="Tampilan rekap">
        <button type="button" role="tab" class="rk-tab" :class="tab === 'siswa' && 'is-active'" :aria-selected="tab === 'siswa'" x-on:click="tab = 'siswa'">Per siswa</button>
        <button type="button" role="tab" class="rk-tab" :class="tab === 'mapel' && 'is-active'" :aria-selected="tab === 'mapel'" x-on:click="tab = 'mapel'">Kelengkapan per mapel</button>
    </nav>

    <p class="rk-error" role="alert" x-show="error" x-text="error" x-cloak></p>

    {{-- ================= Tab Per siswa ================= --}}
    <div x-show="tab === 'siswa'">
        <div class="rk-stats">
            <section class="rk-card rk-stat">
                <p class="rk-stat__label">Jumlah siswa</p>
                <p class="rk-stat__value" x-text="dkn ? dkn.siswa.length : '—'"></p>
                <p class="rk-stat__hint">{{ $halaman['laki'] }} laki-laki · {{ $halaman['perempuan'] }} perempuan</p>
            </section>
            <section class="rk-card rk-stat">
                <p class="rk-stat__label">Rata-rata kelas</p>
                <p class="rk-stat__value" x-text="angka(rataKelas)"></p>
                {{-- TODO: data dari backend — perbandingan dengan semester lalu belum tersedia. --}}
            </section>
            <section class="rk-card rk-stat">
                <p class="rk-stat__label">Kelengkapan nilai</p>
                <p class="rk-stat__value" x-text="`${kelengkapan}%`"></p>
                <div class="rk-bar rk-bar--stat" role="progressbar" aria-label="Kelengkapan nilai" :aria-valuenow="kelengkapan" aria-valuemin="0" aria-valuemax="100">
                    <span class="rk-bar__fill" :style="`width: ${kelengkapan}%`"></span>
                </div>
            </section>
        </div>

        <section class="rk-card rk-filter">
            <span class="rk-chip" title="Wali kelas hanya melihat kelasnya sendiri"><x-ui.icon name="lock" :size="12" />Kelas {{ $halaman['kelas']['nama'] ?? '' }}</span>
            <label class="rk-select">
                <span class="sr-only">Mata pelajaran</span>
                <select x-model="filterMapel">
                    <option value="">Semua mata pelajaran</option>
                    <template x-for="m in mapel" :key="m.id_rombel"><option :value="String(m.id_rombel)" x-text="m.mapel"></option></template>
                </select>
                <x-ui.icon name="chevron-down" :size="12" />
            </label>
            <span class="rk-label">Periode:</span>
            <div class="rk-seg" role="group" aria-label="Periode">
                <button type="button" :class="periode === 'STS' && 'is-active'" :aria-pressed="periode === 'STS'" x-on:click="gantiPeriode('STS')">STS</button>
                <button type="button" :class="periode === 'SAS' && 'is-active'" :aria-pressed="periode === 'SAS'" x-on:click="gantiPeriode('SAS')">Semester</button>
            </div>
            <label class="rk-search">
                <x-ui.icon name="search" :size="13" />
                <input type="search" x-model="cari" placeholder="Cari nama atau NISN…" aria-label="Cari nama atau NISN">
            </label>
        </section>

        <section class="rk-card rk-tablecard">
            <div class="rk-scroll">
                <table class="rk-table">
                    <thead>
                        <tr>
                            <th class="rk-col-nama">Nama siswa</th>
                            <template x-for="m in kolom" :key="m.id_rombel"><th class="rk-col-nilai" :title="m.mapel" x-text="singkat(m)"></th></template>
                            <th x-show="adaSisaKolom" class="rk-col-sisa">
                                <button type="button" x-on:click="semuaKolom = !semuaKolom" :title="semuaKolom ? 'Ringkas kolom mapel' : 'Tampilkan semua mapel'" x-text="semuaKolom ? '‹' : '…'"></button>
                            </th>
                            <th class="rk-col-rata">Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="s in barisHalaman" :key="s.id_riwayat_kelas">
                            <tr>
                                <td class="rk-col-nama"><strong x-text="s.siswa.nama"></strong><small x-text="s.siswa.nisn ?? s.siswa.nis"></small></td>
                                <template x-for="m in kolom" :key="m.id_rombel">
                                    <td class="rk-col-nilai" :class="nilai(s, m) === null && 'is-kosong'" x-text="angka(nilai(s, m))"></td>
                                </template>
                                <td x-show="adaSisaKolom" class="rk-col-sisa is-kosong" x-text="semuaKolom ? '' : '…'"></td>
                                <td class="rk-col-rata" x-text="angka(s.rata_rata)"></td>
                            </tr>
                        </template>
                        <tr x-show="!memuat && !barisHalaman.length" x-cloak>
                            <td class="rk-empty" :colspan="kolom.length + 3">Tidak ada siswa yang cocok.</td>
                        </tr>
                        <tr x-show="memuat">
                            <td class="rk-empty" colspan="14">Memuat rekap…</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <footer class="rk-foot">
                <p x-text="`— = belum diisi / belum dikirim · Rata-rata dihitung dari mapel yang sudah ada nilainya · ${kolom.length} dari ${mapel.length} mapel ditampilkan`"></p>
                <div class="rk-pager">
                    <span x-text="rentang"></span>
                    <button type="button" aria-label="Halaman sebelumnya" :disabled="halaman === 1" x-on:click="halaman--">‹</button>
                    <template x-for="n in jumlahHalaman" :key="n">
                        <button type="button" :class="n === halaman && 'is-active'" :aria-current="n === halaman ? 'page' : null" x-on:click="halaman = n" x-text="n"></button>
                    </template>
                    <button type="button" aria-label="Halaman berikutnya" :disabled="halaman === jumlahHalaman" x-on:click="halaman++">›</button>
                </div>
            </footer>
        </section>
    </div>

    {{-- ================= Tab Kelengkapan per mapel ================= --}}
    <section class="rk-card rk-lengkap" x-show="tab === 'mapel'" x-cloak>
        <header class="rk-lengkap__head">
            <div>
                <h2>Kelengkapan per mata pelajaran</h2>
                <p x-text="`${mapel.length} mapel · Kelas ${konteks.kelas?.nama ?? ''} · ${periode === 'STS' ? 'Rapor STS' : 'Rapor Semester'}`"></p>
            </div>
            <div class="rk-lengkap__aksi">
                <span class="rk-chip"><x-ui.icon name="lock" :size="12" />Kelas {{ $halaman['kelas']['nama'] ?? '' }}</span>
                <div class="rk-seg" role="group" aria-label="Periode">
                    <button type="button" :class="periode === 'STS' && 'is-active'" :aria-pressed="periode === 'STS'" x-on:click="gantiPeriode('STS')">STS</button>
                    <button type="button" :class="periode === 'SAS' && 'is-active'" :aria-pressed="periode === 'SAS'" x-on:click="gantiPeriode('SAS')">Semester</button>
                </div>
            </div>
        </header>
        <table class="rk-table rk-table--lengkap">
            <thead>
                <tr><th>Mata Pelajaran</th><th>Guru</th><th>Nilai terisi</th><th>Status</th><th>Rata-rata</th><th>Diperbarui</th></tr>
            </thead>
            <tbody>
                <template x-for="m in barisKelengkapan" :key="m.id_rombel">
                    <tr>
                        <td><strong x-text="m.mapel"></strong><small x-text="kelompok(m)"></small></td>
                        <td x-text="m.guru.join(', ') || '—'"></td>
                        <td>
                            <span class="rk-terisi">
                                <span class="rk-bar rk-bar--mini"><span class="rk-bar__fill"
                                    :class="terisi(m).persen >= 100 ? 'is-penuh' : (terisi(m).persen > 0 ? 'is-sebagian' : '')"
                                    :style="`width: ${terisi(m).persen}%`"></span></span>
                                <span x-text="`${terisi(m).lengkap}/${terisi(m).total}`"></span>
                            </span>
                        </td>
                        <td><span class="rk-badge" :class="`is-${status(m)[1]}`"><x-ui.icon name="lock" :size="10" x-show="m.status_paket === 'dikunci'" /><span x-text="status(m)[0]"></span></span></td>
                        <td class="rk-rata" x-text="angka(rataMapel(m))"></td>
                        <td class="rk-tgl" x-text="diperbarui(m)"></td>
                    </tr>
                </template>
                <tr x-show="memuat"><td class="rk-empty" colspan="6">Memuat kelengkapan…</td></tr>
            </tbody>
        </table>
    </section>
</div>
@endsection
