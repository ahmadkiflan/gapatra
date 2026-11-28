@props(['eyebrow', 'title', 'color' => 'leaf', 'lead' => null, 'page' => null])
@php $banners = $page ? \App\Models\Banner::forPage($page) : collect(); @endphp
<section class="relative isolate overflow-hidden bg-ink text-white">
    @if ($banners->isNotEmpty())
        <x-banner-bg :banners="$banners" />
        <div class="absolute inset-0 bg-ink/35"></div>
        <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/55 to-ink/20"></div>
    @else
        <x-terrace class="text-leaf-300" :lines="12" />
        <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/40 to-transparent"></div>
    @endif
    <div class="wrap relative flex min-h-[48svh] flex-col justify-end pb-14 pt-32">
        <x-eyebrow :color="$color" data-reveal>{{ $eyebrow }}</x-eyebrow>
        <h1 class="h-page mt-6 max-w-5xl" data-reveal style="--d:80ms">{{ $title }}</h1>
        @if ($lead)
            <p class="mt-6 max-w-2xl text-lg text-white/70" data-reveal style="--d:160ms">{{ $lead }}</p>
        @endif
    </div>
</section>
<x-stripe />
