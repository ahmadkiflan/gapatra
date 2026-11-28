<?php

namespace App\Filament\Resources\SocialLinks\Tables;

use App\Filament\Resources\SocialLinks\SocialLinkResource;
use App\Models\SocialLink;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SocialLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('platform')
                    ->label('Platform')
                    ->formatStateUsing(fn ($state) => SocialLink::PLATFORMS[$state] ?? $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('label')->label('Teks')->placeholder('—'),
                TextColumn::make('url')->label('Tautan')->limit(48),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->defaultSort('sort_order')
            ->recordUrl(fn (SocialLink $record) => SocialLinkResource::getUrl('edit', ['record' => $record]));
    }
}
