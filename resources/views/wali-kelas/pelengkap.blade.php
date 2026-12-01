@extends('layouts.app')

{{--
    Pelengkap Rapor Wali Kelas (Figma wali kelas 3.01–3.03).
    SEMENTARA: halaman lengkap (tabel catatan wali, kehadiran A1, ekskul) dibangun pada langkah
    "Pelengkap Rapor" memakai API yang sudah ada: GET/PUT /api/wali/pelengkap.
--}}
@section('content')
    <div class="p-7">
        <x-ui.page-header title="Pelengkap Rapor" eyebrow="SMA Negeri 1 Kota Malang · Wali Kelas"
            subtitle="Lengkapi catatan wali kelas dan periksa kehadiran serta ekstrakurikuler sebelum rapor dicetak." />
        <x-ui.card :padding="false">
            <x-ui.empty-state icon="pencil" title="Halaman Pelengkap Rapor sedang disiapkan"
                description="Tampilan lengkap sesuai desain akan tersedia pada pembaruan berikutnya." />
        </x-ui.card>
    </div>
@endsection
