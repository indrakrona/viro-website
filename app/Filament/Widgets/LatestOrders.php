<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as Base;

class LatestOrders extends Base
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Latest orders';

    public function table(Table $table): Table
    {
        return $table->query(Order::query()->withCount('items')->latest()->limit(8))->paginated(false)->columns([
            Tables\Columns\TextColumn::make('number')->weight('bold'),
            Tables\Columns\TextColumn::make('created_at')->since(),
            Tables\Columns\TextColumn::make('customer_name')->description(fn ($record) => $record->city),
            Tables\Columns\TextColumn::make('items_count')->label('Items'),
            Tables\Columns\TextColumn::make('total')->formatStateUsing(fn ($state) => rupiah($state)),
            Tables\Columns\TextColumn::make('payment_status')->badge()->color(fn ($state) => $state === 'paid' ? 'success' : 'warning'),
            Tables\Columns\TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Order::STATUSES[$state] ?? $state),
        ])->recordUrl(fn ($record) => url("admin/orders/{$record->id}/edit"));
    }
}
