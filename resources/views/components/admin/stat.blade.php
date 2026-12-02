@props(['label', 'value', 'suffix' => null, 'hint' => null, 'warn' => false, 'bar' => null, 'barTone' => null])
<section class="ad-card ad-stat">
    <p class="ad-stat__label">{{ $label }}</p>
    <p @class(['ad-stat__value', 'is-warn' => $warn])>{{ $value }}@if ($suffix)<small>{{ $suffix }}</small>@endif</p>
    @if ($bar !== null)
        <span class="ad-bar" style="margin-top:8px"><span @class([$barTone ? 'is-'.$barTone : null]) style="width: {{ max(0, min(100, $bar)) }}%"></span></span>
    @endif
    @if ($hint)<p class="ad-stat__hint">{!! $hint !!}</p>@endif
    {{ $slot }}
</section>
