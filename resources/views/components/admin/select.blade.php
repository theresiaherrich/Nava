@props(['name', 'label', 'options' => [], 'value' => null])
{{-- Dropdown filter "Label: Nilai" (GET); berganti nilai langsung mengirim form induknya. --}}
<label class="ad-select">
    <span>{{ $label }}:</span>
    <select name="{{ $name }}" onchange="this.form.requestSubmit()" aria-label="{{ $label }}">
        @foreach ($options as $key => $teks)
            <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $teks }}</option>
        @endforeach
    </select>
    <x-ui.icon name="chevron-down" :size="12" />
</label>
