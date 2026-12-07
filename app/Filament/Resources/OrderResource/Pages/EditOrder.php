<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string { return 'Order '.$this->record->number; }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['payment_status'] ?? null) === 'paid' && ! $this->record->paid_at) {
            $data['paid_at'] = now();
        }
        if (($data['status'] ?? null) === 'shipped' && ! $this->record->shipped_at) {
            $data['shipped_at'] = now();
        }
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [Actions\Action::make('view')->label('Customer page')->icon('heroicon-o-arrow-top-right-on-square')->url(fn () => $this->record->url(), true)->color('gray')];
    }
}
