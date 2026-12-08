@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@push('styles')
    @vite(['resources/js/jadwal-mengajar.js'])
@endpush

@section('content')
<div class="px-7 pt-7 pb-10" x-data="jadwalPage(JSON.parse(document.getElementById('data-jadwal').textContent))" x-init="muat()">
    <x-ui.json-data id="data-jadwal" :data="['kelola' => \App\Support\AcademicAccess::peranIs('KURIKULUM')]" />

    <x-ui.page-header title="Jadwal Mengajar" subtitle="Jadwal pelajaran per rombel pada semester aktif.">
        <x-slot:actions>
            <span class="text-[13px] font-semibold text-muted" x-text="semester ? 'Semester ' + semester.nama : ''"></span>
        </x-slot:actions>
    </x-ui.page-header>

    <p x-show="error" x-cloak role="alert" class="mt-4 text-[13px] text-danger" x-text="error"></p>

    <div class="mt-5 flex flex-wrap items-end gap-3">
        <label class="block">
            <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Tampilkan rombel</span>
            <select x-model="filterRombel" class="h-9 w-[260px] rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
                <option value="">Semua rombel</option>
                <template x-for="r in rombel" :key="r.id_rombel">
                    <option :value="String(r.id_rombel)" x-text="r.nama + (r.mapel ? ' · ' + r.mapel : '') + (r.kelas?.length ? ' · ' + r.kelas.join(', ') : '')"></option>
                </template>
            </select>
        </label>
        <p class="pb-2 text-[13px] text-muted" x-show="filterRombel" x-cloak>
            Menampilkan jadwal <span class="font-semibold text-ink" x-text="namaRombelFilter"></span>
        </p>
    </div>

    <x-ui.card class="mt-3 overflow-x-auto p-0">
        <table class="w-full min-w-[640px] text-left text-[13px]">
            <thead class="bg-surface-2 text-xs text-muted">
                <tr>
                    <th class="px-4 py-2.5 font-semibold">Hari</th>
                    <th class="px-4 py-2.5 font-semibold">Jam</th>
                    <th class="px-4 py-2.5 font-semibold">Rombel</th>
                    <th class="px-4 py-2.5 font-semibold">Kelas</th>
                    <th class="px-4 py-2.5 font-semibold">Mapel</th>
                    <th class="px-4 py-2.5 font-semibold">Ruang</th>
                    <th class="px-4 py-2.5 text-right font-semibold" x-show="kelola"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                <template x-for="j in jadwalTampil" :key="j.id_jadwal">
                    <tr>
                        <td class="px-4 py-2.5 font-semibold text-ink" x-text="j.hari"></td>
                        <td class="px-4 py-2.5 text-ink-2" x-text="j.jam_mulai + ' – ' + j.jam_selesai"></td>
                        <td class="px-4 py-2.5 text-ink" x-text="j.rombel"></td>
                        <td class="px-4 py-2.5 text-ink-2" x-text="j.kelas?.length ? j.kelas.join(', ') : '—'"></td>
                        <td class="px-4 py-2.5 text-ink-2" x-text="j.mapel ?? '—'"></td>
                        <td class="px-4 py-2.5 text-ink-2" x-text="j.ruang ?? '—'"></td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap" x-show="kelola">
                            <button type="button" class="font-semibold text-link" x-on:click="bukaUbah(j)">Ubah</button>
                            <button type="button" class="ml-3 font-semibold text-danger" x-on:click="hapus(j)">Hapus</button>
                        </td>
                    </tr>
                </template>
                <tr x-show="!memuat && !jadwalTampil.length">
                    <td colspan="7" class="px-4 py-10 text-center text-muted">
                        <template x-if="filterRombel">
                            <span>Rombel <strong class="text-ink" x-text="namaRombelFilter"></strong> belum dijadwalkan.</span>
                        </template>
                        <template x-if="!filterRombel">
                            <span>Belum ada jadwal mengajar untuk semester ini.</span>
                        </template>
                    </td>
                </tr>
            </tbody>
        </table>
    </x-ui.card>

    <x-ui.card x-show="kelola" x-cloak class="mt-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-[15px] font-bold text-ink" x-text="form.id_jadwal ? 'Ubah jadwal' : 'Tambah jadwal'"></h2>
            <button type="button" x-show="form.id_jadwal" x-cloak class="text-[13px] font-semibold text-link" x-on:click="bukaTambah()">Batal ubah</button>
        </div>

        <form class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-5" x-on:submit.prevent="simpan()">
            <label class="block">
                <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Rombel</span>
                <select x-model="form.id_rombel" x-on:change="pilihRombelForm($event.target.value)" required class="h-9 w-full rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
                    <option value="" disabled>Pilih rombel</option>
                    <template x-for="r in rombel" :key="r.id_rombel">
                        <option :value="r.id_rombel" x-text="r.nama + (r.mapel ? ' · ' + r.mapel : '')"></option>
                    </template>
                </select>
                <span class="mt-1.5 block text-[12px] text-muted" x-show="kelasForm.length" x-cloak>
                    Kelas: <span class="font-semibold text-ink-2" x-text="kelasForm.join(', ')"></span>
                </span>
            </label>

            <label class="block">
                <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Hari</span>
                <select x-model="form.hari" required class="h-9 w-full rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
                    <template x-for="h in hariList" :key="h">
                        <option :value="h" x-text="h"></option>
                    </template>
                </select>
            </label>

            <label class="block">
                <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Jam mulai</span>
                <input type="time" x-model="form.jam_mulai" required class="h-9 w-full rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
            </label>

            <label class="block">
                <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Jam selesai</span>
                <input type="time" x-model="form.jam_selesai" required class="h-9 w-full rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
            </label>

            <label class="block">
                <span class="mb-1.5 block text-[13px] font-semibold text-ink-2">Ruang <span class="font-normal text-muted">(opsional)</span></span>
                <input type="text" maxlength="50" x-model="form.ruang" class="h-9 w-full rounded-control border border-line bg-surface px-3 text-[13px] text-ink">
            </label>

            <div class="md:col-span-2 xl:col-span-5 flex items-center justify-end gap-3">
                <button type="submit" :disabled="sibuk" class="h-9 rounded-control bg-primary px-4 text-[13px] font-semibold text-white disabled:opacity-60"
                        x-text="form.id_jadwal ? 'Simpan perubahan' : 'Tambah jadwal'"></button>
            </div>
        </form>
    </x-ui.card>
</div>
@endsection
