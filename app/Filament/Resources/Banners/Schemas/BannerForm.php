<?php

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Banner;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Gambar banner')
                ->image()
                ->imageEditor()
                ->required()
                ->disk('public')
                ->directory('banners')
                ->visibility('public')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(5120)
                ->helperText('JPG/PNG/WebP, maksimal 5 MB. Pakai gambar landscape (mis. 16:9) lebar minimal 1920 px. Gambar digelapkan otomatis agar judul tetap terbaca.')
                ->columnSpanFull(),

            Select::make('page')
                ->label('Tampil di halaman')
                ->options(Banner::PAGES)
                ->default('home')
                ->required()
                ->native(false)
                ->helperText('Beranda boleh punya beberapa banner: akan bergantian otomatis. "Semua halaman" dipakai bila sebuah halaman belum punya banner sendiri.'),

            TextInput::make('title')
                ->label('Nama banner (hanya untuk admin)')
                ->maxLength(120),

            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu.'),

            Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
    }
}
