@extends('admin.layout')
@section('title', 'Penetapan Wali Kelas')
@section('ad-attr') x-data="adWaliKelas(@js(['baris' => $baris, 'guru' => $guru, 'waliDi' => $waliDi, 'idSemester' => $sem->id_semester]))" @endsection

{{-- Penetapan Wali Kelas — Figma 3.11 (2222:69572). Simpan per kelas lewat PUT /api/kurikulum/kelas/{kelas}/wali. --}}
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Penetapan Wali Kelas" subtitle="Satu kelas memiliki satu wali kelas pada setiap semester." />

    @if ($tanpa->isNotEmpty())
        <div class="ad-banner is-warn">
            <span class="ad-banner__icon"><x-ui.icon name="alert" :size="14" /></span>
            <p class="ad-banner__text"><strong>{{ $tanpa->count() }} kelas belum memiliki wali kelas.</strong>Kelas {{ $tanpa->implode(', ') }} belum dapat memverifikasi nilai dan mencetak rapor sampai wali kelas ditetapkan.</p>
        </div>
    @else
        <div class="ad-banner is-green">
            <span class="ad-banner__icon"><x-ui.icon name="check-circle" :size="14" /></span>
            <p class="ad-banner__text"><strong>Semua kelas sudah memiliki wali kelas.</strong>Perubahan wali kelas berlaku untuk semester {{ $daftarSemester[$sem->id_semester] }}.</p>
        </div>
    @endif

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="semester" label="Semester" :value="$sem->id_semester" :options="$daftarSemester->all()" />
        <x-admin.select name="tingkat" label="Tingkat" :value="$tingkat" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <x-admin.search placeholder="Cari kelas atau guru…" />
    </form>

    <section class="ad-card ad-mt">
        <div class="ad-table-wrap"><table class="ad-table">
            <thead><tr><th>Kelas</th><th>Tingkat</th><th>Jumlah Siswa</th><th style="width:34%">Wali Kelas</th><th>Status</th><th class="is-right" style="width:90px"></th></tr></thead>
            <tbody>
                <template x-for="b in baris" :key="b.id">
                    <tr :class="{ 'is-warn': !b.guru, 'is-changed': diubah(b) }">
                        <td><strong x-text="b.nama"></strong></td>
                        <td x-text="b.tingkat"></td>
                        <td x-text="b.jumlah"></td>
                        <td><select class="ad-input" :class="!b.guru && 'is-empty'" x-model.number="b.guru" :aria-label="`Wali kelas ${b.nama}`">
                            <option value="" :disabled="!!b.awal">Pilih wali kelas</option>
                            <template x-for="g in guru" :key="g.id"><option :value="g.id" :selected="g.id === b.guru" :disabled="dipakai(g.id, b)" x-text="label(g, b)"></option></template>
                        </select></td>
                        <td><span class="ad-badge" :class="b.guru ? 'is-green' : 'is-orange'" x-text="b.guru ? 'Ditetapkan' : 'Belum'"></span></td>
                        <td class="is-right"><span class="ad-dot" x-show="diubah(b)">Diubah</span></td>
                    </tr>
                </template>
                <tr class="ad-empty-row" x-show="!baris.length"><td colspan="6">Tidak ada kelas yang cocok.</td></tr>
            </tbody></table></div>
        <footer class="ad-foot"><span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Satu guru hanya dapat menjadi wali untuk satu kelas. Hanya guru yang sudah memiliki akun yang dapat dipilih.</span></footer>
    </section>

    <div class="ad-sticky" x-show="perubahan().length" x-cloak>
        <span><span class="ad-dot"></span><strong x-text="`${perubahan().length} perubahan belum disimpan`"></strong> · <span x-text="perubahan().map(b => b.nama).join(', ')"></span></span>
        <span class="ad-actions">
            <button type="button" class="ad-btn ad-btn--outline" :disabled="sibuk" x-on:click="batal()">Batalkan</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpan()">Simpan Perubahan</button>
        </span>
    </div>
@endsection
