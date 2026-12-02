@extends('admin.layout')
@section('title', 'Rombel & Pembagian Mengajar')
@section('ad-attr') x-data="adRombel(@js(['guru' => $guru, 'idSemester' => $idSemester, 'kelas' => $kelas, 'beban' => $bebanPenuh]))" @endsection

{{-- Rombel & Pembagian Mengajar — Figma 3.06 (2222:68188), dropdown Pilih Guru (2222:68523), pop-up Buat Rombel (2222:69184).
     Data dari database; aksi lewat /api/kurikulum/rombel (+ /guru, /peserta). --}}
@php($A = \App\Http\Controllers\Web\Admin\AdminPageController::class)
@php($warna = ['#2563eb', '#7c3aed', '#0e9f6e', '#d97706', '#db2777', '#0891b2'])
@section('halaman')
    <x-admin.head peran="Kurikulum" title="Rombel & Pembagian Mengajar" subtitle="Atur kelompok belajar setiap mapel dan guru pengampunya.">
        <x-slot:actions>
            {{-- TODO: data dari backend — belum ada endpoint salin rombel antarsemester. --}}
            <button type="button" class="ad-btn ad-btn--outline" disabled title="Penyalinan rombel antarsemester belum tersedia"><x-ui.icon name="copy" :size="14" />Salin dari semester lalu</button>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="buat()"><x-ui.icon name="plus" :size="14" />Buat Rombel</button>
        </x-slot:actions>
    </x-admin.head>

    <div class="ad-banner">
        <span class="ad-banner__icon"><x-ui.icon name="info" :size="14" /></span>
        <p class="ad-banner__text"><strong>Rombel campuran</strong>Rombel campuran berisi siswa dari beberapa kelas asal. Nilai tetap masuk ke rapor kelas asal masing-masing.</p>
    </div>

    <div class="ad-badges" style="margin-top:14px">
        <a class="ad-chip is-kelas" href="{{ request()->fullUrlWithQuery(['pengampu' => null, 'jenis' => null, 'page' => null]) }}">{{ $ringkas['total'] }} rombel</a>
        <x-admin.badge tone="green"><x-ui.icon name="check" :size="11" />{{ $ringkas['ada'] }} ada pengampu</x-admin.badge>
        <a href="{{ request()->fullUrlWithQuery(['pengampu' => 'kosong', 'page' => null]) }}"><x-admin.badge tone="orange"><x-ui.icon name="alert" :size="11" />{{ $ringkas['kosong'] }} tanpa pengampu</x-admin.badge></a>
        <a href="{{ request()->fullUrlWithQuery(['jenis' => 'campuran', 'page' => null]) }}"><x-admin.badge tone="violet">{{ $ringkas['campuran'] }} rombel campuran</x-admin.badge></a>
    </div>

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="semester" label="Semester" :value="$idSemester" :options="$daftarSemester->all()" />
        <x-admin.select name="tingkat" label="Tingkat" :value="$filter['tingkat']" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <x-admin.select name="mapel" label="Mapel" :value="$filter['mapel']" :options="['' => 'Semua'] + $opsiMapel->all()" />
        <span class="ad-note">Jenis</span>
        <div class="ad-seg">
            @foreach (['' => 'Semua', 'reguler' => 'Reguler', 'campuran' => 'Campuran'] as $j => $label)
                <a @class(['is-active' => $filter['jenis'] === $j]) href="{{ request()->fullUrlWithQuery(['jenis' => $j ?: null, 'page' => null]) }}">{{ $label }}</a>
            @endforeach
        </div>
        @if ($filter['jenis'])<input type="hidden" name="jenis" value="{{ $filter['jenis'] }}">@endif
        @if ($filter['pengampu'] === 'kosong')<input type="hidden" name="pengampu" value="kosong"><a class="ad-chip is-blue" href="{{ request()->fullUrlWithQuery(['pengampu' => null, 'page' => null]) }}">Tanpa pengampu ×</a>@endif
        <x-admin.search placeholder="Cari rombel atau guru…" />
    </form>

    <section class="ad-card ad-mt">
        <div class="ad-table-wrap" style="overflow:visible"><table class="ad-table">
            <thead><tr><th>Nama Rombel</th><th>Mapel</th><th>Jenis</th><th>Kelas Asal Peserta</th><th class="is-num">Peserta</th><th>Guru Pengampu</th><th class="is-right">Aksi</th></tr></thead>
            <tbody>
                @forelse ($data as $r)
                    <tr @class(['is-warn' => $r->guru->isEmpty()])>
                        <td><strong>{{ $r->nama }}</strong></td>
                        <td>{{ $r->mapel }}</td>
                        <td>@if ($r->campuran)<x-admin.badge tone="violet">Campuran</x-admin.badge>@else<x-admin.badge tone="gray">Reguler</x-admin.badge>@endif</td>
                        <td><span class="ad-badges">
                            @if ($r->kelas->count() > 3)
                                <span class="ad-chip">{{ $r->kelas->first()->nama }}</span><span class="ad-note">…</span><span class="ad-chip">{{ $r->kelas->last()->nama }}</span>
                            @else
                                @forelse ($r->kelas as $k)<span class="ad-chip">{{ $k->nama }}</span>@empty<span class="ad-note">belum ada peserta</span>@endforelse
                            @endif
                        </span></td>
                        <td class="is-num">{{ $r->peserta }}</td>
                        <td style="position:relative">
                            @if ($r->guru->isEmpty())
                                <button type="button" class="ad-chip is-pick" x-on:click.stop="pilihGuru(@js(['id' => $r->id, 'nama' => $r->nama, 'mapel' => $r->mapel, 'id_mapel' => $r->id_mapel]))"><x-ui.icon name="plus" :size="11" />Pilih guru</button>
                            @else
                                <span class="ad-badges">@foreach ($r->guru as $g)
                                    <button type="button" class="ad-chip ad-person" title="Ganti pengampu" x-on:click.stop="pilihGuru(@js(['id' => $r->id, 'nama' => $r->nama, 'mapel' => $r->mapel, 'id_mapel' => $r->id_mapel]))">
                                        <span class="ad-avatar is-xs" style="background: {{ $warna[$g->id_guru % 6] }}">{{ collect(explode(' ', $g->nama))->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('') }}</span>{{ \Illuminate\Support\Str::before($g->nama, ',') }}</button>
                                @endforeach</span>
                            @endif
                            {{-- Dropdown Pilih Guru Pengampu (2222:68523) --}}
                            <template x-if="buka?.id === {{ $r->id }}">
                                <div class="ad-pop" x-on:click.outside="buka = null" x-on:keydown.escape.window="buka = null">
                                    <label class="ad-search" style="width:100%"><x-ui.icon name="search" :size="13" /><input type="search" placeholder="Cari guru…" aria-label="Cari guru" x-model="cariGuru" x-init="$nextTick(() => $el.focus())"></label>
                                    <p class="ad-pop__label" x-text="`Pengampu ${buka.mapel}`"></p>
                                    <div class="ad-pop__list">
                                        <template x-for="g in kandidat()" :key="g.id">
                                            <button type="button" class="ad-pop__item" :disabled="g.rombel >= beban || sibuk" x-on:click="simpanGuru(g)">
                                                <span class="ad-avatar is-sm" :style="`background:${warna(g.id)}`" x-text="inisial(g.nama)"></span>
                                                <span style="flex:1;min-width:0"><strong x-text="g.nama"></strong>
                                                    <small :class="g.rombel >= beban && 'is-danger'" x-text="g.rombel >= beban ? `Beban penuh (${g.rombel} rombel)` : `mengampu ${g.rombel} rombel`"></small></span>
                                                <span class="ad-badge" :class="g.status === 'ASN' ? 'is-blue' : 'is-violet'" x-text="g.status"></span>
                                            </button>
                                        </template>
                                        <p class="ad-note" style="padding:8px" x-show="!kandidat().length">Guru tidak ditemukan.</p>
                                    </div>
                                </div>
                            </template>
                        </td>
                        <td class="is-right"><a class="ad-btn ad-btn--outline ad-btn--sm" href="{{ url('/kurikulum/rombel/'.$r->id) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr class="ad-empty-row"><td colspan="7">Tidak ada rombel yang cocok.</td></tr>
                @endforelse
            </tbody></table></div>
        <footer class="ad-foot">
            <span class="ad-foot__note">Menampilkan {{ $data->count() }} dari {{ $data->total() }} rombel Kelas {{ $filter['tingkat'] }}</span>
            <x-admin.pager :paginator="$data" />
        </footer>
    </section>

    {{-- Pop-up Buat Rombel (2222:69184) --}}
    <x-ui.modal name="rombel-baru" width="max-w-[520px]">
        <h2 class="ad-card__title" style="font-size:16px">Buat Rombel</h2>
        <p class="ad-card__sub" style="font-size:12px">Rombel adalah kelompok belajar satu mapel pada satu semester.</p>
        <form class="ad-form" style="margin-top:14px" x-on:submit.prevent="simpanRombel()" novalidate>
            <div class="ad-row-2">
                <div class="ad-field"><label for="rb-mapel">Mata pelajaran <span class="is-req">*</span></label>
                    <select id="rb-mapel" x-model="baru.id_mapel"><option value="">Pilih mapel</option>@foreach ($daftarMapel as $id => $nama)<option value="{{ $id }}">{{ $nama }}</option>@endforeach</select></div>
                <div class="ad-field"><label for="rb-nama">Nama rombel <span class="is-req">*</span></label><input id="rb-nama" class="ad-input" x-model="baru.nama" placeholder="Mandarin 3"></div>
            </div>
            <div class="ad-field" style="display:flex;align-items:center;justify-content:space-between"><span>Jenis <span class="is-req">*</span></span>
                <div class="ad-seg"><button type="button" :class="!baru.campuran && 'is-active'" x-on:click="baru.campuran = false; baru.kelas = baru.kelas.slice(0, 1)">Reguler</button><button type="button" :class="baru.campuran && 'is-active'" x-on:click="baru.campuran = true">Campuran</button></div></div>
            <div class="ad-field"><label for="rb-kelas">Kelas asal peserta <span class="is-req">*</span></label>
                <div class="ad-input ad-tags">
                    <template x-for="k in baru.kelas" :key="k"><span class="ad-chip is-violet"><span x-text="namaKelas(k)"></span><button type="button" class="ad-tags__x" :aria-label="`Hapus ${namaKelas(k)}`" x-on:click="baru.kelas = baru.kelas.filter(i => i !== k)">×</button></span></template>
                    <select id="rb-kelas" x-on:change="tambahKelas($event)"><option value="">Tambah kelas…</option>
                        <template x-for="k in kelas.filter(k => !baru.kelas.includes(k.id_kelas))" :key="k.id_kelas"><option :value="k.id_kelas" x-text="k.nama"></option></template></select>
                </div>
                <p class="ad-field__hint" x-text="baru.campuran ? 'Peserta dipilih dari siswa kelas asal ini' : 'Seluruh siswa kelas ini menjadi peserta'"></p></div>
            <div class="ad-row-2">
                <div class="ad-field"><label for="rb-guru">Guru pengampu</label>
                    <select id="rb-guru" x-model="baru.id_guru"><option value="">Belum ditentukan</option><template x-for="g in guru" :key="g.id"><option :value="g.id" x-text="`${g.nama} · ${g.status}`"></option></template></select></div>
                <div class="ad-field"><label for="rb-sem">Semester</label><input id="rb-sem" class="ad-input" value="{{ preg_replace('/^(\S+) (.+)$/', '$2 $1', $daftarSemester[$idSemester] ?? '') }}" disabled></div>
            </div>
            <div class="ad-info is-violet" x-show="baru.kelas.length"><x-ui.icon name="info" :size="14" /><span x-text="`Nilai siswa tetap masuk ke rapor kelas asal (${baru.kelas.map(k => namaKelas(k)).join(' atau ')}).`"></span></div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
            <div class="ad-modal-foot">
                <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'rombel-baru')">Batal</button>
                <button type="submit" class="ad-btn ad-btn--primary" :disabled="sibuk">Buat Rombel</button>
            </div>
        </form>
    </x-ui.modal>
@endsection
