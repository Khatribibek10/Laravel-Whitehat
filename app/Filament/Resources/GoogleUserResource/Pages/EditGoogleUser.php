<?php

namespace App\Filament\Resources\GoogleUserResource\Pages;

use App\Filament\Resources\GoogleUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGoogleUser extends EditRecord
{
    protected static string $resource = GoogleUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
