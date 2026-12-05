<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class CreateBrand extends CreateRecord
{
    use CreateRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
