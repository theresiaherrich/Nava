@extends('admin.layout')
@section('title', 'KKTP & Deskripsi Capaian')
@section('ad-attr') x-data="adKktp(@js(['tp' => $tp, 'contoh' => $contoh, 'templat' => $templat, 'kktpDefault' => (float) ($mapel?->kktp_default ?? 75), 'idMapel' => $mapel?->id_mapel, 'mapel' => $mapel?->nama, 'tersimpan' => $tersimpan ? \App\Http\Controllers\Web\Admin\AdminPageController::waktu($tersimpan) : null]))" @endsection

{{-- KKTP & Deskripsi Capaian — Figma 3.16 (2222:70803). KKTP per TP & templat deskripsi dari database;
     interval capaian dari resources/data/a2_dummy.php (belum ada tabelnya). Pratinjau mengikuti aturan RaporService::deskripsi. --}}
@php($warna = ['red' => '#e04848', 'orange' => '#e8890c', 'blue' => '#1f8fd6', 'green' => '#22a35a'])
@section('halaman')
    <x-admin.head peran="Kurikulum" title="KKTP & Deskripsi Capaian" subtitle="Kriteria ketercapaian dapat berubah setiap tahun ajaran.">
        <x-slot:actions>
            <span class="ad-saved" x-show="!berubah() && tersimpan"><x-ui.icon name="check-circle" :size="14" /><span x-text="`Tersimpan · ${tersimpan}`"></span></span>
            <span class="ad-saved is-dirty" x-show="berubah()" x-cloak><span class="ad-dot"></span>Belum disimpan</span>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || !berubah()" x-on:click="simpan()">Simpan</button>
        </x-slot:actions>
    </x-admin.head>

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="ta" label="Tahun ajaran" :value="$sem->id_tahun_ajaran" :options="[$sem->id_tahun_ajaran => $sem->tahunAjaran->nama]" />
        <x-admin.select name="mapel" label="Mapel" :value="$mapel?->id_mapel" :options="$daftarMapel->mapWithKeys(fn ($m) => [$m->id_mapel => \Illuminate\Support\Str::limit(str_replace(' dan Budi Pekerti', '', $m->nama), 26)])->all()" />
        <x-admin.select name="rombel" label="Rombel" :value="$rombel?->id_rombel" :options="$daftarRombel->pluck('nama', 'id_rombel')->all()" />
        <span class="ad-note">Guru: {{ $rombel?->guru->pluck('nama')->implode(', ') ?: '—' }}</span>
    </form>

    <div class="ad-cols ad-cols--68" style="align-items:start">
        <div class="ad-stack">
            <section class="ad-card">
                <header class="ad-card__head"><h2 class="ad-card__title">Interval Capaian</h2><span class="ad-note">Batas predikat rapor</span></header>
                <div class="ad-card__body">
                    @php($batas = collect($interval)->pluck('min')->push(101))
                    <div style="display:flex;gap:2px;height:10px;overflow:hidden;border-radius:4px">
                        @foreach ($interval as $i => $iv)<span style="flex:1;background: {{ $warna[$iv['warna']] }}"></span>@endforeach
                    </div>
                    <div style="display:flex;margin-top:10px">
                        @foreach ($interval as $i => $iv)
                            @php($atas = $batas[$i + 1] - 1)
                            <div style="flex:1;font-size:12px">
                                {{-- TODO: data dari backend — interval capaian belum dapat disimpan. --}}
                                <span class="ad-range is-{{ $iv['warna'] }}" title="Interval capaian belum dapat diubah (belum ada di backend)">{{ $i === 0 ? '< '.$batas[1] : ($atas >= 100 ? '≥ '.$iv['min'] : $iv['min'].'–'.$atas) }}</span>
                                <small style="display:block;margin-top:5px;color:#2b3546">{{ $iv['label'] }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="ad-card">
                <header class="ad-card__head">
                    <div><h2 class="ad-card__title">KKTP per Tujuan Pembelajaran</h2><p class="ad-card__sub" x-text="`${tp.length} TP · KKTP default ${kktpDefault}`"></p></div>
                    <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" x-on:click="terapkanSemua()" :disabled="!tp.length" x-text="`Terapkan ${kktpDefault} ke semua`"></button>
                </header>
                <div class="ad-table-wrap"><table class="ad-table">
                    <thead><tr><th>Kode TP</th><th>Deskripsi</th><th class="is-num">KKTP</th><th class="is-right">Periode</th></tr></thead>
                    <tbody>
                        <template x-for="t in tp" :key="t.id">
                            <tr :class="t.kktpBaru !== t.kktpAwal && 'is-changed'">
                                <td><span class="ad-link" style="font-weight:700" x-text="t.kode"></span></td>
                                <td x-text="t.deskripsi"></td>
                                <td class="is-num"><input type="number" min="0" max="100" class="ad-input ad-num" x-model.number="t.kktpBaru" :aria-label="`KKTP ${t.kode}`"></td>
                                <td class="is-right"><span class="ad-badge" :class="t.sts ? 'is-blue' : 'is-yellow'" x-text="t.sts ? 'Masuk STS' : 'SAS'"></span></td>
                            </tr>
                        </template>
                        <tr class="ad-empty-row" x-show="!tp.length"><td colspan="4">Rombel ini belum memiliki tujuan pembelajaran. TP diisi oleh guru pengampu.</td></tr>
                    </tbody></table></div>
            </section>

            <section class="ad-card">
                <header class="ad-card__head"><div><h2 class="ad-card__title">Templat Kalimat Deskripsi</h2><p class="ad-card__sub">Berlaku untuk seluruh rombel {{ $mapel?->nama }}</p></div></header>
                <div class="ad-card__body ad-form">
                    <div class="ad-field"><label for="tk-kuat">TP terbaik</label><input id="tk-kuat" class="ad-input" x-model="kuat" x-ref="kuat" x-on:focus="fokus = 'kuat'"></div>
                    <div class="ad-field"><label for="tk-lemah">TP perlu penguatan</label><input id="tk-lemah" class="ad-input" x-model="penguatan" x-ref="penguatan" x-on:focus="fokus = 'penguatan'"></div>
                    <div class="ad-badges" style="align-items:center;flex-wrap:wrap">
                        <span class="ad-note">Sisipkan:</span>
                        {{-- TODO: data dari backend — RaporService hanya mengganti satu penanda TP per kalimat; [Nama Siswa] & [Mapel] belum didukung. --}}
                        <button type="button" class="ad-chip is-blue" disabled title="Belum didukung generator rapor">[Nama Siswa]</button>
                        <button type="button" class="ad-chip is-blue" x-on:click="sisip('kuat', '[TP Tertinggi]')">[TP Tertinggi]</button>
                        <button type="button" class="ad-chip is-blue" x-on:click="sisip('penguatan', '[TP di Bawah KKTP]')">[TP di Bawah KKTP]</button>
                        <button type="button" class="ad-chip is-blue" disabled title="Belum didukung generator rapor">[Mapel]</button>
                    </div>
                    <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
                </div>
            </section>
        </div>

        <section class="ad-card ad-sticky-side">
            <header class="ad-card__head"><h2 class="ad-card__title" style="display:flex;align-items:center;gap:6px"><x-ui.icon name="eye" :size="15" />Pratinjau Deskripsi</h2></header>
            <div class="ad-card__body" style="display:grid;gap:12px">
                <template x-if="siswa">
                    <div style="display:grid;gap:12px">
                        <div style="display:flex;gap:10px;align-items:center"><span class="ad-avatar is-sm" style="background:#2563eb" x-text="inisial(siswa.nama)"></span>
                            <span><strong style="display:block;font-size:13px" x-text="siswa.nama"></strong><small class="ad-note" x-text="`${siswa.kelas} · {{ $mapel?->nama }}`"></small></span></div>
                        <div class="ad-tpbox">
                            <template x-for="t in tp" :key="t.id">
                                <span :class="{ 'is-best': hasil().kuat.some(x => x.id === t.id), 'is-low': hasil().lemah.some(x => x.id === t.id) }">
                                    <small x-text="t.kode"></small><strong x-text="siswa.nilai[t.id] ?? '—'"></strong></span>
                            </template>
                        </div>
                        <p style="font-size:11px">
                            <span style="color:#157a46" x-show="hasil().kuat.length">● Tertinggi: <span x-text="hasil().kuat.map(x => x.kode).join(', ')"></span></span>
                            <span style="color:#c0392b;margin-left:8px" x-show="hasil().lemah.length">● Di bawah KKTP: <span x-text="hasil().lemah.map(x => x.kode).join(', ')"></span></span></p>
                        <div class="ad-preview" x-html="deskripsiHtml()"></div>
                    </div>
                </template>
                <p class="ad-note" x-show="!siswa">Belum ada peserta dengan nilai di rombel ini.</p>
                <p class="ad-foot__note" style="align-items:flex-start"><x-ui.icon name="info" :size="12" />TP terendah belum tentu di bawah KKTP. Jika semua TP mencapai KKTP, kalimat penguatan tidak ditampilkan.</p>
                <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" style="justify-self:start" :disabled="contoh.length < 2" x-on:click="ganti()"><x-ui.icon name="user" :size="13" />Ganti siswa contoh</button>
            </div>
        </section>
    </div>
@endsection
