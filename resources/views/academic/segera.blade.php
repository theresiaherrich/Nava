@extends('layouts.app')

{{-- SEMENTARA: halaman admin yang belum dibangun sesuai Figma (diganti satu per satu). --}}
@section('content')
    <div class="p-7">
        <x-ui.page-header :title="$title" :eyebrow="'SMA Negeri 1 Kota Malang · '.$peran" />
        <x-ui.card :padding="false">
            <x-ui.empty-state icon="clipboard" title="Halaman sedang disiapkan"
                description="Tampilan lengkap sesuai desain akan tersedia pada pembaruan berikutnya." />
        </x-ui.card>
    </div>
@endsection
