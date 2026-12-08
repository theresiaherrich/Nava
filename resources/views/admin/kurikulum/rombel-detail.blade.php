@extends('admin.layout')
@section('title', 'Detail Rombel '.$rombel->nama)
@section('ad-attr') x-data="adRombelDetail(@js(['id' => $rombel->id_rombel, 'nama' => $rombel->nama, 'calon' => $calon, 'asal' => $asal->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama])->values(), 'guru' => $guru, 'beban' => $bebanPenuh, 'pengampu' => $rombel->guru->pluck('id_guru')]))" @endsection

{{-- Detail Rombel — Figma 3.09 (2222:68891), pop-up Tambah Peserta 3.10 (2222:69853).
     Aksi lewat /api/kurikulum/rombel/{id}/peserta & /guru. --}}
@php
    $campuran = $asal->count() > 1;
    $pengampu = $rombel->guru->first();
    $warnaKelas = ['is-violet', 'is-blue'];
    $subjudul = ($campuran ? 'Rombel campuran ' : 'Rombel ').$rombel->mapel->nama.($asal->isNotEmpty() ? ' untuk siswa '.($asal->count() > 3 ? $asal->first()->nama.' – '.$asal->last()->nama.' ('.$asal->count().' kelas)' : $asal->pluck('nama')->join(', ', ' dan ')).'.' : '.');
