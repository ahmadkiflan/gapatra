<?php

namespace App\Filament\Resources\Logos\Schemas;

use App\Models\Logo;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LogoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Gambar logo')
                ->image()
                ->imageEditor()
                ->required()
                ->disk('public')
                ->directory('logos')
                ->visibility('public')
                ->acceptedFileTypes(['image/png', 'image/webp', 'image/jpeg'])
                ->maxSize(2048)
                ->helperText('PNG/WebP berlatar transparan paling baik (header berlatar hijau gelap). Maksimal 2 MB. Format SVG tidak diterima demi keamanan.')
                ->columnSpanFull(),

            Select::make('placement')
                ->label('Dipakai sebagai')
                ->options(Logo::PLACEMENTS)
                ->default('main')
                ->required()
                ->native(false)
                ->helperText('Bila ada beberapa logo aktif pada penempatan yang sama, yang terbaru dipakai.'),

            TextInput::make('name')
                ->label('Nama (hanya untuk admin)')
                ->maxLength(120),

            Toggle::make('show_name')
                ->label('Tampilkan teks "GAPATRA." di samping logo')
                ->helperText('Matikan bila gambar logo Anda sudah memuat tulisan nama.')
                ->default(true),

            Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
    }
}
