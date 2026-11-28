<?php

namespace App\Filament\Resources\BoardMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BoardMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        $levels = collect(config('gapatra.tingkat'))
            ->mapWithKeys(fn ($t) => [$t[0] => $t[0].' — '.$t[1]])
            ->all();

        $bidang = collect(config('gapatra.bidang'))
            ->mapWithKeys(fn ($b) => ['Bidang '.$b => 'Bidang '.$b])
            ->all();

        return $schema->components([
            FileUpload::make('photo')
                ->label('Foto')
                ->image()
                ->avatar()
                ->imageEditor()
                ->disk('public')
                ->directory('pengurus')
                ->visibility('public')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(3072)
                ->helperText('JPG/PNG/WebP, maksimal 3 MB. Foto dipotong persegi/bulat.')
                ->columnSpanFull(),

            TextInput::make('name')->label('Nama')->required()->maxLength(255),

            TextInput::make('position')
                ->label('Jabatan')
                ->required()
                ->maxLength(255)
                ->helperText('Contoh: Ketua Umum, Sekretaris Jenderal, Dewan Pembina, Ketua Bidang'),

            Select::make('level')
                ->label('Tingkat kepengurusan')
                ->options($levels)
                ->default('DPP')
                ->required()
                ->native(false),

            Select::make('division')
                ->label('Bidang (opsional)')
                ->options($bidang)
                ->searchable()
                ->native(false),

            Textarea::make('bio')->label('Profil singkat')->rows(3)->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Urutan tampil')
                ->numeric()
                ->default(0)
                ->helperText('Angka kecil tampil lebih dulu (1, 2, 3, ...).'),

            Toggle::make('is_active')->label('Tampilkan di website')->default(true),
        ]);
    }
}
