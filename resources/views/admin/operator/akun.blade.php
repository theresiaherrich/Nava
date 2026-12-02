@extends('admin.layout')
@section('title', 'Kelola Akun & Peran')
@section('ad-attr') x-data="adAkun(@js(array_keys($rolesPilih)))" @endsection

{{-- Kelola Akun & Peran — Figma 2.02 (2222:62575), pop-up 2.03 (2222:62958). Aksi lewat /api/akun & /api/master/guru. --}}
@php($A = \App\Http\Controllers\Web\Admin\OperatorPageController::class)
@section('halaman')
    <x-admin.head peran="Operator" title="Kelola Akun & Peran" subtitle="Atur akun pengguna dan peran yang dimiliki.">
        <x-slot:actions>
            <button type="button" class="ad-btn ad-btn--primary" x-on:click="tambah()"><x-ui.icon name="plus" :size="14" />Tambah Akun</button>
        </x-slot:actions>
    </x-admin.head>

    <div class="ad-stats ad-stats--3">
        <x-admin.stat label="Total akun" :value="$A::angka($stat['total'])" :hint="$A::angka($stat['aktif']).' aktif · '.$A::angka($stat['nonaktif']).' nonaktif'" />
        <x-admin.stat label="Akun guru" :value="$stat['guru']" :hint="$stat['guruTanpaAkun'].' guru belum punya akun'" />
        <x-admin.stat label="Akun orang tua" :value="$A::angka($stat['ortu'])" :hint="'terhubung ke '.$A::angka($stat['anak']).' siswa'" />
    </div>

    <section class="ad-card ad-mt">
        <form class="ad-card__head" method="GET">
            <div><h2 class="ad-card__title">Daftar Akun</h2><p class="ad-card__sub">{{ $A::angka($akun->total()) }} akun</p></div>
            <div class="ad-actions">
                <x-admin.select name="peran" label="Peran" :value="$filter['peran']" :options="['' => 'Semua'] + $roles" />
                <x-admin.select name="status" label="Status" :value="$filter['status']" :options="['' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'belum_aktif' => 'Belum aktif']" />
                <x-admin.search placeholder="Cari nama atau username…" />
            </div>
        </form>
        <div class="ad-table-wrap">
            <table class="ad-table">
                <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Terakhir login</th><th class="is-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($akun as $i => $u)
                        @php($kode = $u->roles->pluck('kode')->all())
                        <tr>
                            <td class="is-muted">{{ $akun->firstItem() + $i }}</td>
                            <td><strong>{{ $u->nama }}</strong></td>
                            <td class="is-muted">{{ $u->username }}</td>
                            <td><span class="ad-badges">@foreach ($u->roles as $r)<x-admin.badge :tone="$A::WARNA_PERAN[$r->kode] ?? 'gray'">{{ $roles[$r->kode] ?? $r->nama }}</x-admin.badge>@endforeach</span></td>
                            <td><x-admin.badge :tone="$u->status_akun === 'aktif' ? 'green' : 'gray'">{{ ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'belum_aktif' => 'Belum aktif'][$u->status_akun] ?? $u->status_akun }}</x-admin.badge></td>
                            <td class="is-muted">{{ $A::loginTerakhir($u->last_login_at) }}</td>
                            <td class="is-right" style="white-space:nowrap">
                                <button type="button" class="ad-icon-btn" title="Ubah akun" aria-label="Ubah akun {{ $u->nama }}"
                                        x-on:click="ubah(@js(['id' => $u->id_user, 'nama' => $u->nama, 'username' => $u->username, 'email' => $u->email, 'roles' => $kode]))"><x-ui.icon name="pencil" :size="13" /></button>
                                <button type="button" class="ad-icon-btn" title="Reset kata sandi" aria-label="Reset kata sandi {{ $u->nama }}"
                                        x-on:click="reset(@js($u->id_user), @js($u->nama))"><x-ui.icon name="key" :size="13" /></button>
                                <button type="button" class="ad-icon-btn" :title="@js($u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan')" aria-label="Ubah status {{ $u->nama }}"
                                        x-on:click="status(@js($u->id_user), @js($u->nama), @js($u->status_akun))"><x-ui.icon name="toggle" :size="13" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr class="ad-empty-row"><td colspan="7">Tidak ada akun yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <footer class="ad-foot">
            <span class="ad-foot__note"><x-ui.icon name="info" :size="12" />Satu akun dapat memiliki lebih dari satu peran.</span>
            <x-admin.pager :paginator="$akun" satuan="akun" />
        </footer>
    </section>

    {{-- Pop-up Tambah/Ubah Akun (2.03) --}}
    <x-ui.modal name="akun" width="max-w-[560px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="form.id ? 'Ubah Akun' : 'Tambah Akun'"></h2>
        <p class="ad-card__sub" style="font-size:12px">Akun dipakai untuk masuk ke seluruh modul SIAKAD.</p>
        <template x-if="!sandiAwal">
            <form class="ad-form" style="margin-top:16px" x-on:submit.prevent="simpan()" novalidate>
                <div class="ad-row-2">
                    <div class="ad-field"><label for="ak-nama">Nama lengkap <span class="is-req">*</span></label><input id="ak-nama" class="ad-input" x-model="form.nama" required></div>
                    <div class="ad-field" :class="galatUsername && 'is-error'"><label for="ak-user">Username <span class="is-req">*</span></label><input id="ak-user" class="ad-input" x-model="form.username" required>
                        <p class="ad-field__error" x-show="galatUsername" x-text="galatUsername"></p></div>
                </div>
                <div class="ad-row-2">
                    <div class="ad-field"><label for="ak-email">Email (opsional)</label><input id="ak-email" type="email" class="ad-input" x-model="form.email" placeholder="nama@sman1malang.sch.id"></div>
                    <div class="ad-field" x-show="!form.id"><label for="ak-pass">Password awal <span class="is-req">*</span></label>
                        <div style="display:flex;gap:8px;align-items:center"><input id="ak-pass" type="text" class="ad-input" x-model="form.password" placeholder="Kosongkan = dibuat sistem">
                            <button type="button" class="ad-link" x-on:click="buatSandi()">Buat otomatis</button></div></div>
                </div>
                <div class="ad-field">
                    <span>Peran <span class="is-req">*</span></span>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                        @foreach (['GURU', 'WALI_KELAS', 'KURIKULUM', 'KESISWAAN', 'BUDAYA_POSITIF', 'ADMIN'] as $kode)
                            @if (isset($rolesPilih[$kode]))
                                <label class="ad-check" :class="form.roles.includes(@js($kode)) && 'is-selected'"><input type="checkbox" value="{{ $kode }}" x-model="form.roles"><strong>{{ $roles[$kode] }}</strong></label>
                            @else
                                <label class="ad-check is-disabled" title="Diberikan otomatis lewat Penetapan Wali Kelas"><input type="checkbox" disabled :checked="form.roles.includes(@js($kode))"><span><strong>{{ $roles[$kode] }}</strong><small>Otomatis</small></span></label>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="ad-info" x-show="!form.id && form.roles.includes('GURU')" style="display:block">
                    <div class="ad-row-2" style="grid-template-columns:2fr 1fr">
                        <div class="ad-field"><label for="ak-nip">NIP (opsional)</label><input id="ak-nip" class="ad-input" x-model="form.nip" inputmode="numeric"></div>
                        <div class="ad-field"><span>Status</span><div class="ad-seg"><button type="button" :class="form.status === 'ASN' && 'is-active'" x-on:click="form.status = 'ASN'">ASN</button><button type="button" :class="form.status === 'GTT' && 'is-active'" x-on:click="form.status = 'GTT'">GTT</button></div></div>
                    </div>
                    <p class="ad-field__hint">Muncul karena peran Guru dipilih</p>
                </div>
                <p class="ad-field__error" x-show="error && !galatUsername" x-text="error" role="alert"></p>
                <div class="ad-modal-foot">
                    <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'akun')">Batal</button>
                    <button type="submit" class="ad-btn ad-btn--primary" :disabled="sibuk" x-text="form.id ? 'Simpan Perubahan' : 'Simpan Akun'"></button>
                </div>
            </form>
        </template>
        <template x-if="sandiAwal">
            <div style="margin-top:16px">
                <div class="ad-info is-green"><x-ui.icon name="check-circle" :size="14" /><span x-text="sandiAwal.pesan"></span></div>
                <p class="ad-field__hint" style="margin-top:12px">Kata sandi sementara (sampaikan ke pengguna; wajib diganti saat login):</p>
                <p style="margin-top:6px;font-family:monospace;font-size:16px;font-weight:700" x-text="sandiAwal.sandi"></p>
                <div class="ad-modal-foot"><button type="button" class="ad-btn ad-btn--primary" x-on:click="window.location.reload()">Selesai</button></div>
            </div>
        </template>
    </x-ui.modal>

    {{-- Pop-up nonaktifkan akun (alasan wajib) --}}
    <x-ui.modal name="status-akun" width="max-w-[440px]">
        <h2 class="ad-card__title" style="font-size:16px" x-text="`Nonaktifkan akun ${form.nama}?`"></h2>
        <p class="ad-card__sub" style="font-size:12px">Pengguna tidak dapat masuk sampai akun diaktifkan kembali.</p>
        <div class="ad-field ad-mt" :class="error && 'is-error'"><label for="ak-alasan">Alasan <span class="is-req">*</span></label>
            <textarea id="ak-alasan" x-model="form.alasan" maxlength="500"></textarea><p class="ad-field__error" x-show="error" x-text="error"></p></div>
        <div class="ad-modal-foot">
            <button type="button" class="ad-btn ad-btn--outline" x-on:click="$dispatch('close-modal', 'status-akun')">Batal</button>
            <button type="button" class="ad-btn ad-btn--danger" :disabled="sibuk" x-on:click="nonaktifkan()">Nonaktifkan</button>
        </div>
    </x-ui.modal>
@endsection
