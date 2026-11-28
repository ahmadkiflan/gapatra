@extends('layouts.app')
@section('title', 'Berita — '.config('gapatra.short'))

@section('content')
<x-page-hero page="news" eyebrow="Berita" title="Kabar dari GAPATRA." color="gold" />

<section class="bg-surface py-16 lg:py-24">
    <div class="wrap">
        @php
            $items = $posts->getCollection();
            $featured = $posts->onFirstPage() ? $items->first() : null;
            $rest = $featured ? $items->slice(1) : $items;
        @endphp

        @if ($items->isEmpty())
            <p class="border border-dashed border-line p-10 text-center text-mute">Belum ada berita yang diterbitkan.</p>
        @endif

        @if ($featured)
            <a href="{{ route('news.show', $featured->slug) }}" class="group grid items-center gap-10 border-b border-line pb-16 lg:grid-cols-12" data-reveal>
                <div class="relative aspect-[4/3] overflow-hidden bg-ink lg:col-span-7">
                    @if ($featured->cover)
                        <img src="{{ asset('storage/'.$featured->cover) }}" alt="" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <x-terrace class="text-leaf-300" :lines="12" />
                    @endif
                </div>
                <div class="lg:col-span-5">
                    <p class="mono text-mute">Terbaru · {{ $featured->published_at->translatedFormat('d M Y') }}</p>
                    <h2 class="mt-4 text-4xl md:text-5xl">{{ $featured->title }}</h2>
                    @if ($featured->excerpt)<p class="mt-5 text-lg text-mute">{{ $featured->excerpt }}</p>@endif
                    <span class="mt-8 inline-block border-b-2 border-gold pb-0.5 font-semibold">Baca selengkapnya →</span>
                </div>
            </a>
        @endif

        @if ($rest->isNotEmpty())
            <div class="{{ $featured ? 'mt-16' : '' }} grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($rest as $post)
                    <x-post-card :post="$post" data-reveal />
                @endforeach
            </div>
        @endif

        <div class="mt-16">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
