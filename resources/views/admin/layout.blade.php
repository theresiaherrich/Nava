@extends('layouts.app')

{{-- Layout halaman Administrator A2 (Operator + Admin Kurikulum). CSS/JS di-scope ke .ad-page.
     Halaman mengisi @section('halaman'); atribut tambahan (mis. x-data) lewat @section('ad-attr'). --}}
@push('styles')
    @vite(['resources/css/admin-a2.css', 'resources/js/admin-a2.js'])
@endpush

@section('content')
    <div class="ad-page" @yield('ad-attr')>
        @yield('halaman')
    </div>
@endsection
