<?php

namespace App\Filament\Resources\VenueResource\Pages;

use App\Filament\Resources\VenueResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListVenues extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = VenueResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make(), Actions\CreateAction::make()];
    }
}
