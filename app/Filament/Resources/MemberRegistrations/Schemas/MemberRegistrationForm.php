<?php

namespace App\Filament\Resources\MemberRegistrations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MemberRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('province')
                    ->required(),
                TextInput::make('regency')
                    ->required(),
                TextInput::make('district'),
                TextInput::make('village'),
                TextInput::make('occupation'),
                TextInput::make('farm_type'),
                Textarea::make('motivation')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                DateTimePicker::make('consent_at')
                    ->required(),
            ]);
    }
}
