<?php

namespace App\Filament\Resources\AssetResource\Pages;

use App\Filament\Resources\AssetResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;

class EditAsset extends EditRecord
{
    use EditRecord\Concerns\Translatable;

    protected static string $resource = AssetResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\LocaleSwitcher::make(), Actions\DeleteAction::make()];
    }
}
