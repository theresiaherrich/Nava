@extends('admin.layout')
@section('title', 'Periode & Penguncian')
@section('ad-attr') x-data="adPeriode(@js(['idPeriode' => $utama->id_periode, 'jenis' => $jenis, 'semLabel' => $semLabel, 'paketKunci' => $paketKunci]))" @endsection

{{-- Periode & Penguncian — Figma 3.12 (2222:70215), pop-up Ubah jadwal (2222:70492), Kunci nilai (2222:72257), Buka koreksi (2222:72562).
     Status per kelas dari PeriodeService::ringkasan; aksi lewat /api/kurikulum/periode/* & /paket/{id}/buka-koreksi. --}}
@php
    $C = \App\Http\Controllers\Web\Admin\KurikulumPageController::class;
    $J = $C::jadwal($utama);
    $JL = $C::jadwal($lain);
    $nama = ['STS' => 'Sumatif Tengah Semester (STS)', 'SAS' => 'Sumatif Akhir Semester (SAS)'];
    $badgeEfektif = fn ($p) => match ($p?->status_efektif) {
        'dibuka' => ['Dibuka', 'green'], 'belum_dibuka' => ['Terjadwal', 'gray'], 'ditutup' => ['Ditutup', 'gray'], 'dikunci' => ['Dikunci', 'green'], default => ['Belum diatur', 'orange'],
    };
    $statusLabel = [
        'siap_dikunci' => ['Siap dikunci', 'green', false], 'dikunci' => ['Terkunci', 'green', true], 'dibuka_koreksi' => ['Dibuka untuk koreksi', 'violet', true],
        'menunggu_verifikasi' => ['Menunggu verifikasi', 'blue', false], 'perlu_revisi' => ['Perlu revisi', 'orange', false],
        'nilai_belum_lengkap' => ['Nilai belum lengkap', 'orange', false], 'pengisian' => ['Terbuka', 'gray', false], 'belum_ada_mapel' => ['Belum ada mapel', 'gray', false],
    ];
    $alasanTidakSiap = ['menunggu_verifikasi' => 'Masih ada mapel belum disetujui', 'perlu_revisi' => 'Masih ada mapel perlu revisi',
        'nilai_belum_lengkap' => 'Nilai belum lengkap', 'pengisian' => 'Masih ada mapel belum disetujui', 'belum_ada_mapel' => 'Belum ada mapel di kelas ini'];
    $jadwalJs = fn ($p, $j) => ['id' => $p?->id_periode, 'label' => $p?->jenis.' '.ucfirst(strtolower($sem->nama)),
        'buka' => $j['buka'] ?? null ? $j['buka']->format('Y-m-d') : '', 'tutup' => $j['tutup'] ?? null ? $j['tutup']->format('Y-m-d') : ''];
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Periode & Penguncian" subtitle="Atur jadwal pengisian dan kunci nilai sebelum rapor diterbitkan.">
        <x-slot:actions>
            {{-- TODO: data dari backend — periode STS & SAS dibuat otomatis per semester; belum ada endpoint menambah periode lain. --}}
            <button type="button" class="ad-btn ad-btn--outline" disabled title="Periode STS dan SAS dibuat otomatis untuk setiap semester"><x-ui.icon name="plus" :size="14" />Tambah periode</button>
        </x-slot:actions>
    </x-admin.head>

    <nav class="ad-tabs">
        @foreach ($semesterTa as $s)
            <a @class(['ad-tab', 'is-active' => $s->id_semester === $sem->id_semester]) href="{{ url('/kurikulum/periode-penguncian?semester='.$s->id_semester) }}">Semester {{ ucfirst(strtolower($s->nama)) }} {{ $sem->tahunAjaran->nama }}</a>
        @endforeach
    </nav>

    <div class="ad-cols ad-cols--68" style="align-items:start">
        <section class="ad-card">
            @php([$bLabel, $bTone] = $badgeEfektif($utama))
            <header class="ad-card__head" style="align-items:flex-start">
                <div style="display:flex;gap:12px;align-items:center">
                    <span class="ad-list__icon is-green" style="width:34px;height:34px"><x-ui.icon name="calendar" :size="16" /></span>
                    <div><h2 class="ad-card__title" style="font-size:15px">{{ $nama[$jenis] }}</h2><p class="ad-card__sub">{{ $J['rentang'] }}@if ($J['ket']) · {{ $J['ket'] }}@endif</p></div>
                </div>
                <span class="ad-actions"><x-admin.badge :tone="$bTone">{{ $bLabel }}</x-admin.badge>
                    @if ($utama->status !== 'dikunci')<button type="button" class="ad-link" style="border:0;background:none;cursor:pointer" x-on:click="ubahJadwal(@js($jadwalJs($utama, $J)))">Ubah jadwal</button>@endif</span>
            </header>
            <div style="padding:0 18px"><span class="ad-bar" style="height:6px"><span class="is-green" style="width: {{ $J['persen'] }}%"></span></span></div>

            <nav class="ad-tabs" style="margin:14px 18px 0">
                @foreach (['X', 'XI', 'XII'] as $t)
                    <a @class(['ad-tab', 'is-active' => $tingkat === $t]) href="{{ request()->fullUrlWithQuery(['tingkat' => $t]) }}">Kelas {{ $t }}</a>
                @endforeach
            </nav>
            <div class="ad-card__head" style="padding-bottom:8px"><h3 class="ad-card__title" style="font-size:13px">Status per Kelas</h3><span class="ad-note">Menampilkan {{ $kelas->count() }} dari {{ $kelas->count() }} kelas</span></div>
            <div class="ad-table-wrap" style="overflow:visible"><table class="ad-table">
                <thead><tr><th>Kelas</th><th>Wali Kelas</th><th>Mapel disetujui</th><th>Status</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($kelas as $k)
                        @php([$sLabel, $sTone, $sLock] = $statusLabel[$k['status']] ?? [$k['status'], 'gray', false])
                        @php($persen = $k['mapel_total'] ? $k['mapel_siap'] / $k['mapel_total'] * 100 : 0)
                        <tr>
                            <td><strong>{{ $k['kelas'] }}</strong></td>
                            <td>{{ $k['wali_kelas'] ?? '—' }}</td>
                            <td><span class="ad-progress"><span class="ad-bar is-mini" style="width:60px"><span @class(['is-green' => $persen >= 100, 'is-orange' => $persen < 70]) style="width: {{ $persen }}%"></span></span>{{ $k['mapel_siap'] }}/{{ $k['mapel_total'] }}</span></td>
                            <td><x-admin.badge :tone="$sTone" :lock="$sLock">{{ $sLabel }}</x-admin.badge>
                                @if ($k['status'] === 'dibuka_koreksi' && ($alasan[$k['id_kelas']] ?? null))<small class="ad-note" style="display:block;margin-top:3px">{{ $alasan[$k['id_kelas']] }}</small>@endif</td>
                            <td class="is-right">
                                @switch($k['status'])
                                    @case('siap_dikunci')
                                        <button type="button" class="ad-btn ad-btn--primary ad-btn--sm" x-on:click="kunci(@js([['id' => $k['id_kelas'], 'nama' => $k['kelas']]]))"><x-ui.icon name="lock" :size="12" />Kunci</button>
                                        @break
                                    @case('dikunci')
                                        <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" x-on:click="koreksi(@js(['id' => $k['id_kelas'], 'nama' => $k['kelas'], 'sejak' => isset($sejak[$k['id_kelas']]) ? \App\Http\Controllers\Web\Admin\AdminPageController::waktu($sejak[$k['id_kelas']], false) : null]))"><x-ui.icon name="unlock" :size="12" />Buka Koreksi</button>
                                        @break
                                    @case('dibuka_koreksi')
                                        <span class="ad-note">menunggu guru</span>
                                        @break
                                    @default
                                        <span class="ad-tip" data-tip="{{ $alasanTidakSiap[$k['status']] ?? 'Belum siap dikunci' }}"><button type="button" class="ad-btn ad-btn--sm ad-btn--muted" disabled><x-ui.icon name="lock" :size="12" />Kunci</button></span>
                                @endswitch
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="5">Tingkat ini tidak ikut periode {{ $jenis }}.</td></tr>
                    @endforelse
                </tbody></table></div>
            <footer class="ad-foot">
                <span class="ad-foot__note"><x-ui.icon name="lock" :size="12" />Penguncian tidak otomatis menerbitkan rapor.</span>
                <button type="button" class="ad-btn ad-btn--primary" @disabled($siap->isEmpty())
                    x-on:click="kunci(@js($siap->map(fn ($k) => ['id' => $k['id_kelas'], 'nama' => $k['kelas']])->values()), true)"><x-ui.icon name="lock" :size="13" />Kunci semua yang siap ({{ $siap->count() }} kelas)</button>
            </footer>
        </section>

        @php([$lLabel, $lTone] = $badgeEfektif($lain))
        <section class="ad-card">
            <header class="ad-card__head" style="align-items:flex-start">
                <div style="display:flex;gap:12px;align-items:center">
                    <span class="ad-list__icon" style="width:34px;height:34px"><x-ui.icon name="calendar" :size="16" /></span>
                    <div><h2 class="ad-card__title" style="font-size:15px">{{ $nama[$lain->jenis] }}</h2><p class="ad-card__sub">{{ $JL['rentang'] }}</p></div>
                </div>
                <x-admin.badge :tone="$lTone">{{ $lLabel }}</x-admin.badge>
            </header>
            <div class="ad-card__body" style="display:grid;gap:14px">
                @if (isset($JL['buka']))
                    @php($tgl = $lain->status_efektif === 'belum_dibuka' ? $JL['buka'] : $JL['tutup'])
                    <div class="ad-datebox">
                        <span class="ad-datebox__cal"><small>{{ strtoupper($tgl->translatedFormat('M')) }}</small><strong>{{ $tgl->day }}</strong></span>
                        <span><strong>{{ ucfirst($JL['ket'] ?? '') }}</strong>
                            <small>{{ match ($lain->status_efektif) { 'belum_dibuka' => 'Guru dapat mengisi nilai '.$lain->jenis.' mulai tanggal ini', 'dibuka' => 'Guru sedang mengisi nilai '.$lain->jenis, default => 'Pengisian nilai '.$lain->jenis.' sudah ditutup' } }}</small></span>
                    </div>
                @endif
                <div class="ad-actions">
                    @if ($lain->status !== 'dikunci')<button type="button" class="ad-btn ad-btn--outline" x-on:click="ubahJadwal(@js($jadwalJs($lain, $JL)))"><x-ui.icon name="calendar" :size="13" />Ubah jadwal</button>@endif
                    <a class="ad-btn ad-btn--outline" href="{{ request()->fullUrlWithQuery(['jenis' => $lain->jenis]) }}">Status kelas {{ $lain->jenis }}</a>
                </div>
            </div>
        </section>
    </div>

    {{-- Pop-up Ubah jadwal (2222:70492) --}}
    <x-ui.modal name="jadwal" width="max-w-[460px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Ubah jadwal ${jadwal.label}`"></h2>
        <p class="ad-card__sub" style="font-size:12px">Perubahan jadwal langsung berlaku untuk seluruh guru.</p>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-row-2">
                <div class="ad-field"><label for="pj-buka">Tanggal buka <span class="is-req">*</span></label><input id="pj-buka" type="date" class="ad-input" x-model="jadwal.buka"></div>
                <div class="ad-field"><label for="pj-tutup">Tanggal tutup <span class="is-req">*</span></label><input id="pj-tutup" type="date" class="ad-input" x-model="jadwal.tutup"></div>
            </div>
            {{-- TODO: data dari backend — perpanjangan per guru & alasan perubahan jadwal belum disimpan backend. --}}
            <label class="ad-check is-disabled" title="Belum tersedia di backend"><input type="checkbox" disabled>
                <span><strong>Izinkan pengisian setelah tutup (perpanjangan)</strong><small>Hanya untuk guru yang belum mengirim nilai · belum tersedia</small></span></label>
            <div class="ad-field"><label for="pj-alasan">Alasan perubahan</label><textarea id="pj-alasan" x-model="jadwal.alasan" maxlength="255" placeholder="Contoh: menyesuaikan kalender akademik"></textarea></div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'jadwal')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanJadwal()">Simpan Jadwal</button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Kunci nilai (2222:72257) --}}
    <x-ui.modal name="kunci" width="max-w-[440px]">
        <span class="ad-modal-icon" style="background:#e6f2fc;color:#0b6aa8"><x-ui.icon name="lock" :size="18" /></span>
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Kunci nilai ${daftarKunci.length} kelas?`"></h2>
        <p class="ad-card__sub" style="font-size:12px;margin-top:6px">Pastikan seluruh nilai telah diverifikasi. Setelah dikunci, perubahan hanya dapat dilakukan oleh Admin Kurikulum melalui koreksi beralasan.</p>
        <div class="ad-info is-green" style="margin-top:14px"><x-ui.icon name="check-circle" :size="14" />
            <span><strong x-text="`${daftarKunci.map(k => k.nama).join(', ')} · {{ $jenis }} {{ ucfirst(strtolower($sem->nama)) }}`"></strong><br>Kelengkapan 100% nilai disetujui</span></div>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'kunci')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanKunci()">Ya, kunci nilai</button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Buka koreksi nilai (2222:72562) --}}
    <x-ui.modal name="koreksi" width="max-w-[480px]">
        <span class="ad-modal-icon" style="background:#f1ebfd;color:#6b3fc4"><x-ui.icon name="unlock" :size="18" /></span>
        <h2 class="ad-card__title" style="font-size:16px">Buka koreksi nilai</h2>
        <div class="ad-info" style="margin-top:10px;background:#f4f6f9;color:#4f5b6d"><x-ui.icon name="lock" :size="13" />
            <span><strong x-text="`Kelas ${kelasKoreksi.nama}`"></strong> · {{ $jenis }} {{ $semLabel }}<span x-show="kelasKoreksi.sejak" x-text="` · Terkunci sejak ${kelasKoreksi.sejak}`"></span></span></div>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-field"><label for="kr-mapel">Mata pelajaran yang dikoreksi <span class="is-req">*</span></label>
                <div class="ad-input ad-tags">
                    <template x-for="p in mapelKoreksi" :key="p.id"><span class="ad-chip is-violet"><span x-text="`${p.mapel} — ${p.guru}`"></span><button type="button" class="ad-tags__x" :aria-label="`Hapus ${p.mapel}`" x-on:click="mapelKoreksi = mapelKoreksi.filter(x => x.id !== p.id)">×</button></span></template>
                    <select id="kr-mapel" x-on:change="tambahMapel($event)"><option value="">Tambah mapel…</option>
                        <template x-for="p in (paketKunci[kelasKoreksi.id] ?? []).filter(p => !mapelKoreksi.some(x => x.id === p.id))" :key="p.id"><option :value="p.id" x-text="p.mapel"></option></template></select>
                </div></div>
            <div class="ad-field"><label for="kr-alasan">Alasan koreksi <span class="is-req">*</span></label>
                <textarea id="kr-alasan" x-model="alasanKoreksi" :class="errAlasan && 'is-invalid'" maxlength="1000" placeholder="Jelaskan kesalahan yang dikoreksi…"></textarea>
                <p class="ad-field__error" x-show="errAlasan" role="alert"><x-ui.icon name="alert-circle" :size="12" /> Alasan koreksi wajib diisi.</p></div>
            {{-- TODO: data dari backend — batas waktu koreksi belum disimpan (paket_nilai belum punya kolomnya). --}}
            <div class="ad-field"><label for="kr-batas">Batas waktu koreksi</label><input id="kr-batas" type="date" class="ad-input" x-model="batasKoreksi"><p class="ad-field__hint">Sebagai pengingat; belum dikirim ke sistem.</p></div>
            <div class="ad-info is-warn"><x-ui.icon name="alert" :size="14" />Koreksi akan membuat versi rapor baru. Rapor versi lama tetap tersimpan di arsip.</div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'koreksi')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanKoreksi()"><x-ui.icon name="unlock" :size="13" />Buka Koreksi</button>
        </div>
    </x-ui.modal>
@endsection
