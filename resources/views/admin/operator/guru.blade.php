@extends('admin.layout')
@section('title', 'Data Guru')
@section('ad-attr') x-data="adGuru()" @endsection

{{-- Data Guru — Figma 2.06 (2222:64196). Tambah/ubah lewat /api/master/guru. --}}
@php($A = \App\Http\Controllers\Web\Admin\OperatorPageController::class)
@section('halaman')
    <x-admin.head peran="Operator" title="Data Guru" subtitle="Guru ASN dan GTT memakai akun yang sama untuk seluruh modul.">
        <x-slot:actions>
            {{-- TODO: data dari backend — format & impor Excel guru belum punya endpoint. --}}
            <button type="button" class="ad-btn ad-btn--outline" disabled title="Format impor guru belum tersedia"><x-ui.icon name="download" :size="14" />Unduh Format Excel</button>
            <button type="button" class="ad-btn ad-btn--outline" disabled title="Impor guru belum tersedia"><x-ui.icon name="upload" :size="14" />Impor Excel</button>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Guru</button>
        </x-slot:actions>
    </x-admin.head>

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="status" label="Status" :value="$filter['status']" :options="['' => 'Semua', 'ASN' => 'ASN', 'GTT' => 'GTT']" />
        <x-admin.select name="mapel" label="Mapel" :value="$filter['mapel']" :options="['' => 'Semua'] + $daftarMapel->all()" />
        <a class="ad-chip" href="{{ request()->fullUrlWithQuery(['status' => 'ASN', 'page' => null]) }}">{{ $asn }} ASN</a>
        <a class="ad-chip" href="{{ request()->fullUrlWithQuery(['status' => 'GTT', 'page' => null]) }}">{{ $gtt }} GTT</a>
        @if ($filter['akun'] === 'belum')<input type="hidden" name="akun" value="belum"><a class="ad-chip is-blue" href="{{ request()->fullUrlWithQuery(['akun' => null, 'page' => null]) }}">Belum punya akun ×</a>@endif
        <x-admin.search placeholder="Cari nama atau NIP…" />
    </form>

    <section class="ad-card ad-mt">
        <header class="ad-card__head"><div><h2 class="ad-card__title">Daftar Guru</h2><p class="ad-card__sub">{{ $total }} guru · urut nama A–Z</p></div></header>
        <div class="ad-table-wrap">
            <table class="ad-table">
                <thead><tr><th>No</th><th>Nama</th><th>NIP</th><th>Status</th><th>Peran</th><th>Mapel diampu</th><th>Akun</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($guru as $i => $g)
                        @php($kode = $g->user?->roles->pluck('kode')->all() ?? [])
                        <tr>
                            <td class="is-muted">{{ $guru->firstItem() + $i }}</td>
                            <td><strong>{{ $g->nama }}</strong></td>
                            <td class="is-muted">{{ $g->status_kepegawaian === 'GTT' ? '—' : ($g->nip ?? '—') }}</td>
                            <td><x-admin.badge :tone="$g->status_kepegawaian === 'ASN' ? 'blue' : 'gray'">{{ $g->status_kepegawaian }}</x-admin.badge></td>
                            <td><span class="ad-badges">
                                <x-admin.badge tone="blue">Guru</x-admin.badge>
                                @isset($wali[$g->id_guru])<x-admin.badge tone="violet">Wali {{ $wali[$g->id_guru] }}</x-admin.badge>@endisset
                                @foreach (array_diff($kode, ['GURU', 'WALI_KELAS']) as $k)<x-admin.badge :tone="$A::WARNA_PERAN[$k] ?? 'gray'">{{ $roles[$k] ?? $k }}</x-admin.badge>@endforeach
                            </span></td>
                            <td>{{ implode(', ', $mapelDiampu[$g->id_guru] ?? []) ?: '—' }}</td>
                            <td>
                                @if (! $g->user)<x-admin.badge tone="orange">Belum dibuat</x-admin.badge>
                                @elseif ($g->user->status_akun === 'aktif' && $g->aktif)<x-admin.badge tone="green">Aktif</x-admin.badge>
                                @else<x-admin.badge tone="gray">Nonaktif</x-admin.badge>@endif
                            </td>
                            <td class="is-right" style="white-space:nowrap">
                                @unless ($g->user)<a class="ad-link" href="{{ url('/operator/akun-peran?modal=akun') }}" style="margin-right:8px">Buat akun</a>@endunless
                                <button type="button" class="ad-icon-btn" title="Ubah guru" aria-label="Ubah {{ $g->nama }}"
                                    x-on:click="ubah(@js(['id' => $g->id_guru, 'nama' => $g->nama, 'nip' => $g->nip ?? '', 'status_kepegawaian' => $g->status_kepegawaian, 'jenis_kelamin' => $g->jenis_kelamin ?? '']))"><x-ui.icon name="pencil" :size="13" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="8">Tidak ada guru yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />NIP hanya untuk guru ASN</span>
            <x-admin.pager :paginator="$guru" />
        </footer>
    </section>

    <x-ui.modal name="guru" width="max-w-[480px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="form.id ? 'Ubah Data Guru' : 'Tambah Guru'"></h2>
        <p class="ad-card__sub" style="font-size:12px">Akun login dibuat terpisah di Kelola Akun &amp; Peran.</p>
        <form class="ad-form" style="margin-top:16px" x-on:submit.prevent="simpan()" novalidate>
            <div class="ad-field"><label for="gr-nama">Nama lengkap <span class="is-req">*</span></label><input id="gr-nama" class="ad-input" x-model="form.nama"></div>
            <div class="ad-row-2">
                <div class="ad-field"><span>Status <span class="is-req">*</span></span><div class="ad-seg"><button type="button" :class="form.status_kepegawaian === 'ASN' && 'is-active'" x-on:click="form.status_kepegawaian = 'ASN'">ASN</button><button type="button" :class="form.status_kepegawaian === 'GTT' && 'is-active'" x-on:click="form.status_kepegawaian = 'GTT'">GTT</button></div></div>
                <div class="ad-field"><label for="gr-jk">Jenis kelamin</label><select id="gr-jk" x-model="form.jenis_kelamin"><option value="">—</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
            </div>
            <div class="ad-field" x-show="form.status_kepegawaian === 'ASN'"><label for="gr-nip">NIP <span class="is-req">*</span></label><input id="gr-nip" class="ad-input" x-model="form.nip" inputmode="numeric"><p class="ad-field__hint">NIP hanya untuk guru ASN</p></div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
            <div class="ad-modal-foot">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'guru')">Batal</button>
                <button type="submit" class="ad-btn ad-btn--primary" :disabled="sibuk">Simpan Guru</button>
            </div>
        </form>
    </x-ui.modal>
@endsection
