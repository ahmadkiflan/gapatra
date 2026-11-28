<?php

namespace App\Filament\Resources\Banners\Tables;

use App\Filament\Resources\Banners\BannerResource;
use App\Models\Banner;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Gambar')->disk('public'),
                TextColumn::make('page')
                    ->label('Halaman')
                    ->formatStateUsing(fn ($state) => Banner::PAGES[$state] ?? $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('title')->label('Nama')->searchable()->placeholder('—'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('page')->label('Halaman')->options(Banner::PAGES),
            ])
            ->defaultSort('page')
            ->recordUrl(fn (Banner $record) => BannerResource::getUrl('edit', ['record' => $record]));
    }
}
