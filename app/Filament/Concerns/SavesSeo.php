<?php

namespace App\Filament\Concerns;

use App\Filament\Forms\SeoSection;

/** For Create/Edit pages of models with the HasSeo trait. */
trait SavesSeo
{
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($this->record) && $this->record) {
            $data['seo'] = SeoSection::load($this->record);
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['seo']);
        return $data;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['seo']);
        return $data;
    }

    protected function afterSave(): void
    {
        SeoSection::save($this->record->fresh(), $this->data['seo'] ?? []);
    }

    protected function afterCreate(): void
    {
        SeoSection::save($this->record->fresh(), $this->data['seo'] ?? []);
    }
}
