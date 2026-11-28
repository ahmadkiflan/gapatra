<?php

namespace App\Filament\Resources\MemberRegistrations\Pages;

use App\Filament\Resources\MemberRegistrations\MemberRegistrationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberRegistration extends CreateRecord
{
    protected static string $resource = MemberRegistrationResource::class;
}
