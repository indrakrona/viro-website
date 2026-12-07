<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class CreatePage extends CreateRecord
{
    use CreateRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
