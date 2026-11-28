@props(['color' => 'leaf'])
@php
    $dot = ['leaf' => 'bg-leaf-400', 'gold' => 'bg-gold', 'flag' => 'bg-flag', 'ink' => 'bg-ink'][$color] ?? 'bg-leaf-400';
@endphp
<p {{ $attributes->class(['flex items-center gap-3 text-[0.95rem] font-medium']) }}>
    <span class="size-2.5 shrink-0 {{ $dot }}"></span>{{ $slot }}
</p>
