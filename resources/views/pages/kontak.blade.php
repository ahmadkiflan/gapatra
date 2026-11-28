@extends('layouts.app')
@section('title', 'Kontak — '.config('gapatra.short'))

@section('content')
@php
    // Isi halaman dirender sebelum layout, jadi variabel ini harus dihitung di sini.
    $socials = \App\Models\SocialLink::listed();
    $waUrl = $socials->firstWhere('platform', 'whatsapp')?->url ?: 'https://wa.me/'.config('gapatra.whatsapp');
@endphp
<x-page-hero page="contact" eyebrow="Kontak" title="Hubungi sekretariat." color="gold" />

<section class="bg-paper py-16 lg:py-24">
    <div class="wrap grid gap-14 lg:grid-cols-12">
        <address class="not-italic lg:col-span-4">
            @foreach ([
                ['Alamat', config('gapatra.contact.address')],
                ['Telepon', implode(' / ', config('gapatra.contact.phones'))],
                ['Email', config('gapatra.contact.email')],
            ] as [$k, $v])
                <div class="border-t border-line py-6 last:border-b">
                    <p class="mono text-mute">{{ $k }}</p>
                    <p class="mt-2 text-lg font-medium">{{ $v }}</p>
                </div>
            @endforeach
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary mt-8">Chat WhatsApp →</a>
            @if ($socials->isNotEmpty())
                <p class="mono mt-10 text-mute">Media sosial</p>
                <x-social-links :links="$socials" variant="light" class="mt-4" />
            @endif
        </address>
        <div class="border border-line bg-surface p-6 md:p-10 lg:col-span-8">
            <livewire:contact-form />
        </div>
    </div>
</section>
@endsection
