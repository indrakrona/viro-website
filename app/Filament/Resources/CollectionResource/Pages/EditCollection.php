<?php

namespace App\Filament\Resources\CollectionResource\Pages;

use App\Filament\Resources\CollectionResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class EditCollection extends EditRecord
{
    use EditRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = CollectionResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\Action::make('view')->label('View on site')->icon('heroicon-o-arrow-top-right-on-square')->url(fn () => method_exists($this->record, 'url') ? $this->record->url() : null, true)->color('gray'), Actions\LocaleSwitcher::make(), Actions\DeleteAction::make()];
    }
}
