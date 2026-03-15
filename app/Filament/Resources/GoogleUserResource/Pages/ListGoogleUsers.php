<?php

namespace App\Filament\Resources\GoogleUserResource\Pages;

use App\Filament\Resources\GoogleUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGoogleUsers extends ListRecords
{
    protected static string $resource = GoogleUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
