@props(['post'])
<a href="{{ route('news.show', $post->slug) }}" {{ $attributes->class(['group block']) }}>
    <div class="relative aspect-[4/3] overflow-hidden bg-ink">
        @if ($post->cover)
            <img src="{{ asset('storage/'.$post->cover) }}" alt="" loading="lazy"
                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
        @else
            <x-terrace class="text-leaf-300 transition duration-700 group-hover:scale-105" :lines="10" />
        @endif
    </div>
    <p class="mono mt-6 text-mute">Berita · {{ $post->published_at->translatedFormat('d M Y') }}</p>
    <h3 class="mt-3 text-2xl">{{ $post->title }}</h3>
    @if ($post->excerpt)
        <p class="mt-3 line-clamp-3 text-mute">{{ $post->excerpt }}</p>
    @endif
    <span class="mt-5 inline-block border-b-2 border-gold pb-0.5 text-sm font-semibold">Baca selengkapnya →</span>
</a>
