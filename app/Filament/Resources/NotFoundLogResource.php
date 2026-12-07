<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotFoundLogResource\Pages;
use App\Models\NotFoundLog;
use App\Models\Redirect;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NotFoundLogResource extends Resource
{
    protected static ?string $model = NotFoundLog::class;
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationGroup = 'SEO';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = '404 monitor';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = NotFoundLog::where('is_resolved', false)->count();
        return $n ? (string) $n : null;
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('hits', 'desc')->columns([
            Tables\Columns\TextColumn::make('path')->searchable()->fontFamily('mono')->wrap(),
            Tables\Columns\TextColumn::make('hits')->sortable()->badge(),
            Tables\Columns\TextColumn::make('referer')->limit(40)->toggleable(),
            Tables\Columns\TextColumn::make('last_seen_at')->since()->sortable(),
            Tables\Columns\IconColumn::make('is_resolved')->boolean(),
        ])->filters([Tables\Filters\TernaryFilter::make('is_resolved')->default(false)])
            ->actions([
                Tables\Actions\Action::make('redirect')->label('Create redirect')->icon('heroicon-o-arrow-uturn-right')
                    ->form([Forms\Components\TextInput::make('to_url')->label('Redirect to')->required()->placeholder('/projects'), Forms\Components\Select::make('status_code')->options([301 => '301', 302 => '302', 410 => '410 (gone)'])->default(301)])
                    ->action(function (NotFoundLog $record, array $data) {
                        Redirect::updateOrCreate(['from_path' => $record->path], ['to_url' => $data['to_url'], 'status_code' => $data['status_code'], 'is_active' => true]);
                        $record->update(['is_resolved' => true]);
                        Notification::make()->title('Redirect created')->success()->send();
                    }),
                Tables\Actions\Action::make('resolve')->label('Ignore')->icon('heroicon-o-check')->color('gray')->action(fn (NotFoundLog $record) => $record->update(['is_resolved' => true])),
            ])->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListNotFoundLogs::route('/')];
    }
}
