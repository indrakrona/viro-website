<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriberResource\Pages;
use App\Models\Subscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriberResource extends Resource
{
    protected static ?string $model = Subscriber::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';
    protected static ?string $navigationGroup = 'Leads';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true), Forms\Components\Select::make('locale')->options(['en' => 'English', 'id' => 'Indonesian'])->default('en')]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            Tables\Columns\TextColumn::make('email')->searchable()->copyable(),
            Tables\Columns\TextColumn::make('locale')->badge(),
            Tables\Columns\TextColumn::make('created_at')->dateTime('j M Y')->sortable(),
        ])->headerActions([
            Tables\Actions\Action::make('csv')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')->action(fn () => response()->streamDownload(function () {
                $o = fopen('php://output', 'w');
                fputcsv($o, ['email', 'locale', 'subscribed_at']);
                Subscriber::orderBy('id')->each(fn ($s) => fputcsv($o, [$s->email, $s->locale, $s->created_at]));
                fclose($o);
            }, 'viro-subscribers.csv')),
        ])->actions([Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListSubscribers::route('/'), 'create' => Pages\CreateSubscriber::route('/create'), 'edit' => Pages\EditSubscriber::route('/{record}/edit')];
    }
}
