@extends('layouts.app')

@section('content')
    {{-- HERO --}}
    <section class="relative isolate overflow-hidden bg-ink text-white">
        @php $heroBanners = \App\Models\Banner::forPage('home'); @endphp
        @if ($heroBanners->isNotEmpty())
            <x-banner-bg :banners="$heroBanners" />
            <div class="absolute inset-0 bg-ink/30"></div>
        @elseif (file_exists(public_path('images/hero.jpg')))
            <img src="{{ asset('images/hero.jpg') }}" alt=""
                class="absolute inset-0 -z-10 h-full w-full object-cover opacity-60">
            <x-terrace class="text-leaf-300" :lines="18" />
        @else
            <x-terrace class="text-leaf-300" :lines="18" />
        @endif
        <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/55 to-ink/10"></div>

        <div class="wrap relative flex min-h-[calc(100svh-72px)] flex-col justify-end pb-14 pt-28 lg:pb-20">
            <x-eyebrow color="flag" data-reveal>Gerakan Prabowo Tani Sejahtera</x-eyebrow>
            <h1 class="display mt-6" data-reveal style="--d:80ms">
                Petani Kuat.<br>Pangan Berdaulat.<br><span class="text-gold">Rakyat Sejahtera.</span>
            </h1>
            <div class="mt-10 flex flex-wrap items-end justify-between gap-8" data-reveal style="--d:180ms">
                <div class="max-w-xl">
                    <p class="text-lg text-white/75">GAPATRA adalah wadah partisipasi, pemberdayaan, dan perjuangan aspirasi
                        petani serta masyarakat pedesaan untuk Indonesia yang maju, mandiri, dan sejahtera.</p>
                    <p class="mono mt-5 text-white/45">Berdiri {{ config('gapatra.founded') }} · Jakarta</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('join') }}" class="btn-light">Gabung sebagai anggota →</a>
                    <a href="{{ route('about') }}" class="btn-ghost">Kenali GAPATRA</a>
                </div>
            </div>
        </div>
    </section>
    <x-stripe />

    {{-- INFO --}}
    <section class="bg-leaf text-white">
        <div class="wrap grid grid-cols-2 lg:grid-cols-4">
            @foreach ([['Berdiri', config('gapatra.founded')], ['Asas', 'Pancasila & UUD 1945'], ['Sekretariat', 'Cakung, Jakarta Timur'], ['Kepengurusan', 'Pusat hingga Ranting Desa']] as [$label, $value])
                <div
                    class="border-t border-white/10 py-8 pr-4 first:border-t-0 lg:border-l lg:border-t-0 lg:pl-8 lg:first:border-l-0 lg:first:pl-0 [&:nth-child(2)]:border-t-0">
                    <p class="mono text-white/60">{{ $label }}</p>
                    <p class="mt-3 text-xl font-semibold tracking-tight md:text-2xl">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- MARQUEE --}}
    <section class="overflow-hidden bg-leaf-400 py-6 text-ink" aria-hidden="true">
        <div class="marquee-track">
            @for ($k = 0; $k < 2; $k++)
                <div class="flex shrink-0 items-center">
                    @foreach (['Petani Kuat', 'Pangan Berdaulat', 'Rakyat Sejahtera', 'GAPATRA', 'Berdiri 28 Oktober 2026'] as $t)
                        <span
                            class="whitespace-nowrap px-8 text-4xl font-extrabold uppercase tracking-tight md:text-6xl">{{ $t }}</span>
                        <span class="size-3 shrink-0 rounded-full bg-ink"></span>
                    @endforeach
                </div>
            @endfor
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="bg-paper py-24 lg:py-36">
        <div class="wrap grid gap-16 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <div class="lg:sticky lg:top-28">
                    <x-eyebrow color="leaf" data-reveal>Visi & Misi</x-eyebrow>
                    <h2 class="mt-8 text-[1.9rem] leading-[1.1] md:text-5xl" data-reveal style="--d:80ms">
                        {{ config('gapatra.visi') }}</h2>
                    <a href="{{ route('about') }}" class="btn-outline mt-10" data-reveal>Selengkapnya →</a>
                </div>
            </div>
            <ol class="lg:col-span-6">
                @foreach (config('gapatra.misi') as [$title, $desc])
                    <li class="grid grid-cols-[3rem_1fr] gap-4 border-t border-line py-7 last:border-b" data-reveal>
                        <span class="mono pt-1.5 text-mute">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <div>
                            <h3 class="text-xl md:text-2xl">{{ $title }}</h3>
                            <p class="mt-2 text-mute">{{ $desc }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- PROGRAM --}}
    <section class="bg-ink py-24 text-white lg:py-36">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div>
                    <x-eyebrow color="gold" data-reveal>Program Unggulan</x-eyebrow>
                    <h2 class="h-section mt-6 max-w-3xl" data-reveal style="--d:80ms">Tujuh program untuk petani sejahtera.
                    </h2>
                </div>
                <a href="{{ route('programs') }}" class="btn-ghost" data-reveal>Semua program →</a>
            </div>

            <ol class="mt-16 border-t border-white/15">
                @forelse ($programs as $p)
                    <li data-reveal>
                        <a href="{{ route('programs') }}#{{ $p->slug }}"
                            class="group grid items-center gap-x-8 gap-y-2 border-b border-white/15 py-8 transition hover:bg-white/[0.04] md:grid-cols-[5rem_1.1fr_1fr_3rem] md:px-4">
                            <span class="mono text-white/40">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="text-3xl font-bold tracking-tight md:text-4xl">{{ $p->name }}</span>
                            <span class="text-white/60">{{ $p->subtitle }}</span>
                            <span
                                class="hidden size-11 items-center justify-center rounded-full border border-white/20 transition group-hover:border-gold group-hover:bg-gold group-hover:text-ink md:inline-flex">→</span>
                        </a>
                    </li>
                @empty
                    <li class="py-10 text-white/50">Program akan segera ditampilkan.</li>
                @endforelse
            </ol>
        </div>
    </section>

    {{-- STRUKTUR --}}
    <section class="bg-paper py-24 lg:py-36">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div>
                    <x-eyebrow color="flag" data-reveal>Struktur Organisasi</x-eyebrow>
                    <h2 class="h-section mt-6 max-w-3xl" data-reveal style="--d:80ms">Dari pusat hingga ke desa.</h2>
                </div>
                <a href="{{ route('structure') }}" class="btn-outline" data-reveal>Lihat struktur →</a>
            </div>

            <div class="mt-16 grid gap-px bg-line sm:grid-cols-2 lg:grid-cols-5">
                @foreach (config('gapatra.tingkat') as [$abbr, $name, $area])
                    <div @class([
                        'group flex min-h-[18rem] flex-col justify-between p-7 transition',
                        'bg-ink text-white' => $loop->first,
                        'bg-surface hover:bg-leaf hover:text-white' => !$loop->first,
                    ]) data-reveal style="--d:{{ $loop->index * 70 }}ms">
                        <span
                            class="mono {{ $loop->first ? 'text-white/50' : 'text-mute group-hover:text-white/50' }}">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <div>
                            <p class="text-6xl font-extrabold tracking-tighter">{{ $abbr }}</p>
                            <p class="mt-3 font-semibold">{{ $name }}</p>
                            <p class="text-sm opacity-60">Tingkat {{ $area }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- BERITA --}}
    <section class="border-t border-line bg-surface py-24 lg:py-36">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div>
                    <x-eyebrow color="leaf" data-reveal>Berita</x-eyebrow>
                    <h2 class="h-section mt-6" data-reveal style="--d:80ms">Kabar terbaru.</h2>
                </div>
                <a href="{{ route('news') }}" class="btn-outline" data-reveal>Semua berita →</a>
            </div>

            @if ($posts->isNotEmpty())
                <div class="mt-16 grid gap-x-8 gap-y-14 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" data-reveal style="--d:{{ $loop->index * 90 }}ms" />
                    @endforeach
                </div>
            @else
                <p class="mt-16 border border-dashed border-line p-10 text-center text-mute">Belum ada berita yang
                    diterbitkan.</p>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative isolate overflow-hidden bg-leaf py-28 text-white lg:py-40">
        <x-terrace class="text-leaf-300" :lines="14" />
        <div class="absolute inset-0 bg-linear-to-b from-ink via-transparent to-ink"></div>
        <div class="wrap relative">
            <x-eyebrow color="gold" data-reveal>Bergabung</x-eyebrow>
            <h2 class="h-page mt-6 max-w-5xl" data-reveal style="--d:80ms">Mari bergerak bersama petani Indonesia.</h2>
            <p class="mt-8 max-w-xl text-lg text-white/70" data-reveal style="--d:140ms">Keanggotaan terbuka bagi warga
                negara Indonesia yang menyetujui AD/ART dan tujuan GAPATRA.</p>
            <div class="mt-10 flex flex-wrap gap-3" data-reveal style="--d:200ms">
                <a href="{{ route('join') }}" class="btn-light">Daftar sekarang →</a>
                <a href="{{ route('contact') }}" class="btn-ghost">Hubungi sekretariat</a>
            </div>
        </div>
    </section>
@endsection
