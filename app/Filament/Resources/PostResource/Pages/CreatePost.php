<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class CreatePost extends CreateRecord
{
    use CreateRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
