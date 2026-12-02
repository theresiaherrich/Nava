@extends('admin.layout')
@section('title', 'Data Kelas & Anggota Kelas')
@section('ad-attr') x-data="adKelas(@js(['tujuan' => $tujuan, 'idTa' => $semester->id_tahun_ajaran, 'idSemester' => $semester->id_semester, 'kelas' => $pilih?->only(['id_kelas', 'nama'])]))" @endsection

{{-- Data Kelas & Anggota Kelas — Figma 2.07 (2222:64567), pop-up Pindahkan 2.08 (2222:64860). Aksi lewat /api/master/kelas & /anggota-kelas. --}}
@section('halaman')
    <x-admin.head peran="Operator" title="Data Kelas & Anggota Kelas" subtitle="Kelas asal siswa per semester.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="$dispatch('open-modal', 'kelas-baru')"><x-ui.icon name="plus" :size="14" />Tambah Kelas</button>
        </x-slot:actions>
    </x-admin.head>

    <form class="ad-card ad-filter" method="GET">
        <x-admin.select name="semester" label="Semester" :value="$semester->id_semester" :options="$daftarSemester->all()" />
        <x-admin.select name="tingkat" label="Tingkat" :value="$tingkat" :options="['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII']" />
        <span class="ad-note">{{ $daftar->count() }} kelas · {{ $jumlah->sum() }} siswa</span>
    </form>

    <div class="ad-cols ad-cols--35">
        <section class="ad-card">
            <header class="ad-card__head"><h2 class="ad-card__title">Kelas {{ $tingkat }}</h2><x-admin.badge tone="blue">{{ $daftar->count() }} kelas</x-admin.badge></header>
            <div class="ad-list" style="padding:0 12px 12px">
                @foreach ($daftar as $k)
                    @php($aktif = $pilih && $pilih->id_kelas === $k->id_kelas)
                    <a href="{{ request()->fullUrlWithQuery(['kelas' => $k->id_kelas, 'page' => null, 'q' => null]) }}" class="ad-list__item"
                       style="padding:10px 8px;border-radius:8px;{{ $aktif ? 'background:#eaf5fd;box-shadow:inset 3px 0 0 #089bd5' : '' }}">
                        <span class="ad-list__icon" style="background:#eef1f5;color:#2b3546;font-size:11px;font-weight:700;width:36px">{{ $k->nama }}</span>
                        <span class="ad-list__text"><strong>Kelas {{ $k->nama }}</strong><small>Wali: {{ $wali[$k->id_kelas] ?? 'belum ditetapkan' }}</small></span>
                        <span class="ad-list__time">{{ $jumlah[$k->id_kelas] ?? 0 }} siswa</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="ad-card">
            @if ($pilih)
                <form class="ad-card__head" method="GET">
                    @foreach (['semester' => $semester->id_semester, 'tingkat' => $tingkat, 'kelas' => $pilih->id_kelas] as $n => $v)<input type="hidden" name="{{ $n }}" value="{{ $v }}">@endforeach
                    <div><h2 class="ad-card__title">Anggota Kelas {{ $pilih->nama }}</h2><p class="ad-card__sub">{{ $anggota->total() }} siswa · Wali kelas: {{ $wali[$pilih->id_kelas] ?? 'belum ditetapkan' }}</p></div>
                    <div class="ad-actions"><x-admin.search placeholder="Cari siswa…" />
                        <button type="button" class="ad-btn ad-btn--primary" x-on:click="$dispatch('open-modal', 'tambah-anggota')"><x-ui.icon name="plus" :size="14" />Tambah Siswa</button></div>
                </form>
                <div class="ad-table-wrap">
                    <table class="ad-table">
                        <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th class="is-num">L/P</th><th>Agama</th><th class="is-right">Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($anggota as $i => $s)
                                <tr>
                                    <td class="is-muted">{{ $anggota->firstItem() + $i }}</td>
                                    <td class="is-muted">{{ $s->nis }}</td>
                                    <td><strong>{{ $s->nama }}</strong></td>
                                    <td class="is-num">{{ $s->jenis_kelamin ?? '—' }}</td>
                                    <td>{{ $s->agama ?? '—' }}</td>
                                    <td class="is-right"><button type="button" class="ad-btn ad-btn--outline ad-btn--sm"
                                        x-on:click="pindahkan(@js(['id' => $s->id_riwayat_kelas, 'nama' => $s->nama, 'nis' => $s->nis]))">Pindahkan</button></td>
                                </tr>
                            @empty
                                <tr class="ad-empty-row"><td colspan="6">Belum ada anggota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <footer class="ad-foot">
                    <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Satu siswa hanya memiliki satu kelas asal per semester.</span>
                    <x-admin.pager :paginator="$anggota" />
                </footer>
            @else
                <x-ui.empty-state icon="users" title="Belum ada kelas" description="Tambahkan kelas untuk tingkat ini." />
            @endif
        </section>
    </div>

    {{-- Pop-up Pindahkan Siswa (2.08) --}}
    <x-ui.modal name="pindah" width="max-w-[480px]">
        <h2 class="ad-card__title" style="font-size:16px">Pindahkan Siswa</h2>
        <p class="ad-card__sub" style="font-size:12px">Kelas asal baru berlaku untuk semester {{ $daftarSemester[$semester->id_semester] }}.</p>
        <div class="ad-check" style="margin-top:14px;cursor:default"><span class="ad-avatar is-lg" x-text="inisial(form.nama)"></span>
            <span><strong x-text="form.nama"></strong><small x-text="`NIS ${form.nis} · saat ini di ${kelas?.nama ?? ''}`"></small></span></div>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-field"><label for="pd-kelas">Pindahkan ke kelas <span class="is-req">*</span></label>
                <select id="pd-kelas" x-model="form.id_kelas"><option value="">Pilih kelas</option>
                    <template x-for="t in tujuan.filter(t => t.id !== kelas?.id_kelas)" :key="t.id"><option :value="t.id" x-text="`${t.nama} · Wali: ${t.wali} · ${t.jumlah} siswa`"></option></template></select></div>
            {{-- Endpoint pindah kelas mewajibkan alasan (validasi backend tidak diubah). --}}
            <div class="ad-field"><label for="pd-alasan">Alasan <span class="is-req">*</span></label><textarea id="pd-alasan" x-model="form.alasan" maxlength="500" placeholder="Contoh: penyesuaian jumlah siswa per kelas"></textarea></div>
            <div class="ad-info"><x-ui.icon name="info" :size="14" />Nilai yang sudah dikunci tetap tersimpan di rapor kelas lama.</div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'pindah')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanPindah()">Pindahkan</button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Tambah Siswa ke kelas --}}
    <x-ui.modal name="tambah-anggota" width="max-w-[480px]">
        <h2 class="ad-card__title" style="font-size:16px">Tambah Siswa ke {{ $pilih?->nama }}</h2>
        <p class="ad-card__sub" style="font-size:12px">Hanya siswa yang belum memiliki kelas asal pada semester ini.</p>
        <div class="ad-scroll-list" style="margin-top:14px">
            @forelse ($tanpaKelas as $s)
                <label class="ad-check"><input type="checkbox" value="{{ $s->id_siswa }}" x-model="pilihSiswa"><span><strong>{{ $s->nama }}</strong><small>NIS {{ $s->nis }}</small></span></label>
            @empty
                <div class="ad-info is-green"><x-ui.icon name="check-circle" :size="14" />Semua siswa aktif sudah memiliki kelas asal.</div>
            @endforelse
        </div>
        <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'tambah-anggota')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk || !pilihSiswa.length" x-on:click="tambahAnggota()" x-text="`Tambahkan ${pilihSiswa.length || ''} Siswa`"></button>
        </div>
    </x-ui.modal>

    {{-- Pop-up Tambah Kelas --}}
    <x-ui.modal name="kelas-baru" width="max-w-[420px]">
        <h2 class="ad-card__title" style="font-size:16px">Tambah Kelas</h2>
        <p class="ad-card__sub" style="font-size:12px">Kelas berlaku untuk tahun ajaran {{ $semester->tahunAjaran->nama }}.</p>
        <div class="ad-form" style="margin-top:14px">
            <div class="ad-row-2">
                <div class="ad-field"><label for="kb-tingkat">Tingkat <span class="is-req">*</span></label><select id="kb-tingkat" x-model="baru.tingkat"><option>X</option><option>XI</option><option>XII</option></select></div>
                <div class="ad-field"><label for="kb-nama">Nama kelas <span class="is-req">*</span></label><input id="kb-nama" class="ad-input" x-model="baru.nama" placeholder="Contoh: X-K"></div>
            </div>
            <p class="ad-field__error" x-show="error" x-text="error" role="alert"></p>
        </div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'kelas-baru')">Batal</button>
            <button type="button" class="ad-btn ad-btn--primary" :disabled="sibuk" x-on:click="simpanKelas()">Simpan Kelas</button>
        </div>
    </x-ui.modal>
@endsection
