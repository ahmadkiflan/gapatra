@extends('layouts.app')
@section('title', 'Tentang — '.config('gapatra.short'))

@section('content')
<x-page-hero page="about" eyebrow="Tentang" title="Tentang GAPATRA." color="gold"
    lead="Organisasi kemasyarakatan yang bersifat sosial, mandiri, terbuka, dan gotong royong — berasaskan Pancasila dan berlandaskan UUD 1945." />

{{-- PROFIL --}}
<section id="profil" class="scroll-mt-[72px] bg-paper py-24 lg:py-32">
    <div class="wrap grid gap-16 lg:grid-cols-12">
        <div class="lg:col-span-6">
            <x-eyebrow color="leaf" data-reveal>Profil</x-eyebrow>
            <h2 class="h-section mt-6" data-reveal style="--d:80ms">Wadah perjuangan petani Indonesia.</h2>
        </div>
        <div class="space-y-6 text-lg text-fg/80 lg:col-span-5 lg:col-start-8" data-reveal>
            <p>Petani memiliki peran strategis dalam menjaga ketahanan pangan, menggerakkan perekonomian rakyat, dan mendukung pembangunan nasional. Kesejahteraan petani perlu diperjuangkan melalui pemberdayaan, peningkatan kapasitas sumber daya manusia, penguatan ekonomi kerakyatan, pemanfaatan teknologi, dan kemitraan yang berkelanjutan.</p>
            <p>Atas dasar semangat persatuan, gotong royong, nasionalisme, dan pengabdian kepada masyarakat, GAPATRA dibentuk sebagai wadah perjuangan dan pemberdayaan petani serta masyarakat pedesaan.</p>
            <dl class="grid grid-cols-2 gap-px bg-line pt-px">
                @foreach ([['Berdiri', config('gapatra.founded')], ['Kedudukan', 'Wilayah NKRI, berpusat di Jakarta'], ['Asas', 'Pancasila'], ['Landasan', 'UUD 1945']] as [$k, $v])
                    <div class="bg-paper py-5 pr-4">
                        <dt class="mono text-mute">{{ $k }}</dt>
                        <dd class="mt-2 font-semibold">{{ $v }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

{{-- VISI & MISI --}}
<section id="visi-misi" class="scroll-mt-[72px] bg-ink py-24 text-white lg:py-32">
    <div class="wrap">
        <x-eyebrow color="gold" data-reveal>Visi</x-eyebrow>
        <p class="mt-8 max-w-6xl text-[1.9rem] font-bold leading-[1.1] tracking-tight md:text-5xl lg:text-6xl" data-reveal style="--d:80ms">“{{ config('gapatra.visi') }}”</p>

        <x-eyebrow color="flag" class="mt-24" data-reveal>Misi</x-eyebrow>
        <ol class="mt-10 grid gap-x-16 md:grid-cols-2">
            @foreach (config('gapatra.misi') as [$title, $desc])
                <li class="grid grid-cols-[3rem_1fr] gap-4 border-t border-white/15 py-7" data-reveal>
                    <span class="mono pt-1.5 text-white/40">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div>
                        <h3 class="text-xl md:text-2xl">{{ $title }}</h3>
                        <p class="mt-2 text-white/60">{{ $desc }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- FILOSOFI LOGO --}}
<section id="filosofi-logo" class="scroll-mt-[72px] bg-paper py-24 lg:py-32">
    <div class="wrap grid gap-16 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-28">
                <x-eyebrow color="leaf" data-reveal>Filosofi Logo</x-eyebrow>
                <h2 class="h-section mt-6" data-reveal style="--d:80ms">Makna di balik logo.</h2>
                @php $siteLogo = \App\Models\Logo::main(); @endphp
                <img src="{{ $siteLogo?->url ?: asset('images/logo.svg') }}" alt="Logo GAPATRA" class="mt-10 h-40 w-auto max-w-full object-contain" data-reveal>
            </div>
        </div>
        <ol class="lg:col-span-7">
            @foreach (config('gapatra.filosofi_logo') as [$title, $desc])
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
    <div class="wrap mt-24">
        <div class="bg-ink p-8 text-white md:p-14" data-reveal>
            <p class="mono text-gold">Makna keseluruhan</p>
            <p class="mt-6 max-w-5xl text-2xl font-semibold leading-snug tracking-tight md:text-4xl">{{ config('gapatra.makna_logo') }}</p>
            <p class="mt-10 text-lg font-bold italic text-white/80">{{ config('gapatra.tagline') }}!</p>
        </div>
    </div>
</section>

{{-- KEGIATAN & PRINSIP --}}
<section id="kegiatan" class="scroll-mt-[72px] bg-ink py-24 text-white lg:py-32">
    <div class="wrap grid gap-16 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <x-eyebrow color="gold" data-reveal>Kegiatan</x-eyebrow>
            <h2 class="h-section mt-6" data-reveal style="--d:80ms">Apa yang kami kerjakan.</h2>
            <p class="mono mt-14 text-white/40" data-reveal>Prinsip organisasi</p>
            <div class="mt-5 flex flex-wrap gap-2" data-reveal>
                @foreach (config('gapatra.prinsip') as $p)
                    <span class="rounded-full border border-white/20 px-4 py-2 text-sm text-white/80">{{ $p }}</span>
                @endforeach
            </div>
        </div>
        <ol class="lg:col-span-7">
            @foreach (config('gapatra.kegiatan') as $k)
                <li class="grid grid-cols-[3rem_1fr] gap-4 border-t border-white/15 py-6 last:border-b" data-reveal>
                    <span class="mono pt-1 text-white/40">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <p class="text-lg">{{ $k }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endsection
