@props(['name' => 'q', 'placeholder' => 'Cari…', 'value' => null])
<label class="ad-search">
    <x-ui.icon name="search" :size="13" />
    <input type="search" name="{{ $name }}" value="{{ $value ?? request($name) }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
</label>
