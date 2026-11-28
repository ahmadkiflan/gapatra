@extends('layouts.app')
@section('title', $post->title.' — '.config('gapatra.short'))
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->renderedBody()), 150))

@section('content')
<section class="relative isolate overflow-hidden bg-ink text-white">
    <x-terrace class="text-leaf-300" :lines="12" />
    <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/40 to-transparent"></div>
    <div class="wrap relative pb-14 pt-32">
        <a href="{{ route('news') }}" class="mono text-white/60 hover:text-gold">← Semua berita</a>
        <p class="mono mt-10 text-gold">{{ $post->published_at->translatedFormat('d F Y') }}</p>
        <h1 class="mt-5 max-w-5xl text-[clamp(2.4rem,6vw,5.5rem)] font-extrabold leading-[1]">{{ $post->title }}</h1>
        @if ($post->excerpt)
            <p class="mt-6 max-w-2xl text-lg text-white/70">{{ $post->excerpt }}</p>
        @endif
    </div>
</section>
<x-stripe />

<article class="bg-surface pb-24">
    @if ($post->cover)
        <div class="wrap">
            <img src="{{ asset('storage/'.$post->cover) }}" alt="" class="mx-auto w-full max-w-5xl object-cover md:-mt-12">
        </div>
    @endif
    <div class="mx-auto max-w-3xl px-5 pt-16">
        <div class="prose-gapatra">{!! $post->renderedBody() !!}</div>
        <div class="mt-16 border-t border-line pt-8">
            <a href="{{ route('news') }}" class="btn-outline">← Kembali ke berita</a>
        </div>
    </div>
</article>
@endsection
