<?php

namespace App\Filament\Resources\MemberRegistrations;

use App\Filament\Resources\MemberRegistrations\Pages\CreateMemberRegistration;
use App\Filament\Resources\MemberRegistrations\Pages\EditMemberRegistration;
use App\Filament\Resources\MemberRegistrations\Pages\ListMemberRegistrations;
use App\Filament\Resources\MemberRegistrations\Schemas\MemberRegistrationForm;
use App\Filament\Resources\MemberRegistrations\Tables\MemberRegistrationsTable;
use App\Models\MemberRegistration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberRegistrationResource extends Resource
{
    protected static ?string $model = MemberRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MemberRegistrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberRegistrationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberRegistrations::route('/'),
            'create' => CreateMemberRegistration::route('/create'),
            'edit' => EditMemberRegistration::route('/{record}/edit'),
        ];
    }
}
