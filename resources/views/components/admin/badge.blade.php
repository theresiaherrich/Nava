@props(['tone' => 'gray', 'lock' => false])
<span {{ $attributes->class(['ad-badge', 'is-'.$tone]) }}>@if ($lock)<x-ui.icon name="lock" :size="10" />@endif{{ $slot }}</span>
