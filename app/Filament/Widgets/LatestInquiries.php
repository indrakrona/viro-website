<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as Base;

class LatestInquiries extends Base
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Latest enquiries';

    public function table(Table $table): Table
    {
        return $table->query(Inquiry::query()->latest()->limit(8))->paginated(false)->columns([
            Tables\Columns\TextColumn::make('created_at')->since(),
            Tables\Columns\TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => Inquiry::types()[$state] ?? $state),
            Tables\Columns\TextColumn::make('name')->weight('bold')->description(fn ($record) => $record->company),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])->recordUrl(fn ($record) => url("admin/inquiries/{$record->id}/edit"));
    }
}
