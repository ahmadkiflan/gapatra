<?php

namespace App\Filament\Resources\Logos\Tables;

use App\Filament\Resources\Logos\LogoResource;
use App\Models\Logo;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class LogosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Logo')->disk('public'),
                TextColumn::make('placement')
                    ->label('Dipakai sebagai')
                    ->formatStateUsing(fn ($state) => Logo::PLACEMENTS[$state] ?? $state)
                    ->badge(),
                TextColumn::make('name')->label('Nama')->placeholder('—'),
                ToggleColumn::make('show_name')->label('Teks nama'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->defaultSort('id', 'desc')
            ->recordUrl(fn (Logo $record) => LogoResource::getUrl('edit', ['record' => $record]));
    }
}
