@extends('layouts.app')
@section('title', 'Pendaftaran Anggota — '.config('gapatra.short'))

@section('content')
<x-page-hero page="join" eyebrow="Keanggotaan" title="Gabung bersama GAPATRA." color="flag"
    lead="Keanggotaan terbuka bagi warga negara Indonesia yang menyetujui visi, misi, AD/ART, dan tujuan GAPATRA." />

<section class="bg-paper py-16 lg:py-24">
    <div class="wrap grid gap-14 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <p class="mono text-mute">Persyaratan</p>
            <ol class="mt-6">
                @foreach (['Warga Negara Indonesia', 'Menyetujui visi, misi, AD/ART, dan tujuan GAPATRA', 'Bersedia berpartisipasi dalam kegiatan organisasi', 'Mendaftar sesuai prosedur'] as $item)
                    <li class="grid grid-cols-[2.5rem_1fr] gap-3 border-t border-line py-4 last:border-b">
                        <span class="mono pt-1 text-mute">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="font-medium">{{ $item }}</span>
                    </li>
                @endforeach
            </ol>
            <p class="mt-8 text-sm text-mute">Data Anda hanya digunakan untuk administrasi keanggotaan dan tidak dibagikan kepada pihak di luar kepentingan organisasi.</p>
        </div>
        <div class="border border-line bg-surface p-6 md:p-10 lg:col-span-8">
            <livewire:member-registration-form />
        </div>
    </div>
</section>
@endsection
