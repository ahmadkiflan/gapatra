{{-- Daftar tautan sosial media dari admin. $links = koleksi SocialLink::listed() --}}
@props(['links', 'variant' => 'dark'])
@if ($links->isNotEmpty())
    <ul {{ $attributes->class(['flex flex-wrap gap-2']) }}>
        @foreach ($links as $s)
            <li>
                <a href="{{ $s->url }}" target="_blank" rel="noopener noreferrer me"
                   aria-label="{{ $s->displayLabel() }} (buka di tab baru)"
                   @class([
                       'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition',
                       'border-white/20 text-white/80 hover:border-gold hover:text-gold' => $variant === 'dark',
                       'border-fg/20 text-fg hover:bg-fg hover:text-paper' => $variant === 'light',
                   ])>
                    {{ $s->displayLabel() }}<span aria-hidden="true">↗</span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
