<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class CreateProject extends CreateRecord
{
    use CreateRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
