@extends('layouts.app')
@section('title', 'Struktur Organisasi — '.config('gapatra.short'))

@section('content')
<x-page-hero page="structure" eyebrow="Struktur Organisasi" title="Kepengurusan GAPATRA." color="leaf"
    lead="Masa bakti kepengurusan lima tahun, berjenjang dari pusat hingga desa/kelurahan." />

{{-- TINGKATAN --}}
<section id="tingkatan" class="scroll-mt-[72px] bg-paper py-24 lg:py-32">
    <div class="wrap">
        <x-eyebrow color="flag" data-reveal>Tingkatan</x-eyebrow>
        <h2 class="h-section mt-6 max-w-3xl" data-reveal style="--d:80ms">Lima tingkat kepengurusan.</h2>
        <div class="mt-16 grid gap-px bg-line sm:grid-cols-2 lg:grid-cols-5">
            @foreach (config('gapatra.tingkat') as [$abbr, $name, $area])
                <div @class([
                    'group flex min-h-[16rem] flex-col justify-between p-7 transition',
                    'bg-ink text-white' => $loop->first,
                    'bg-surface hover:bg-leaf hover:text-white' => ! $loop->first,
                ]) data-reveal style="--d:{{ $loop->index * 70 }}ms">
                    <span class="mono {{ $loop->first ? 'text-white/50' : 'text-mute group-hover:text-white/50' }}">{{ sprintf('%02d', $loop->iteration) }}</span>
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

{{-- BIDANG --}}
<section id="bidang" class="scroll-mt-[72px] bg-ink py-24 text-white lg:py-32">
    <div class="wrap grid gap-16 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <x-eyebrow color="gold" data-reveal>Bidang Kerja</x-eyebrow>
            <h2 class="h-section mt-6" data-reveal style="--d:80ms">Sepuluh bidang pengurus pusat.</h2>
            <p class="mt-6 max-w-md text-white/60" data-reveal>Didukung Dewan Pembina, Dewan Penasehat, Dewan Pakar, dan Dewan Pengurus Harian (Ketua, Sekretaris, Bendahara beserta wakil).</p>
        </div>
        <ol class="lg:col-span-7">
            @foreach (config('gapatra.bidang') as $b)
                <li class="grid grid-cols-[3rem_1fr] gap-4 border-t border-white/15 py-5 last:border-b" data-reveal>
                    <span class="mono pt-1 text-white/40">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <p class="text-lg font-medium">Bidang {{ $b }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- PENGURUS --}}
<section id="pengurus" class="scroll-mt-[72px] bg-paper py-24 lg:py-32">
    <div class="wrap">
        <x-eyebrow color="leaf" data-reveal>Pengurus</x-eyebrow>
        <h2 class="h-section mt-6 max-w-3xl" data-reveal style="--d:80ms">Mereka yang menggerakkan.</h2>

        @forelse ($members as $level => $list)
            <h3 class="mono mt-16 text-mute">{{ $level }}</h3>
            <div class="mt-6 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($list as $m)
                    <div data-reveal>
                        <div class="aspect-[4/5] overflow-hidden bg-ink">
                            @if ($m->photo)
                                <img src="{{ asset('storage/'.$m->photo) }}" alt="{{ $m->name }}" loading="lazy" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-7xl font-extrabold tracking-tighter text-white/20">
                                    {{ mb_strtoupper(\Illuminate\Support\Str::of($m->name)->explode(' ')->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) }}
                                </div>
                            @endif
                        </div>
                        <p class="mt-4 text-lg font-bold tracking-tight">{{ $m->name }}</p>
                        <p class="text-mute">{{ $m->position }}</p>
                        @if ($m->division)
                            <p class="mono mt-1 text-mute/80">{{ $m->division }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @empty
            <p class="mt-14 border border-dashed border-line p-10 text-center text-mute">Susunan pengurus akan segera diumumkan.</p>
        @endforelse
    </div>
</section>
@endsection
