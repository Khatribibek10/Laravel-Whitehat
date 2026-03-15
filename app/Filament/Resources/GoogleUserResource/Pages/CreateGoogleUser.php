<?php

namespace App\Filament\Resources\GoogleUserResource\Pages;

use App\Filament\Resources\GoogleUserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGoogleUser extends CreateRecord
{
    protected static string $resource = GoogleUserResource::class;
}
