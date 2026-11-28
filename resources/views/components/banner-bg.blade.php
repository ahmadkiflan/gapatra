{{-- Latar gambar dinamis dari admin. Satu gambar: statis. Lebih dari satu: bergantian (crossfade). --}}
@props(['banners'])
@php $count = $banners->count(); @endphp
@if ($count > 0)
    <div aria-hidden="true" class="absolute inset-0 -z-10"
         @if ($count > 1)
             x-data="{ i: 0 }"
             x-init="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { setInterval(() => { i = (i + 1) % {{ $count }} }, 6500) }"
         @endif>
        @foreach ($banners as $b)
            <img src="{{ $b->url }}" alt=""
                 @if (! $loop->first) loading="lazy" @endif
                 class="absolute inset-0 h-full w-full object-cover transition-opacity duration-1000"
                 style="opacity: {{ $loop->first ? 1 : 0 }}"
                 @if ($count > 1) :style="{ opacity: i === {{ $loop->index }} ? 1 : 0 }" @endif>
        @endforeach
    </div>
@endif
