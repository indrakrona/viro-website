<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class EditProduct extends EditRecord
{
    use EditRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\Action::make('view')->label('View on site')->icon('heroicon-o-arrow-top-right-on-square')->url(fn () => method_exists($this->record, 'url') ? $this->record->url() : null, true)->color('gray'), Actions\LocaleSwitcher::make(), Actions\DeleteAction::make()];
    }
}
