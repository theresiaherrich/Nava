@extends('admin.layout')
@section('title', 'Terbitkan Rapor')
@section('ad-attr') x-data="adTerbitkan(@js([
    'idPeriode' => $p->id_periode, 'jenis' => $jenis, 'semLabel' => $semLabel,
    'kelas' => $baris->map(fn ($k) => ['id' => $k['id_kelas'], 'nama' => $k['kelas'], 'siswa' => $k['siswa'], 'pdf' => $k['pdf'], 'akunOrtu' => $k['akunOrtu'],
        'tanpaOrtu' => $k['tanpaOrtu'], 'idTerbit' => $k['idTerbit'], 'bisa' => $k['bisa']])->values(),
]))" @endsection

{{-- Terbitkan Rapor — Figma 7.03 (2222:73705), pop-up konfirmasi (2222:74082). --}}
@php($A = \App\Http\Controllers\Web\Admin\AdminPageController::class)
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Terbitkan Rapor" subtitle="Rapor yang diterbitkan dapat dilihat siswa dan orang tua di portal." />

    <div class="ad-banner">
        <span class="ad-banner__icon"><x-ui.icon name="megaphone" :size="14" /></span>
        <p class="ad-banner__text"><strong>Kunci nilai tidak otomatis menerbitkan rapor.</strong>Terbitkan setelah PDF diperiksa. Rapor yang terbit langsung muncul di Portal Orang Tua (A4).</p>
    </div>

    <form class="ad-card ad-filter" method="GET">
        <span class="ad-seg">
            <a @class(['is-active' => $jenis === 'STS']) href="{{ request()->fullUrlWithQuery(['jenis' => 'STS']) }}">Rapor STS</a>
            <a @class(['is-active' => $jenis === 'SAS']) href="{{ request()->fullUrlWithQuery(['jenis' => 'SAS']) }}">Rapor Semester</a></span>
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        <x-admin.select name="tingkat" label="Tingkat" :value="$tingkat" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <x-admin.search placeholder="Cari kelas…" />
        <span class="ad-badges" style="margin-left:auto;align-items:center"><x-admin.badge tone="green" lock>Terkunci</x-admin.badge>→<x-admin.badge tone="blue">PDF dibuat</x-admin.badge>→<x-admin.badge tone="green"><x-ui.icon name="check" :size="10" />Terbit</x-admin.badge></span>
    </form>

    <section class="ad-card ad-mt">
        <div class="ad-table-wrap" style="overflow:visible"><table class="ad-table">
            <thead><tr><th style="width:36px"><input type="checkbox" aria-label="Pilih semua kelas yang siap" :checked="pilih.length && pilih.length === siap().length" x-on:change="pilihSemua($event.target.checked)"></th>
                <th>Kelas</th><th>Wali Kelas</th><th>Kunci</th><th>PDF</th><th>Status Terbit</th><th class="is-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($baris as $k)
                    <tr :class="pilih.includes({{ $k['id_kelas'] }}) && 'is-selected'">
                        <td><input type="checkbox" value="{{ $k['id_kelas'] }}" x-model.number="pilih" @disabled(! $k['bisa']) aria-label="Pilih {{ $k['kelas'] }}"></td>
                        <td><strong>{{ $k['kelas'] }}</strong></td>
                        <td>{{ $k['wali_kelas'] ?? '—' }}</td>
                        <td>@if ($k['status'] === 'dikunci')<x-admin.badge tone="green" lock>Terkunci</x-admin.badge>@elseif ($k['status'] === 'dibuka_koreksi')<x-admin.badge tone="violet" lock>Koreksi</x-admin.badge>@else<x-admin.badge tone="gray">Terbuka</x-admin.badge>@endif</td>
                        <td>@if ($k['pdf'])<x-admin.badge :tone="$k['pdf'] >= $k['siswa'] ? 'green' : 'blue'">{{ $k['pdf'] }}/{{ $k['siswa'] }} dibuat</x-admin.badge>@else<x-admin.badge tone="orange">Belum dibuat</x-admin.badge>@endif</td>
                        <td>@if ($k['terbit'])<x-admin.badge tone="green"><x-ui.icon name="check" :size="10" />Terbit · {{ $A::waktu($k['waktu_terbit']) }}</x-admin.badge>@else<x-admin.badge tone="gray">Belum terbit</x-admin.badge>@endif</td>
                        <td class="is-right">
                            @if ($k['terbit'] && ! $k['bisa'])
                                <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" x-on:click="tarik({{ $k['id_kelas'] }})"><x-ui.icon name="undo" :size="12" />Tarik terbitan</button>
                            @elseif ($k['bisa'])
                                <button type="button" class="ad-btn ad-btn--primary ad-btn--sm" x-on:click="konfirmasi([{{ $k['id_kelas'] }}])"><x-ui.icon name="megaphone" :size="12" />Terbitkan</button>
                            @else
                                <span class="ad-tip" data-tip="{{ $k['status'] === 'dikunci' ? 'Buat PDF rapor terlebih dahulu' : 'Kunci nilai dan buat PDF terlebih dahulu' }}"><button type="button" class="ad-btn ad-btn--sm" disabled><x-ui.icon name="megaphone" :size="12" />Terbitkan</button></span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="ad-empty-row"><td colspan="7">Tidak ada kelas yang cocok.</td></tr>
                @endforelse
            </tbody></table></div>
        <footer class="ad-foot"><span class="ad-foot__note">{{ $baris->count() ? '1–'.$baris->count() : 0 }} dari {{ $baris->count() }} kelas Kelas {{ $tingkat }}</span></footer>
    </section>

    <div class="ad-floating" x-show="pilih.length" x-cloak>
        <span><strong x-text="`${pilih.length} kelas dipilih`"></strong> · <span x-text="`${dipilih().map(k => k.nama).join(', ')} · ${dipilih().reduce((n, k) => n + k.pdf, 0)} rapor`"></span></span>
        <button type="button" class="ad-link" style="border:0;background:none;cursor:pointer" x-on:click="pilih = []">Batal pilih</button>
        <button type="button" class="ad-btn ad-btn--primary ad-btn--sm" x-on:click="konfirmasi(pilih)"><x-ui.icon name="megaphone" :size="12" />Terbitkan yang dipilih</button>
    </div>

    {{-- Pop-up Terbitkan (2222:74082) --}}
    <x-ui.modal name="terbitkan" width="max-w-[460px]">
        <span class="ad-modal-icon" style="background:#e6f2fc;color:#0b6aa8"><x-ui.icon name="megaphone" :size="18" /></span>
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Terbitkan Rapor ${jenisLabel} kelas ${target().map(k => k.nama).join(', ')}?`"></h2>
        <p class="ad-card__sub" style="font-size:12px;margin-top:6px">Rapor akan langsung dapat dilihat di portal siswa dan orang tua.</p>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-info is-green" style="flex-direction:column;gap:4px">
                <span style="display:flex;gap:6px;align-items:center"><x-ui.icon name="check-circle" :size="13" /><strong x-text="`${jumlah('siswa')} siswa · ${jumlah('pdf')} PDF siap`"></strong></span>
                <span style="display:flex;gap:6px;align-items:center"><x-ui.icon name="user" :size="13" /><span x-text="`Akan terlihat oleh ${jumlah('siswa')} siswa dan ${jumlah('akunOrtu')} akun orang tua terhubung`"></span></span>
            </div>
            <div class="ad-info is-warn" x-show="tanpaOrtu().length"><x-ui.icon name="alert" :size="14" />
                <span x-text="`${tanpaOrtu().length} siswa belum memiliki akun orang tua (${tanpaOrtu().slice(0, 3).join(', ')}${tanpaOrtu().length > 3 ? ', …' : ''}).`"></span></div>
            <label class="ad-check is-selected" title="Backend selalu mengirim notifikasi saat rapor terbit"><input type="checkbox" checked disabled>
                <span><strong>Kirim notifikasi ke portal siswa dan orang tua (A4)</strong><small>Notifikasi selalu dikirim saat rapor terbit</small></span></label>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'terbitkan')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="terbitkan()"><x-ui.icon name="megaphone" :size="13" />Terbitkan</button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Tarik terbitan --}}
    <x-ui.modal name="tarik" width="max-w-[440px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Tarik terbitan rapor ${tarikKelas?.nama ?? ''}?`"></h2>
        <p class="ad-card__sub" style="font-size:12px;margin-top:6px">Rapor tidak lagi terlihat di portal. Berkas tetap tersimpan di Arsip Rapor.</p>
        <div class="ad-field" style="margin-top:14px"><label for="tr-alasan">Alasan <span class="is-req">*</span></label>
            <textarea id="tr-alasan" x-model="alasan" maxlength="500" placeholder="Contoh: ada koreksi nilai yang perlu diterbitkan ulang"></textarea></div>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'tarik')">Batal</button>
            <button type="button" class="ad-btn ad-btn--danger" :disabled="sibuk" x-on:click="simpanTarik()"><x-ui.icon name="undo" :size="13" />Tarik terbitan</button>
        </div>
    </x-ui.modal>
@endsection
