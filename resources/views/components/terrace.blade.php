{{-- Motif garis sawah berundak (terasering), digambar dengan SVG murni --}}
@props(['lines' => 16])
@php
    $w = 1440;
    $h = 720;
    $paths = [];
    for ($i = 0; $i < $lines; $i++) {
        $base = 110 + $i * 38;
        $amp = 14 + ($i % 5) * 5;
        $phase = $i * 0.55;
        $pts = [];
        for ($x = 0; $x <= $w; $x += 30) {
            $y = $base + $amp * sin($x / 170 + $phase) + 10 * sin($x / 61 + $phase * 1.7);
            $pts[] = $x.','.round($y, 1);
        }
        $paths[] = 'M'.implode(' L', $pts);
    }
@endphp
<svg aria-hidden="true" viewBox="0 0 {{ $w }} {{ $h }}" preserveAspectRatio="xMidYMid slice" fill="none"
     {{ $attributes->class(['pointer-events-none absolute inset-0 h-full w-full']) }}>
    @foreach ($paths as $i => $d)
        <path d="{{ $d }}" stroke="currentColor" stroke-width="1.2" opacity="{{ round(0.1 + ($i / max($lines, 1)) * 0.22, 3) }}"/>
    @endforeach
</svg>
