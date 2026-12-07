<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'todo' => Tab::make('To do')->modifyQueryUsing(fn ($q) => $q->whereIn('status', ['pending', 'paid', 'processing'])),
            'shipped' => Tab::make('Shipped')->modifyQueryUsing(fn ($q) => $q->where('status', 'shipped')),
            'done' => Tab::make('Completed')->modifyQueryUsing(fn ($q) => $q->where('status', 'completed')),
        ];
    }
}
