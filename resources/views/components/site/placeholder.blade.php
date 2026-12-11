{{-- Shown where a picture is missing: the first letters of the name on a soft gradient. --}}
@props(['text'])

@php
    $hue = crc32($text) % 360;
@endphp

<div class="flex size-full items-center justify-center text-4xl font-semibold text-white/90"
     style="background: linear-gradient(135deg, hsl({{ $hue }} 45% 55%), hsl({{ ($hue + 40) % 360 }} 50% 40%))"
     aria-hidden="true">
    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(\Illuminate\Support\Str::of($text)->explode(' ')->map(fn ($w) => \Illuminate\Support\Str::substr($w, 0, 1))->join(''), 0, 2)) }}
</div>
