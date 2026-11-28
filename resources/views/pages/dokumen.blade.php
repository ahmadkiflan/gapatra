@extends('layouts.app')
@section('title', 'Dokumen — '.config('gapatra.short'))

@section('content')
<x-page-hero page="documents" eyebrow="Transparansi" title="Dokumen organisasi." color="leaf"
    lead="Anggaran Dasar, Anggaran Rumah Tangga, dan dokumen publik lainnya." />

<section class="bg-paper py-16 lg:py-24">
    <div class="wrap">
        <ul class="border-t border-line">
            @forelse ($documents as $d)
                <li class="grid items-center gap-4 border-b border-line py-8 md:grid-cols-[4rem_1fr_auto]" data-reveal>
                    <span class="mono text-mute">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div>
                        <h2 class="text-2xl md:text-3xl">{{ $d->title }}</h2>
                        @if ($d->description)<p class="mt-1 text-mute">{{ $d->description }}</p>@endif
                    </div>
                    <a href="{{ route('documents.download', $d) }}" class="btn-outline">Unduh ↓</a>
                </li>
            @empty
                <li class="py-14 text-center text-mute">Belum ada dokumen yang dipublikasikan.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
