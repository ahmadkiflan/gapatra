@extends('layouts.app')
@section('title', 'Program Unggulan — '.config('gapatra.short'))

@section('content')
<x-page-hero page="programs" eyebrow="Program Unggulan" title="Program yang menggerakkan petani." color="flag"
    lead="Setiap program memiliki tujuan, penanggung jawab, jadwal, anggaran, sasaran penerima manfaat, dan indikator keberhasilan yang dapat dievaluasi." />

<section class="bg-paper py-16 lg:py-24">
    <div class="wrap">
        @forelse ($programs as $p)
            <article id="{{ $p->slug }}" class="grid scroll-mt-24 gap-8 border-t border-line py-14 lg:grid-cols-12 lg:py-20" data-reveal>
                <div class="lg:col-span-5">
                    <p class="mono text-mute">Program {{ sprintf('%02d', $loop->iteration) }}</p>
                    <h2 class="mt-4 text-4xl md:text-6xl">{{ $p->name }}</h2>
                    <p class="mt-4 text-lg font-semibold text-accent">{{ $p->subtitle }}</p>
                </div>
                <div class="lg:col-span-6 lg:col-start-7">
                    <p class="text-lg leading-relaxed text-fg/80">{{ $p->description }}</p>
                    @if ($p->target)
                        <div class="mt-8 border-l-4 border-gold bg-surface p-6">
                            <p class="mono text-mute">Target</p>
                            <p class="mt-2 text-lg font-medium">{{ $p->target }}</p>
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <p class="border border-dashed border-line p-10 text-center text-mute">Program belum tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
