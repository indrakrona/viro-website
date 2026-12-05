<?php

namespace App\Filament\Resources\VenueResource\Pages;

use App\Filament\Resources\VenueResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class CreateVenue extends CreateRecord
{
    use CreateRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = VenueResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
