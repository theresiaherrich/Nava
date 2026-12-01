{{-- Kertas A4 pratinjau rapor (Alpine). Komponen induk menyediakan getter `kertas`:
     { kop1, kop2, sekolah, alamat, kontak, judul, d (snapshot RaporService::bangun), jenis, tempat, tanggal, komp, halaman } --}}
<div class="ad-paper-wrap">
    <template x-if="kertas.d">
        <div class="ad-paper">
            <div class="ad-paper__kop">
                <span class="ad-paper__logo">S</span>
                <div><p x-text="[kertas.kop1, kertas.kop2].filter(Boolean).join(' · ')"></p><strong x-text="kertas.sekolah"></strong><small x-text="kertas.alamat"></small>
                    <small style="display:block" x-show="kertas.kontak" x-text="kertas.kontak"></small></div>
            </div>
            <h4 x-text="kertas.judul"></h4>
            <p style="text-align:center;font-size:8px" x-text="`Tahun Ajaran ${kertas.d.semester.tahun_ajaran}`"></p>
            <div class="ad-paper__id">
                <span>Nama Peserta Didik : <strong x-text="kertas.d.siswa.nama"></strong></span><span x-text="`Kelas : ${kertas.d.kelas.nama}`"></span>
                <span x-text="`NIS / NISN : ${kertas.d.siswa.nis} / ${kertas.d.siswa.nisn ?? '—'}`"></span><span x-text="`Fase : ${kertas.d.kelas.fase ?? (kertas.d.kelas.tingkat === 'X' ? 'E' : 'F')}`"></span>
                <span x-text="`Sekolah : ${kertas.sekolah}`"></span><span x-text="`Semester : ${kertas.d.semester.nama.charAt(0) + kertas.d.semester.nama.slice(1).toLowerCase()}`"></span>
            </div>
            <table>
                <thead><tr><th style="width:22px">No</th><th>Mata Pelajaran</th>
                    <template x-for="u in kertas.kolomTp" :key="u"><th style="width:28px" x-text="`TP${u}`"></th></template>
                    <th style="width:42px">Nilai Akhir</th><th x-show="kertas.jenis !== 'STS' && kertas.komp.capaian">Capaian Kompetensi</th></tr></thead>
                <tbody>
                    <template x-for="(m, i) in kertas.d.mapel" :key="m.kode + i">
                        <tr>
                            <td style="text-align:center" x-text="i + 1"></td><td x-text="m.mapel"></td>
                            <template x-for="u in kertas.kolomTp" :key="u"><td style="text-align:center" x-text="m.tp?.[u] != null ? Math.round(m.tp[u]) : '–'"></td></template>
                            <td style="text-align:center;font-weight:700" x-text="m.nilai != null ? Math.round(m.nilai) : '–'"></td>
                            <td x-show="kertas.jenis !== 'STS' && kertas.komp.capaian" x-text="m.deskripsi ?? '–'"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <template x-if="kertas.jenis !== 'STS'">
                <div>
                    <template x-if="kertas.komp.kokurikuler"><div><h4 style="text-align:left">Kokurikuler</h4><p x-text="kertas.d.kokurikuler || '–'"></p></div></template>
                    <template x-if="kertas.komp.ekstrakurikuler"><div><h4 style="text-align:left">Ekstrakurikuler</h4>
                        <table><thead><tr><th>Kegiatan</th><th style="width:60px">Predikat</th><th>Keterangan</th></tr></thead>
                            <tbody><template x-for="e in kertas.d.ekskul" :key="e.nama"><tr><td x-text="e.nama"></td><td x-text="e.predikat"></td><td x-text="e.catatan ?? ''"></td></tr></template>
                                <tr x-show="!kertas.d.ekskul.length"><td colspan="3">–</td></tr></tbody></table></div></template>
                    <template x-if="kertas.komp.ketidakhadiran"><div><h4 style="text-align:left">Ketidakhadiran</h4>
                        <p x-text="`Sakit ${kertas.d.kehadiran.sakit ?? 0} hari · Izin ${kertas.d.kehadiran.izin ?? 0} hari · Tanpa keterangan ${kertas.d.kehadiran.alpha ?? 0} hari`"></p></div></template>
                    <template x-if="kertas.komp.catatan_wali"><div><h4 style="text-align:left">Catatan Wali Kelas</h4><p x-text="kertas.d.catatan_wali || '–'"></p></div></template>
                </div>
            </template>
            <div class="ad-paper__ttd">
                <div>Orang Tua/Wali<span>_________________</span></div>
                <div><span style="margin:0;font-weight:400" x-text="`${kertas.tempat}, ${kertas.tanggal}`"></span>Wali Kelas <span style="display:inline;margin:0;font-weight:400" x-text="kertas.d.kelas.nama"></span><span x-text="kertas.d.wali_kelas?.nama ?? '_________________'"></span></div>
            </div>
            <p x-show="kertas.komp.qr" style="margin-top:10px;font-size:7px;color:#6b7789">▦ QR verifikasi keaslian rapor</p>
            <p class="ad-paper__foot" x-text="`Halaman 1 dari ${kertas.halaman}`"></p>
        </div>
    </template>
    <p class="ad-note" x-show="!kertas.d" style="padding:40px;text-align:center">Belum ada data contoh siswa.</p>
</div>
