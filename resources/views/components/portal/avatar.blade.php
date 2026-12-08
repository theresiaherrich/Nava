
@props([
    'src' => null,
    'initials' => '?',
])

<div
    {{ $attributes->class(['pt-avatar']) }}
    style="
        display: block;
        width: 130px;
        height: 164px;
        min-width: 130px;
        max-width: 130px;
        flex: 0 0 130px;
        overflow: hidden;
        border-radius: 12px;
        background: #f1f5f9;
    "
>
    @if (filled($src))
        <img
            src="{{ asset('storage/' . ltrim($src, '/')) }}"
            alt="Foto profil siswa"
            style="
                display: block;
                width: 130px;
                height: 164px;
                min-width: 130px;
                max-width: 130px;
                object-fit: cover;
                object-position: center;
            "
        >
    @else
        <span
            style="
                display: flex;
                width: 130px;
                height: 164px;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                font-weight: 700;
                color: #64748b;
            "
        >
            {{ $initials }}
        </span>
    @endif
</div>
