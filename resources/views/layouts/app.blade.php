@php
    // ---- Logo (dari admin; cadangan: logo bawaan) ----
    $logo = \App\Models\Logo::main();
    $logoUrl = $logo?->url ?: asset('images/logo.svg');
    $showName = $logo ? $logo->show_name : true;
    $faviconUrl = \App\Models\Logo::favicon()?->url ?: $logoUrl;

    // ---- Menu ----
    $nav = [
        ['Beranda', 'home'], ['Tentang', 'about'], ['Program', 'programs'],
        ['Struktur', 'structure'], ['Berita', 'news'], ['Dokumen', 'documents'], ['Kontak', 'contact'],
    ];

    $programs = \App\Models\Program::active()->get(['name', 'slug', 'subtitle']);

    $menu = [
        ['type' => 'link', 'label' => 'Beranda', 'route' => 'home', 'active' => ['home']],
        [
            'type' => 'group', 'key' => 'tentang', 'label' => 'Tentang', 'active' => ['about', 'structure'],
            'eyebrow' => 'Mengenal GAPATRA',
            'title' => 'Wadah perjuangan petani Indonesia.',
            'desc' => 'Profil, arah perjuangan, dan susunan kepengurusan dari pusat hingga desa.',
            'cta' => ['Tentang GAPATRA', route('about')],
            'items' => [
                ['Profil', 'Latar belakang dan identitas organisasi.', route('about').'#profil'],
                ['Visi & misi', 'Arah dan tujuh misi perjuangan.', route('about').'#visi-misi'],
                ['Filosofi logo', 'Makna setiap unsur pada logo.', route('about').'#filosofi-logo'],
                ['Kegiatan & prinsip', 'Apa yang kami kerjakan dan pegang teguh.', route('about').'#kegiatan'],
                ['Struktur organisasi', 'Lima tingkat kepengurusan.', route('structure').'#tingkatan'],
                ['Bidang & pengurus', 'Sepuluh bidang dan susunan pengurus.', route('structure').'#bidang'],
            ],
        ],
        [
            'type' => 'group', 'key' => 'program', 'label' => 'Program', 'active' => ['programs'],
            'eyebrow' => 'Program unggulan',
            'title' => 'Program yang menggerakkan petani.',
            'desc' => 'Dari pemberdayaan dan pangan hingga koperasi, digital, regenerasi, lingkungan, dan kemitraan.',
            'cta' => ['Semua program', route('programs')],
            'items' => $programs->map(fn ($p) => [$p->name, $p->subtitle, route('programs').'#'.$p->slug])->all(),
        ],
        [
            'type' => 'group', 'key' => 'informasi', 'label' => 'Informasi', 'active' => ['news', 'news.show', 'documents'],
            'eyebrow' => 'Pusat informasi',
            'title' => 'Kabar dan dokumen resmi.',
            'desc' => 'Ikuti perkembangan kegiatan dan unduh dokumen organisasi.',
            'cta' => ['Lihat berita', route('news')],
            'items' => [
                ['Berita & kegiatan', 'Kabar terbaru dari GAPATRA.', route('news')],
                ['Dokumen organisasi', 'Anggaran Dasar, Anggaran Rumah Tangga, dan lainnya.', route('documents')],
                ['Pendaftaran anggota', 'Bergabung sebagai anggota GAPATRA.', route('join')],
            ],
        ],
        ['type' => 'link', 'label' => 'Kontak', 'route' => 'contact', 'active' => ['contact']],
    ];

    // ---- Media sosial & WhatsApp ----
    $socials = \App\Models\SocialLink::listed();
    $waUrl = $socials->firstWhere('platform', 'whatsapp')?->url ?: 'https://wa.me/'.config('gapatra.whatsapp');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('gapatra.short').' — '.config('gapatra.tagline'))</title>
    <meta name="description" content="@yield('description', config('gapatra.name').' ('.config('gapatra.short').'). '.config('gapatra.tagline').'.')">
    <meta name="theme-color" content="#0d3024">
    <link rel="icon" href="{{ $faviconUrl }}">
    <script>
        document.documentElement.classList.add('js');
        // Tema: pilihan tersimpan > preferensi sistem. Dijalankan sebelum render agar tidak berkedip.
        (function () {
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (t !== 'dark' && t !== 'light') t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', t === 'dark');
        })();
        window.toggleTheme = function () {
            var dark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', dark);
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col">

<a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-ink">Lewati ke konten</a>

<div x-data="{ menu: null, mobile: false, sub: null }" @keydown.escape.window="menu = null; mobile = false">
    <header @mouseleave="menu = null" @click.outside="menu = null" class="sticky top-0 z-40 border-b border-white/10 bg-ink/90 text-white backdrop-blur-md">
        <div class="wrap flex h-[72px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="GAPATRA — Beranda">
                <img src="{{ $logoUrl }}" alt="" class="h-9 w-auto max-w-[9rem] object-contain">
                @if ($showName)
                    <span class="text-xl font-extrabold tracking-tight">GAPATRA<span class="text-gold">.</span></span>
                @endif
            </a>

            {{-- Navigasi desktop --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @foreach ($menu as $m)
                    @php $isActive = request()->routeIs(...$m['active']); @endphp
                    @if ($m['type'] === 'link')
                        <a href="{{ route($m['route']) }}" @mouseenter="menu = null" @class([
                            'rounded-full px-4 py-2.5 text-[0.95rem] font-medium transition',
                            'bg-white/10 text-white' => $isActive,
                            'text-white/60 hover:text-white' => ! $isActive,
                        ])>{{ $m['label'] }}</a>
                    @else
                        <button type="button"
                                @click="menu = menu === '{{ $m['key'] }}' ? null : '{{ $m['key'] }}'"
                                @mouseenter="if (window.matchMedia('(hover: hover)').matches) menu = '{{ $m['key'] }}'"
                                :aria-expanded="menu === '{{ $m['key'] }}'"
                                aria-haspopup="true" aria-controls="menu-{{ $m['key'] }}"
                                @class([
                                    'inline-flex items-center gap-1.5 rounded-full px-4 py-2.5 text-[0.95rem] font-medium transition',
                                    'bg-white/10 text-white' => $isActive,
                                    'text-white/60 hover:text-white' => ! $isActive,
                                ])>
                            {{ $m['label'] }}
                            <svg class="size-3.5 transition-transform duration-200" :class="menu === '{{ $m['key'] }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </button>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleTheme()" class="inline-flex size-11 items-center justify-center rounded-full border border-white/20 text-white/80 transition hover:border-gold hover:text-gold" aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
                    <svg class="size-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="hidden size-5 dark:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
                <a href="{{ route('join') }}" class="btn-light hidden py-2.5 lg:inline-flex">Gabung Anggota →</a>
                <button type="button" @click="mobile = true" class="inline-flex size-11 items-center justify-center rounded-full border border-white/20 lg:hidden" aria-label="Buka menu">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 8h16M4 16h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Panel dropdown desktop --}}
        @foreach ($menu as $m)
            @if ($m['type'] === 'group')
                <div id="menu-{{ $m['key'] }}" x-show="menu === '{{ $m['key'] }}'" x-cloak x-transition.opacity.duration.150ms
                     class="absolute inset-x-0 top-full hidden border-b border-line bg-paper text-fg shadow-2xl lg:block">
                    <div class="wrap grid gap-12 py-10 lg:grid-cols-12">
                        <div class="lg:col-span-4 lg:border-r lg:border-line lg:pr-10">
                            <p class="flex items-center gap-3 text-[0.95rem] font-medium"><span class="size-2.5 shrink-0 bg-leaf-400"></span>{{ $m['eyebrow'] }}</p>
                            <p class="mt-5 text-3xl font-bold leading-tight tracking-tight">{{ $m['title'] }}</p>
                            <p class="mt-3 text-mute">{{ $m['desc'] }}</p>
                            <a href="{{ $m['cta'][1] }}" @click="menu = null" class="btn-primary mt-7">{{ $m['cta'][0] }} →</a>
                        </div>
                        @if (count($m['items']) > 0)
                            <ul class="grid content-start gap-x-6 gap-y-1 sm:grid-cols-2 lg:col-span-8">
                                @foreach ($m['items'] as [$itemTitle, $itemDesc, $itemUrl])
                                    <li>
                                        <a href="{{ $itemUrl }}" @click="menu = null" class="group grid grid-cols-[2.25rem_1fr] gap-3 rounded-xl p-4 transition hover:bg-surface">
                                            <span class="mono pt-1 text-mute transition group-hover:text-accent">{{ sprintf('%02d', $loop->iteration) }}</span>
                                            <span>
                                                <span class="flex items-center justify-between gap-3 font-semibold">
                                                    {{ $itemTitle }}
                                                    <span aria-hidden="true" class="text-accent opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100">→</span>
                                                </span>
                                                @if ($itemDesc)
                                                    <span class="mt-1 block text-sm text-mute">{{ $itemDesc }}</span>
                                                @endif
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </header>

    {{-- Menu seluler --}}
    <div x-show="mobile" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col overflow-y-auto bg-ink px-5 pb-10 pt-5 text-white lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="flex items-center justify-between">
            <span class="flex items-center gap-2.5">
                <img src="{{ $logoUrl }}" alt="" class="h-9 w-auto max-w-[9rem] object-contain">
                @if ($showName)
                    <span class="text-xl font-extrabold tracking-tight">GAPATRA<span class="text-gold">.</span></span>
                @endif
            </span>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleTheme()" class="inline-flex size-11 items-center justify-center rounded-full border border-white/20 text-white/80" aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
                    <svg class="size-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="hidden size-5 dark:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
                <button type="button" @click="mobile = false" class="inline-flex size-11 items-center justify-center rounded-full border border-white/20" aria-label="Tutup menu">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>
        <nav class="mt-10 flex flex-col" aria-label="Navigasi seluler">
            @foreach ($menu as $m)
                @php $isActive = request()->routeIs(...$m['active']); @endphp
                @if ($m['type'] === 'link')
                    <a href="{{ route($m['route']) }}" @click="mobile = false" class="flex items-center justify-between border-b border-white/10 py-5 text-3xl font-bold tracking-tight {{ $isActive ? 'text-gold' : '' }}">
                        {{ $m['label'] }}<span class="text-xl text-white/40">→</span>
                    </a>
                @else
                    <div class="border-b border-white/10">
                        <button type="button" @click="sub = sub === '{{ $m['key'] }}' ? null : '{{ $m['key'] }}'" :aria-expanded="sub === '{{ $m['key'] }}'"
                                class="flex w-full items-center justify-between py-5 text-3xl font-bold tracking-tight {{ $isActive ? 'text-gold' : '' }}">
                            {{ $m['label'] }}
                            <svg class="size-5 text-white/40 transition-transform duration-200" :class="sub === '{{ $m['key'] }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <ul x-show="sub === '{{ $m['key'] }}'" x-cloak x-transition.opacity class="pb-5 pl-1">
                            @foreach ($m['items'] as [$itemTitle, $itemDesc, $itemUrl])
                                <li><a href="{{ $itemUrl }}" @click="mobile = false" class="block py-2.5 text-lg text-white/70 transition hover:text-gold">{{ $itemTitle }}</a></li>
                            @endforeach
                            <li><a href="{{ $m['cta'][1] }}" @click="mobile = false" class="block py-2.5 text-lg font-semibold text-gold">{{ $m['cta'][0] }} →</a></li>
                        </ul>
                    </div>
                @endif
            @endforeach
        </nav>
        <a href="{{ route('join') }}" class="btn-light mt-10 w-full">Gabung Anggota →</a>
    </div>
</div>

<main id="konten" class="flex-1">
    @yield('content')
</main>

{{-- Tombol WhatsApp --}}
<a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
   class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2.5 rounded-full bg-leaf px-5 py-3.5 text-sm font-semibold text-white shadow-xl ring-1 ring-white/20 transition hover:bg-leaf-400 hover:text-ink">
    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M4 20l1.4-4.2A8 8 0 1 1 8.2 18.6L4 20z"/></svg>
    WhatsApp
</a>

<footer class="overflow-hidden bg-ink text-white">
    <x-stripe />
    <div class="wrap grid gap-14 py-20 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-3" aria-label="GAPATRA — Beranda">
                <img src="{{ $logoUrl }}" alt="" class="h-12 w-auto max-w-[12rem] object-contain">
                @if ($showName)
                    <span class="text-2xl font-extrabold tracking-tight">GAPATRA<span class="text-gold">.</span></span>
                @endif
            </a>
            <p class="h-section max-w-xl">{{ config('gapatra.tagline') }}.</p>
            <p class="mt-6 max-w-md text-white/60">{{ config('gapatra.name') }} — wadah partisipasi, pemberdayaan, dan perjuangan aspirasi petani serta masyarakat pedesaan.</p>
            <a href="{{ route('join') }}" class="btn-light mt-8">Gabung sebagai anggota →</a>
        </div>
        <div class="lg:col-span-2">
            <p class="mono text-white/40">Jelajahi</p>
            <ul class="mt-5 space-y-3">
                @foreach ($nav as [$label, $r])
                    <li><a href="{{ route($r) }}" class="text-white/80 transition hover:text-gold">{{ $label }}</a></li>
                @endforeach
                <li><a href="{{ route('join') }}" class="text-white/80 transition hover:text-gold">Pendaftaran</a></li>
            </ul>
        </div>
        <address class="not-italic lg:col-span-4">
            <p class="mono text-white/40">Sekretariat</p>
            <p class="mt-5 text-white/80">{{ config('gapatra.contact.address') }}</p>
            <p class="mt-4 text-white/80">Telp. {{ implode(' / ', config('gapatra.contact.phones')) }}</p>
            <p class="mt-4"><a class="border-b border-gold pb-0.5 text-white/90 hover:text-gold" href="mailto:{{ config('gapatra.contact.email') }}">{{ config('gapatra.contact.email') }}</a></p>
            @if ($socials->isNotEmpty())
                <p class="mono mt-10 text-white/40">Ikuti kami</p>
                <x-social-links :links="$socials" variant="dark" class="mt-5" />
            @endif
        </address>
    </div>
    <div class="wrap" aria-hidden="true">
        <p class="select-none font-extrabold leading-[0.8] tracking-tighter text-white/[0.06]" style="font-size: clamp(4rem, 20vw, 18rem);">GAPATRA</p>
    </div>
    <div class="border-t border-white/10 py-6">
        <div class="wrap flex flex-wrap items-center justify-between gap-3 text-white/40">
            <p class="mono">© {{ date('Y') }} {{ config('gapatra.short') }}. Hak cipta dilindungi.</p>
            <p class="mono">Berdiri {{ config('gapatra.founded') }}</p>
        </div>
    </div>
</footer>

@livewireScripts
</body>
</html>
