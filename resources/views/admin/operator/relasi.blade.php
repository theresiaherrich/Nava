@extends('admin.layout')
@section('title', 'Relasi Orang Tua – Anak')
@section('ad-attr') x-data="adRelasi()" @endsection

{{-- Relasi Orang Tua – Anak — Figma 2.09 (2222:65184), pop-up Hubungkan 2.10 (2222:65468). Aksi lewat /api/master/orang-tua & /siswa/{id}/orang-tua. --}}
@php($A = \App\Http\Controllers\Web\Admin\AdminPageController::class)
@section('halaman')
    <x-admin.head peran="Operator" title="Relasi Orang Tua – Anak" subtitle="Hubungkan akun orang tua dengan anaknya agar dapat melihat rapor yang sudah terbit.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="$dispatch('open-modal', 'hubungkan')"><x-ui.icon name="plus" :size="14" />Hubungkan</button>
        </x-slot:actions>
    </x-admin.head>

    @if ($belum)
        <div class="ad-banner is-warn">
            <span class="ad-banner__icon"><x-ui.icon name="alert" :size="14" /></span>
            <p class="ad-banner__text"><strong>{{ $belum }} siswa belum memiliki akun orang tua terhubung.</strong>Orang tua siswa tersebut belum dapat melihat rapor di portal (A4).</p>
            <a class="ad-link" href="{{ url('/operator/relasi-orang-tua?status=belum') }}">Lihat daftar →</a>
        </div>
    @endif

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="status" label="Status" :value="$filter['status']" :options="['' => 'Semua', 'verified' => 'Terverifikasi', 'pending' => 'Menunggu', 'belum' => 'Belum terhubung']" />
        @if ($filter['status'] !== 'belum')
            <x-admin.select name="hubungan" label="Hubungan" :value="$filter['hubungan']" :options="['' => 'Semua', 'Ayah' => 'Ayah', 'Ibu' => 'Ibu', 'Wali' => 'Wali']" />
        @endif
        <x-admin.search placeholder="Cari orang tua atau siswa…" />
    </form>

    <section class="ad-card ad-mt">
        @if ($filter['status'] === 'belum')
            <header class="ad-card__head"><div><h2 class="ad-card__title">Siswa Belum Terhubung</h2><p class="ad-card__sub">{{ $belum }} siswa tanpa akun orang tua</p></div></header>
            <div class="ad-table-wrap"><table class="ad-table">
                <thead><tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($data as $i => $s)
                        <tr><td class="is-muted">{{ $data->firstItem() + $i }}</td><td class="is-muted">{{ $s->nis }}</td><td><strong>{{ $s->nama }}</strong></td><td><span class="ad-chip is-kelas">{{ $s->kelas }}</span></td>
                            <td class="is-right"><button type="button" class="ad-btn ad-btn--outline ad-btn--sm" x-on:click="hubungkanSiswa(@js(['id' => $s->id_siswa, 'nama' => $s->nama, 'nis' => $s->nis, 'kelas' => $s->kelas]))">Hubungkan</button></td></tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="5">Semua siswa sudah terhubung.</td></tr>
                    @endforelse
                </tbody></table></div>
        @else
            <header class="ad-card__head"><div><h2 class="ad-card__title">Daftar Relasi</h2><p class="ad-card__sub">{{ $A::angka($terhubung) }} orang tua terhubung</p></div></header>
            <div class="ad-table-wrap"><table class="ad-table">
                <thead><tr><th>Nama Orang Tua/Wali</th><th>Username</th><th>Hubungan</th><th>Anak Terhubung</th><th>Status</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($data as $o)
                        @php($daftarAnak = $anak[$o->id_orang_tua] ?? collect())
                        <tr>
                            <td><strong>{{ $o->nama }}</strong></td>
                            <td class="is-muted">{{ $o->user?->username ?? '—' }}</td>
                            <td>{{ $daftarAnak->pluck('hubungan')->unique()->implode(', ') }}</td>
                            <td><span class="ad-badges" style="flex-wrap:wrap">@foreach ($daftarAnak as $a)<span class="ad-chip">{{ $a->nama }} · {{ $a->kelas ?? '—' }}</span>@endforeach</span></td>
                            <td>@if ($o->status_verifikasi === 'pending')<x-admin.badge tone="orange">Menunggu</x-admin.badge>@else<x-admin.badge tone="green">Terverifikasi</x-admin.badge>@endif</td>
                            <td class="is-right" style="white-space:nowrap">
                                <button type="button" class="ad-icon-btn" title="Ubah orang tua" aria-label="Ubah {{ $o->nama }}" x-on:click="ubah(@js(['id' => $o->id_orang_tua, 'nama' => $o->nama]))"><x-ui.icon name="pencil" :size="13" /></button>
                                <button type="button" class="ad-icon-btn is-danger" title="Putuskan relasi" aria-label="Putuskan relasi {{ $o->nama }}"
                                    x-on:click="putuskan(@js($o->id_orang_tua), @js($o->nama), @js($daftarAnak->map(fn ($a) => ['id' => $a->id_siswa, 'nama' => $a->nama])->values()))"><x-ui.icon name="trash" :size="13" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="6">Tidak ada relasi yang cocok.</td></tr>
                    @endforelse
                </tbody></table></div>
        @endif
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Satu akun orang tua dapat terhubung ke lebih dari satu anak.</span>
            <x-admin.pager :paginator="$data" />
        </footer>
    </section>

    {{-- Pop-up Hubungkan Orang Tua ke Siswa (2.10) --}}
    <x-ui.modal name="hubungkan" width="max-w-[520px]">
        <h2 class="ad-card__title" style="font-size:16px">Hubungkan Orang Tua ke Siswa</h2>
        <p class="ad-card__sub" style="font-size:12px">Pilih akun orang tua lalu centang anak yang dihubungkan.</p>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-field"><label for="rl-ortu">Akun orang tua <span class="is-req">*</span></label>
                <input id="rl-ortu" class="ad-input" placeholder="Cari nama orang tua…" x-model="cariOrtu" x-on:input.debounce.300ms="muatOrtu()">
                <div class="ad-scroll-list" style="margin-top:6px;max-height:140px" x-show="ortu.length && !pilihOrtu">
                    <template x-for="o in ortu" :key="o.id_orang_tua"><button type="button" class="ad-check" x-on:click="pilihOrtu = o; cariOrtu = o.nama"><span><strong x-text="o.nama"></strong></span></button></template>
                </div>
                <p class="ad-field__hint" x-show="pilihOrtu" x-text="pilihOrtu ? `Terpilih: ${pilihOrtu.nama}` : ''"></p></div>
            <div class="ad-field"><label for="rl-hub">Hubungan <span class="is-req">*</span></label><select id="rl-hub" x-model="hubungan"><option>Ayah</option><option>Ibu</option><option>Wali</option></select></div>
            <div class="ad-field"><span>Pilih anak</span>
                <input class="ad-input" placeholder="Cari nama siswa atau NIS…" x-model="cariSiswa" x-on:input.debounce.300ms="muatSiswa()" aria-label="Cari nama siswa atau NIS">
                <div class="ad-scroll-list" style="margin-top:6px">
                    <template x-for="s in siswa" :key="s.id_siswa"><label class="ad-check"><input type="checkbox" :value="s.id_siswa" x-model.number="anak"><span><strong x-text="s.nama"></strong><small x-text="`NIS ${s.nis} · ${s.kelas?.nama ?? '—'}`"></small></span></label></template>
                </div></div>
            <div class="ad-info"><x-ui.icon name="info" :size="14" />Orang tua hanya dapat melihat rapor yang sudah diterbitkan.</div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'hubungkan')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpan()">Hubungkan</button>
        </div>
    </x-ui.modal>

    <x-ui.modal name="ortu-ubah" width="max-w-[420px]">
        <h2 class="ad-card__title" style="font-size:16px">Ubah Data Orang Tua</h2>
        <div class="ad-field" style="margin-top:14px"><label for="rl-nama">Nama <span class="is-req">*</span></label><input id="rl-nama" class="ad-input" x-model="ubahNama"></div>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'ortu-ubah')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanUbah()">Simpan</button>
        </div>
    </x-ui.modal>
@endsection
