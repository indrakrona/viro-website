<?php

namespace App\Filament\Resources\InquiryResource\Pages;

use App\Filament\Resources\InquiryResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;

class EditInquiry extends EditRecord
{
    protected static string $resource = InquiryResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);
        if (! $this->record->read_at) {
            $this->record->forceFill(['read_at' => now(), 'status' => $this->record->status === 'new' ? 'in_progress' : $this->record->status])->save();
        }
    }

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
