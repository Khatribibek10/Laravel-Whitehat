<?php

namespace App\Filament\Resources\ClientTestinomialResource\Pages;

use App\Filament\Resources\ClientTestinomialResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClientTestinomials extends ListRecords
{
    protected static string $resource = ClientTestinomialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
