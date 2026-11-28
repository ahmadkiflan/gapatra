<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Models\SocialLink;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('platform')
                ->label('Platform')
                ->options(SocialLink::PLATFORMS)
                ->required()
                ->native(false),

            TextInput::make('label')
                ->label('Teks yang tampil (opsional)')
                ->maxLength(80)
                ->placeholder('mis. @gapatra.id')
                ->helperText('Kosongkan untuk memakai nama platform.'),

            TextInput::make('url')
                ->label('Alamat tautan (URL)')
                ->required()
                ->url()
                ->maxLength(255)
                ->rules(['starts_with:https://,http://'])
                ->placeholder('https://instagram.com/akun-anda')
                ->helperText('Harus diawali https:// atau http://. WhatsApp: https://wa.me/62812xxxxxxx')
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu.'),

            Toggle::make('is_active')
                ->label('Tampilkan di website')
                ->default(true),
        ]);
    }
}
