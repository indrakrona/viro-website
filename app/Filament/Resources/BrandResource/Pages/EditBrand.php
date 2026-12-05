<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;
use App\Filament\Concerns\SavesSeo;

class EditBrand extends EditRecord
{
    use EditRecord\Concerns\Translatable, SavesSeo;

    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\Action::make('view')->label('View on site')->icon('heroicon-o-arrow-top-right-on-square')->url(fn () => method_exists($this->record, 'url') ? $this->record->url() : null, true)->color('gray'), Actions\LocaleSwitcher::make(), Actions\DeleteAction::make()];
    }
}
