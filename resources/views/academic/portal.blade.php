@extends('layouts.app')
@push('styles')
    @vite('resources/js/academic.js')
@endpush
@section('content')
<div class="space-y-5 p-6 sm:p-7" x-data="portalAkademik(@js($prefix), @js($mode), @js(request()->route('rombel')))">
    <x-ui.page-header :title="match ($mode) { 'beranda' => 'Beranda Akademik', 'nilai' => 'Nilai per Mata Pelajaran', 'detail' => 'Nilai per Tujuan Pembelajaran', 'riwayat' => 'Riwayat Rapor', 'rapor' => 'Rapor Saya', default => 'Rapor Digital' }" />
    <p x-show="error" x-text="error" role="alert" class="rounded-control bg-danger-soft px-3 py-2 text-danger"></p>
    @if ($prefix === 'orang-tua')
        <label x-show="students.length" class="text-sm font-semibold">Anak
            <select x-model="student" @change="run(() => load())" :disabled="busy" class="ml-2 rounded-control border border-line bg-surface px-3 py-2">
                <template x-for="s in students" :key="s.id_siswa"><option :value="s.id_siswa" x-text="s.nama"></option></template>
            </select>
        </label>
    @endif
    <template x-if="data">
        <div class="space-y-3">
            @if ($mode === 'beranda')
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-link">SMA NEGERI 1 KOTA MALANG · {{ strtoupper($prefix === 'siswa' ? 'SISWA' : 'ORANG TUA') }}</p>
                        <p class="mt-1 text-sm text-muted" x-text="'Halo, ' + data.siswa.nama + '. Lihat rapor dan capaian belajar yang sudah diterbitkan sekolah.'"></p>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-[1fr_1.4fr]">
                        <x-ui.card>
                            <h2 class="text-xl font-bold" x-text="data.siswa.nama"></h2>
                            <p class="mt-1 text-sm text-muted" x-text="'NIS ' + data.siswa.nis + (data.siswa.nisn ? ' · NISN ' + data.siswa.nisn : '')"></p>
                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <span class="rounded-md bg-primary-soft px-2 py-0.5 text-info" x-text="data.kelas?.nama ? 'Kelas ' + data.kelas.nama : 'Belum terdaftar di kelas'"></span>
                                <span class="rounded-md bg-neutral-soft px-2 py-0.5 text-neutral" x-text="'Semester ' + data.semester.nama"></span>
                            </div>
                        </x-ui.card>

                        <x-ui.card class="flex flex-wrap items-center justify-between gap-3">
                            <template x-if="data.rapor_terbit_terbaru">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="rounded-md bg-success-soft px-2 py-0.5 text-xs font-semibold text-success" x-text="'Terbit · ' + data.rapor_terbit_terbaru.tahun_ajaran + ' ' + data.rapor_terbit_terbaru.semester"></span>
                                    <p class="text-sm font-semibold" x-text="(data.rapor_terbit_terbaru.jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester') + ' sudah terbit'"></p>
                                </div>
                            </template>
                            <template x-if="!data.rapor_terbit_terbaru">
                                <p class="text-sm text-muted">Belum ada rapor yang diterbitkan sekolah. Nilai yang masih diproses guru tidak ditampilkan.</p>
                            </template>
                            <a x-show="data.rapor_terbit_terbaru" class="text-sm font-semibold text-link" :href="'/' + prefix + '/rapor' + params">Lihat rapor →</a>
                        </x-ui.card>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <x-ui.card>
                            <p class="text-sm text-muted">Rata-rata nilai mapel</p>
                            <p class="mt-1 text-3xl font-bold" x-text="data.rata_rata ?? '–'"></p>
                        </x-ui.card>
                        <x-ui.card>
                            <p class="text-sm text-muted">Mapel tercapai KKTP</p>
                            <p class="mt-1 text-3xl font-bold"><span class="text-success" x-text="data.mapel.filter(m => m.nilai_akhir !== null && m.perlu_penguatan === 0).length"></span> <span class="text-base font-medium text-muted" x-text="'dari ' + data.mapel.length + ' mapel'"></span></p>
                        </x-ui.card>
                        <x-ui.card>
                            <p class="text-sm text-muted">Perlu penguatan</p>
                            <p class="mt-1 text-3xl font-bold"><span class="text-warning-strong" x-text="data.jumlah_perlu_penguatan ?? 0"></span> <span class="text-base font-medium text-muted">TP</span></p>
                        </x-ui.card>
                    </div>

                    <x-ui.card>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <h2 class="font-bold">Capaian per Mapel</h2>
                            <a class="text-sm font-semibold text-link" :href="'/' + prefix + '/nilai' + params">Lihat semua mapel →</a>
                        </div>
                        <p x-show="!data.mapel.length" class="py-4 text-sm text-muted">Belum ada mata pelajaran pada semester aktif.</p>
                        <ul class="divide-y divide-line-soft">
                            <template x-for="m in data.mapel" :key="m.id_rombel">
                                <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                                    <span class="font-semibold" x-text="m.mapel.nama"></span>
                                    <span class="flex items-center gap-3">
                                        <strong :class="m.perlu_penguatan > 0 ? 'text-warning-strong' : ''" x-text="m.nilai_akhir ?? '–'"></strong>
                                        <span class="rounded-md px-2 py-0.5 text-xs font-semibold"
                                              :class="m.nilai_akhir === null ? 'bg-neutral-soft text-neutral' : (m.perlu_penguatan > 0 ? 'bg-warning-soft text-warning' : 'bg-success-soft text-success')"
                                              x-text="m.nilai_akhir === null ? 'Belum ada nilai' : (m.perlu_penguatan > 0 ? 'Perlu penguatan' : 'Tercapai')"></span>
                                    </span>
                                </li>
                            </template>
                        </ul>
                    </x-ui.card>

                    <p class="rounded-control border border-line bg-surface-2 px-4 py-3 text-sm text-muted">Nilai yang ditampilkan hanya nilai yang sudah diproses dan rapor yang sudah diterbitkan sekolah.</p>
                </div>
            @elseif ($mode === 'nilai')
                <div class="space-y-4" x-data="{ jenis: 'sts', cari: '', nilaiOf(r) { return this.jenis === 'sts' ? r.nilai_sts : r.nilai_akhir }, kurang(r) { const v = this.nilaiOf(r); return v !== null && v < r.kktp } }">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-muted">Ringkasan nilai resmi semester aktif.</p>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex rounded-control border border-line bg-surface p-1 text-sm font-semibold">
                                <button type="button" @click="jenis = 'sts'" class="rounded-md px-3 py-1" :class="jenis === 'sts' ? 'bg-primary-soft text-link' : 'text-muted'">Rapor STS</button>
                                <button type="button" @click="jenis = 'sem'" class="rounded-md px-3 py-1" :class="jenis === 'sem' ? 'bg-primary-soft text-link' : 'text-muted'">Rapor Semester</button>
                            </div>
                            <input type="search" x-model="cari" placeholder="Cari mapel…" class="h-9 w-56 rounded-control border border-line bg-surface px-3 text-sm focus:border-primary focus:outline-none">
                        </div>
                    </div>
                    <p x-show="!data.length" class="text-muted">Belum ada mata pelajaran pada semester aktif.</p>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <template x-for="r in data.filter(r => r.mapel.nama.toLowerCase().includes(cari.toLowerCase()))" :key="r.id_rombel">
                            <a :href="'/' + prefix + '/nilai/' + r.id_rombel + params" class="block rounded-card border border-line bg-surface p-5 shadow-card hover:border-primary">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-10 items-center justify-center rounded-control bg-primary-soft font-bold text-link" x-text="r.mapel.nama.charAt(0)"></span>
                                    <div class="min-w-0">
                                        <p class="truncate font-bold" x-text="r.mapel.nama"></p>
                                        <p class="text-xs text-muted" x-text="r.mapel.kelompok ?? '–'"></p>
                                    </div>
                                </div>
                                <div class="mt-4 flex items-end justify-between gap-3">
                                    <p class="text-4xl font-bold" :class="kurang(r) ? 'text-warning-strong' : ''" x-text="nilaiOf(r) ?? '–'"></p>
                                    <span class="rounded-md px-2 py-0.5 text-xs font-semibold"
                                          :class="nilaiOf(r) === null ? 'bg-neutral-soft text-neutral' : (kurang(r) ? 'bg-warning-soft text-warning' : 'bg-success-soft text-success')"
                                          x-text="nilaiOf(r) === null ? 'Belum ada nilai' : (kurang(r) ? 'Perlu penguatan' : 'Tercapai')"></span>
                                </div>
                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-line">
                                    <div class="h-full rounded-full" :class="kurang(r) ? 'bg-warning-strong' : 'bg-success-strong'" :style="'width:' + Math.min(100, nilaiOf(r) ?? 0) + '%'"></div>
                                </div>
                                <div class="mt-3 flex justify-between text-xs">
                                    <span class="text-muted" x-text="'KKTP ' + r.kktp"></span>
                                    <span class="font-semibold text-link">Lihat detail →</span>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            @elseif ($mode === 'detail')
                <div class="space-y-4">
                    <a :href="'/' + prefix + '/nilai' + params" class="inline-flex items-center gap-1 text-sm font-semibold text-link">← Nilai per Mapel</a>
                    <h2 class="text-2xl font-bold" x-text="data.mapel.nama"></h2>
                    <div class="grid gap-4 md:grid-cols-3">
                        <x-ui.card>
                            <p class="text-sm text-muted">Nilai rata-rata TP</p>
                            <p class="mt-1 text-3xl font-bold" :class="data.ringkasan.nilai_akhir !== null && data.ringkasan.nilai_akhir < data.tp[0]?.kktp ? 'text-warning-strong' : ''" x-text="data.ringkasan.nilai_akhir ?? '–'"></p>
                            <p class="mt-1 text-xs text-muted">nilai akhir mapel</p>
                        </x-ui.card>
                        <x-ui.card>
                            <p class="text-sm text-muted">KKTP</p>
                            <p class="mt-1 text-3xl font-bold" x-text="data.tp[0]?.kktp ?? '–'"></p>
                            <p class="mt-1 text-xs text-muted">kriteria ketercapaian TP</p>
                        </x-ui.card>
                        <x-ui.card>
                            <p class="text-sm text-muted">TP tercapai</p>
                            <p class="mt-1 text-3xl font-bold"><span x-text="data.tp.filter(t => t.nilai !== null && !t.perlu_penguatan).length"></span> <span class="text-base font-medium text-muted" x-text="'dari ' + data.tp.length + ' TP'"></span></p>
                        </x-ui.card>
                    </div>

                    <x-ui.card :padding="false">
                        <div class="border-b border-line-soft px-5 py-4">
                            <h3 class="font-bold">Nilai per Tujuan Pembelajaran</h3>
                            <p class="text-xs text-muted">Nilai resmi per TP yang sudah dikunci sekolah.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-surface-2 text-xs font-semibold text-muted">
                                    <tr>
                                        <th class="px-5 py-3">Kode</th>
                                        <th class="px-5 py-3">Tujuan Pembelajaran</th>
                                        <th class="px-5 py-3 text-right">Nilai</th>
                                        <th class="px-5 py-3 text-right">KKTP</th>
                                        <th class="px-5 py-3 text-right">Capaian</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line-soft">
                                    <template x-for="t in data.tp" :key="t.id_tp">
                                        <tr :class="t.perlu_penguatan ? 'bg-warning-faint' : ''">
                                            <td class="px-5 py-3 font-semibold text-link" x-text="'TP' + t.urutan"></td>
                                            <td class="px-5 py-3" x-text="t.deskripsi"></td>
                                            <td class="px-5 py-3 text-right font-bold" :class="t.perlu_penguatan ? 'text-warning-strong' : ''" x-text="t.nilai ?? '–'"></td>
                                            <td class="px-5 py-3 text-right text-muted" x-text="t.kktp"></td>
                                            <td class="px-5 py-3 text-right">
                                                <span class="rounded-md px-2 py-0.5 text-xs font-semibold"
                                                      :class="t.nilai === null ? 'bg-neutral-soft text-neutral' : (t.perlu_penguatan ? 'bg-warning-soft text-warning' : 'bg-success-soft text-success')"
                                                      x-text="t.nilai === null ? 'Belum ada nilai' : (t.perlu_penguatan ? 'Perlu penguatan' : 'Tercapai')"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <h3 class="font-bold">Deskripsi Capaian</h3>
                        <p x-show="!data.tp.some(t => t.perlu_penguatan)" class="mt-2 text-sm">Seluruh TP sudah mencapai KKTP.</p>
                        <p x-show="data.tp.some(t => t.perlu_penguatan)" class="mt-2 text-sm">
                            Perlu penguatan pada <span class="font-semibold text-warning-strong" x-text="data.tp.filter(t => t.perlu_penguatan).map(t => 'TP' + t.urutan).join(', ')"></span>.
                            Pelajari kembali tujuan pembelajaran tersebut bersama guru mapel.
                        </p>
                    </x-ui.card>
                </div>
            @elseif ($mode === 'riwayat')
                <x-ui.card :padding="false">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-surface-2 text-xs font-semibold text-muted">
                                <tr>
                                    <th class="px-4 py-3">Tahun Ajaran</th>
                                    <th class="px-4 py-3">Semester</th>
                                    <th class="px-4 py-3">Jenis Rapor</th>
                                    <th class="px-4 py-3">Kelas</th>
                                    <th class="px-4 py-3">Tanggal Terbit</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line-soft">
                                <template x-for="r in data" :key="r.id_rapor ?? ('belum-' + r.jenis)">
                                    <tr>
                                        <td class="px-4 py-3" x-text="r.tahun_ajaran"></td>
                                        <td class="px-4 py-3" x-text="r.semester"></td>
                                        <td class="px-4 py-3 font-semibold" x-text="r.jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester'"></td>
                                        <td class="px-4 py-3" x-text="r.kelas ?? '–'"></td>
                                        <td class="px-4 py-3" x-text="r.waktu_terbit ? new Date(r.waktu_terbit).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' }) : '–'"></td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-md px-2 py-0.5 text-xs font-semibold"
                                                  :class="r.status === 'terbit' ? 'bg-success-soft text-success' : 'bg-neutral-soft text-neutral'"
                                                  x-text="r.status === 'terbit' ? 'Terbit' : 'Belum terbit'"></span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex justify-end gap-4 text-sm font-semibold">
                                                <template x-if="r.id_rapor">
                                                    <span class="flex gap-4">
                                                        <a class="text-link" target="_blank" rel="noopener" :href="'/api/portal/rapor/' + r.id_rapor + '/unduh?pratinjau=1'">Lihat</a>
                                                        <a class="text-link" :href="'/api/portal/rapor/' + r.id_rapor + '/unduh'">Unduh</a>
                                                    </span>
                                                </template>
                                                <template x-if="!r.id_rapor">
                                                    <span class="text-subtle">Belum tersedia</span>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="!data.length">
                                    <td colspan="7" class="px-4 py-6 text-center text-muted">Belum ada riwayat rapor pada semester aktif.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="border-t border-line-soft bg-surface-2 px-4 py-3 text-xs text-muted">Rapor yang sudah diterbitkan tersimpan permanen dan dapat diunduh kembali kapan saja.</p>
                </x-ui.card>
            @elseif ($mode === 'rapor')
                <div class="grid gap-4 lg:grid-cols-[300px_1fr]" x-data="{
                    jenis: 'STS',
                    idPilih: null,
                    get daftar() { return (data ?? []).filter(r => r.jenis === this.jenis) },
                    get terpilih() { return this.daftar.find(r => r.id_rapor && r.id_rapor === this.idPilih) ?? this.daftar.find(r => r.id_rapor) ?? null },
                    get urlPratinjau() { return this.terpilih ? '/api/portal/rapor/' + this.terpilih.id_rapor + '/unduh?pratinjau=1' : '' },
                    get urlUnduh() { return this.terpilih ? '/api/portal/rapor/' + this.terpilih.id_rapor + '/unduh' : '' },
                    tanggal(v) { return v ? new Date(v).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' }) : '–' }
                }">
                    <x-ui.card>
                        <div class="inline-flex w-full rounded-control bg-surface-2 p-1 text-sm font-semibold">
                            <button type="button" @click="jenis = 'STS'; idPilih = null" class="flex-1 rounded-md px-3 py-1.5" :class="jenis === 'STS' ? 'bg-surface text-link shadow-card' : 'text-muted'">Rapor STS</button>
                            <button type="button" @click="jenis = 'SAS'; idPilih = null" class="flex-1 rounded-md px-3 py-1.5" :class="jenis === 'SAS' ? 'bg-surface text-link shadow-card' : 'text-muted'">Rapor Semester</button>
                        </div>
                        <h2 class="mt-5 font-bold">Rapor tersedia</h2>
                        <ul class="mt-3 space-y-2">
                            <template x-for="r in daftar" :key="r.id_rapor ?? ('belum-' + r.jenis)">
                                <li>
                                    <button type="button" @click="idPilih = r.id_rapor" :disabled="!r.id_rapor"
                                            class="w-full rounded-control border p-3 text-left disabled:cursor-default"
                                            :class="terpilih && r.id_rapor && terpilih.id_rapor === r.id_rapor ? 'border-primary bg-primary-faint' : 'border-line'">
                                        <p class="font-semibold" x-text="(r.jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester') + ' · ' + r.tahun_ajaran + ' ' + r.semester"></p>
                                        <p class="mt-1 text-xs" :class="r.id_rapor ? 'text-success' : 'text-muted'" x-text="r.id_rapor ? 'Terbit · ' + tanggal(r.waktu_terbit) + (r.versi ? ' · Versi ' + r.versi : '') : 'Belum terbit'"></p>
                                    </button>
                                </li>
                            </template>
                            <li x-show="!daftar.length" class="text-sm text-muted">Belum ada rapor untuk jenis ini.</li>
                        </ul>
                    </x-ui.card>

                    <x-ui.card :padding="false" class="overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line-soft px-5 py-3">
                            <p class="text-sm font-semibold" x-text="terpilih ? (terpilih.jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester') + ' · ' + terpilih.tahun_ajaran + ' ' + terpilih.semester : 'Pilih rapor'"></p>
                            <div class="flex gap-2 text-sm font-semibold">
                                <a :href="urlPratinjau" target="_blank" rel="noopener" class="rounded-control border border-line px-3 py-1.5 text-link" :class="!terpilih && 'pointer-events-none opacity-50'">Pratinjau</a>
                                <a :href="urlUnduh" class="rounded-control bg-primary px-3 py-1.5 text-white hover:bg-primary-strong" :class="!terpilih && 'pointer-events-none opacity-50'">Unduh PDF</a>
                            </div>
                        </div>
                        <iframe x-show="terpilih" :src="urlPratinjau" title="Pratinjau rapor" class="h-[75vh] w-full bg-surface-2"></iframe>
                        <p x-show="!terpilih" class="p-10 text-center text-muted">Rapor belum tersedia untuk ditampilkan.</p>
                    </x-ui.card>
                </div>
            @else
                <p x-show="!data.length" class="text-muted">Belum ada rapor yang diterbitkan.</p>
                <template x-for="r in data" :key="r.id_rapor">
                    <x-ui.card class="flex flex-wrap items-center justify-between gap-3">
                        <div><h2 class="font-bold" x-text="r.jenis === 'STS' ? 'Rapor STS' : 'Rapor Semester'"></h2>
                            <p class="text-sm text-muted" x-text="r.tahun_ajaran + ' · ' + r.semester + ' · Versi ' + r.versi"></p>
                        </div>
                        <div class="flex gap-4 text-sm font-semibold text-link">
                            <a target="_blank" rel="noopener" :href="'/api/portal/rapor/' + r.id_rapor + '/unduh?pratinjau=1'">Pratinjau</a>
                            <a :href="'/api/portal/rapor/' + r.id_rapor + '/unduh'">Unduh PDF</a>
                        </div>
                    </x-ui.card>
                </template>
            @endif
        </div>
    </template>
</div>
@endsection