@endphp
@section('halaman')
    <x-admin.head peran="Kurikulum" :title="$rombel->nama" :subtitle="$subjudul" :back="['href' => url('/kurikulum/rombel'), 'label' => 'Rombel & Pengampu']">
        <x-slot:actions>
            <span class="ad-badges" style="align-self:flex-end">
                <span class="ad-chip">{{ $rombel->mapel->nama }}</span>
                @if ($campuran)<x-admin.badge tone="violet">Campuran</x-admin.badge>@else<x-admin.badge tone="gray">Reguler</x-admin.badge>@endif
                <span class="ad-chip"><strong>{{ $semesterLabel }}</strong></span>
            </span>
        </x-slot:actions>
    </x-admin.head>

    <section class="ad-card ad-summary">
        <div class="ad-summary__item">
            @if ($pengampu)
                <span class="ad-avatar" style="background:#7c3aed;color:#fff">{{ collect(explode(' ', $pengampu->nama))->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('') }}</span>
                <span><strong>{{ $rombel->guru->pluck('nama')->implode(', ') }}</strong><small>Guru pengampu · {{ $pengampu->status_kepegawaian }}</small></span>
            @else
                <span class="ad-avatar" style="background:#fff2e2;color:#a65a00"><x-ui.icon name="user" :size="13" /></span>
                <span><strong>Belum ada pengampu</strong><small>Pilih guru pengampu rombel ini</small></span>
            @endif
            <button type="button" class="ad-btn ad-btn--outline ad-btn--sm" x-on:click.stop="bukaGuru = !bukaGuru">{{ $pengampu ? 'Ganti pengampu' : 'Pilih pengampu' }}</button>
            <template x-if="bukaGuru">
                <div class="ad-pop" style="left:0;right:auto;top:100%" x-on:click.outside="bukaGuru = false" x-on:keydown.escape.window="bukaGuru = false">
                    <label class="ad-search" style="width:100%"><x-ui.icon name="search" :size="13" /><input type="search" placeholder="Cari guru…" aria-label="Cari guru" x-model="cariGuru" x-init="$nextTick(() => $el.focus())"></label>
                    <p class="ad-pop__label">Pengampu {{ $rombel->mapel->nama }}</p>
                    <div class="ad-pop__list">
                        <template x-for="g in kandidat()" :key="g.id">
                            <button type="button" class="ad-pop__item" :disabled="(g.rombel >= beban && !pengampu.includes(g.id)) || sibuk" x-on:click="simpanGuru(g)">
                                <span class="ad-avatar is-sm" style="background:#2563eb" x-text="inisial(g.nama)"></span>
                                <span style="flex:1;min-width:0"><strong x-text="g.nama"></strong>
                                    <small :class="g.rombel >= beban && 'is-danger'" x-text="pengampu.includes(g.id) ? 'Pengampu saat ini' : (g.rombel >= beban ? `Beban penuh (${g.rombel} rombel)` : `mengampu ${g.rombel} rombel`)"></small></span>
                                <span class="ad-badge" :class="g.status === 'ASN' ? 'is-blue' : 'is-violet'" x-text="g.status"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
        <div class="ad-summary__item"><span><small>Tujuan pembelajaran</small><strong class="is-big">{{ $jumlahTp }} TP</strong></span></div>
        <div class="ad-summary__item"><span><small>Status nilai STS</small><x-admin.badge :tone="$statusSts[1]">{{ $statusSts[0] }}</x-admin.badge></span></div>
        <div class="ad-summary__item"><span><small>Peserta</small><strong class="is-big">{{ $total }} siswa</strong></span></div>
    </section>

    @if ($asal->isNotEmpty())
        <div class="ad-cols ad-cols--2" style="grid-template-columns:repeat({{ min(3, $asal->count()) }},minmax(0,1fr))">
            @foreach ($asal->take(6) as $i => $k)
                <section class="ad-card ad-summary" style="margin:0">
                    <div class="ad-summary__item"><span class="ad-kode {{ $warnaKelas[$i % 2] }}">{{ $k->nama }}</span>
                        <span><strong>{{ $k->nama }} · {{ $k->n }} siswa</strong><small>Wali: {{ $k->wali ?? 'belum ditetapkan' }}</small></span></div>
                </section>
            @endforeach
        </div>
        @if ($asal->count() > 6)<p class="ad-note" style="margin-top:8px">+{{ $asal->count() - 6 }} kelas asal lain: {{ $asal->slice(6)->pluck('nama')->implode(', ') }}</p>@endif
    @endif

    <section class="ad-card ad-mt">
        <form class="ad-card__head" method="GET">
            @if (request('asal'))<input type="hidden" name="asal" value="{{ request('asal') }}">@endif
            <div><h2 class="ad-card__title">Peserta</h2><p class="ad-card__sub">{{ $total }} siswa dari {{ $asal->where('n', '>', 0)->count() }} kelas asal</p></div>
            <div class="ad-actions">
                @if ($asal->count() > 1 && $asal->count() <= 4)
                    <div class="ad-seg">
                        <a @class(['is-active' => ! $kelasPilih]) href="{{ request()->fullUrlWithQuery(['kelas' => null, 'page' => null]) }}">Semua</a>
                        @foreach ($asal as $k)<a @class(['is-active' => $kelasPilih === $k->id]) href="{{ request()->fullUrlWithQuery(['kelas' => $k->id, 'page' => null]) }}">{{ $k->nama }}</a>@endforeach
                    </div>
                @elseif ($asal->count() > 4)
                    <x-admin.select name="kelas" label="Kelas asal" :value="$kelasPilih ?: ''" :options="['' => 'Semua'] + $asal->pluck('nama', 'id')->all()" />
                @endif
                <x-admin.search placeholder="Cari peserta…" />
                <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Peserta</button>
            </div>
        </form>
        <div class="ad-table-wrap"><table class="ad-table">
            <thead><tr><th style="width:60px">No</th><th>NIS</th><th>Nama</th><th>Kelas Asal</th><th class="is-right"></th></tr></thead>
            <tbody>
                @forelse ($data as $i => $p)
                    @php($idx = $asal->search(fn ($k) => $k->id === $p->id_kelas))
                    <tr>
                        <td class="is-muted">{{ $data->firstItem() + $i }}</td>
                        <td class="is-muted">{{ $p->nis }}</td>
                        <td><strong>{{ $p->nama }}</strong></td>
                        <td><span class="ad-chip {{ $warnaKelas[($idx === false ? 0 : $idx) % 2] }}">{{ $p->kelas }}</span></td>
                        <td class="is-right"><button type="button" class="ad-icon-btn is-danger" title="Keluarkan dari rombel" aria-label="Keluarkan {{ $p->nama }}"
                            x-on:click="hapus(@js(['id' => $p->id_siswa_rombel, 'nama' => $p->nama]))"><x-ui.icon name="trash" :size="13" /></button></td>
                    </tr>
                @empty
                    <tr class="ad-empty-row"><td colspan="5">Belum ada peserta. Klik “Tambah Peserta” untuk memilih siswa dari kelas asal.</td></tr>
                @endforelse
            </tbody></table></div>
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Nilai setiap siswa masuk ke rapor kelas asalnya.</span>
            <x-admin.pager :paginator="$data" />
        </footer>
    </section>

    {{-- Pop-up Tambah Peserta (3.10) --}}
    <x-ui.modal name="tambah-peserta" width="max-w-[520px]">
        <h2 class="ad-card__title" style="font-size:16px">Tambah Peserta — {{ $rombel->nama }}</h2>
        <p class="ad-card__sub" style="font-size:12px">Pilih siswa dari kelas asal yang terdaftar di rombel ini.</p>
        <div style="display:flex;gap:8px;margin-top:14px">
            <label class="ad-select"><span>Kelas asal:</span>
                <select x-model.number="kelasCalon" aria-label="Kelas asal"><option value="0">Semua</option><template x-for="k in asal" :key="k.id"><option :value="k.id" x-text="k.nama"></option></template></select>
                <x-ui.icon name="chevron-down" :size="12" /></label>
            <label class="ad-search" style="flex:1"><x-ui.icon name="search" :size="13" /><input type="search" placeholder="Cari nama atau NIS…" aria-label="Cari nama atau NIS" x-model="cariCalon"></label>
        </div>
        <div class="ad-scroll-list" style="margin-top:10px;max-height:300px">
            <template x-for="c in daftarCalon()" :key="c.id">
                <label class="ad-check" :class="{ 'is-disabled': c.tanda, 'is-selected': pilih.includes(c.id) }">
                    <input type="checkbox" :value="c.id" x-model.number="pilih" :disabled="c.tanda === 'Sudah terdaftar'" :checked="c.tanda === 'Sudah terdaftar' || pilih.includes(c.id)">
                    <span style="flex:1"><strong x-text="c.nama"></strong><small x-text="`NIS ${c.nis} · ${namaKelas(c.kelas)}`"></small></span>
                    <template x-if="c.tanda"><span class="ad-badge" :class="c.tanda === 'Sudah terdaftar' ? 'is-gray' : 'is-orange'" x-text="c.tanda === 'Sudah terdaftar' ? c.tanda : '⚠ ' + c.tanda"></span></template>
                </label>
            </template>
            <p class="ad-note" style="padding:10px" x-show="!daftarCalon().length">{{ $asal->isEmpty() ? 'Rombel belum punya kelas asal. Buat rombel dengan memilih kelas asal terlebih dahulu.' : 'Tidak ada siswa yang cocok.' }}</p>
        </div>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot" style="align-items:center">
            <span class="ad-link" style="margin-right:auto;font-size:12px" x-text="`${pilih.length} siswa dipilih`"></span>
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'tambah-peserta')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || !pilih.length" x-on:click="simpan()" x-text="`Tambahkan ${pilih.length || ''} Siswa`"></button>
        </div>
    </x-ui.modal>

    {{-- Konfirmasi keluarkan peserta --}}
    <x-ui.modal name="hapus-peserta" width="max-w-[420px]">
        <h2 class="ad-card__title" style="font-size:16px">Keluarkan dari rombel?</h2>
        <p class="ad-card__sub" style="font-size:12px;margin-top:6px" x-text="`${hapusPeserta.nama} dikeluarkan dari {{ $rombel->nama }}. Peserta yang sudah memiliki nilai tidak dapat dikeluarkan.`"></p>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'hapus-peserta')">Batal</button>
            <button type="button" class="ad-btn ad-btn--danger" :disabled="sibuk" x-on:click="konfirmasiHapus()">Keluarkan</button>
        </div>
    </x-ui.modal>
@endsection
