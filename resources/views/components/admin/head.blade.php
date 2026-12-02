@props(['peran' => 'Kurikulum', 'title', 'subtitle' => null, 'back' => null])
{{-- Kepala halaman admin: label kecil, judul, subjudul, aksi di kanan. --}}
<header class="ad-head">
    <div>
        @if ($back)
            <a class="ad-back" href="{{ $back['href'] }}"><x-ui.icon name="chevron-left" :size="13" />{{ $back['label'] }}</a>
        @endif
        <p class="ad-eyebrow">SMA Negeri 1 Kota Malang{{ $peran ? ' · '.$peran : '' }}</p>
        <h1 class="ad-title">{{ $title }}</h1>
        @if ($subtitle)<p class="ad-subtitle">{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="ad-actions">{{ $actions }}</div>@endisset
</header>
