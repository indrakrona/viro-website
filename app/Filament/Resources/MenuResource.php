<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;
    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('location')->options(['header' => 'Header (main navigation)', 'footer' => 'Footer — company column', 'footer_legal' => 'Footer — legal links'])->required()->unique(ignoreRecord: true),
            Forms\Components\Repeater::make('items')->columnSpanFull()->reorderable()->collapsible()->itemLabel(fn ($state) => $state['label']['en'] ?? null)->schema([
                Forms\Components\TextInput::make('label.en')->label('Label (EN)')->required(),
                Forms\Components\TextInput::make('label.id')->label('Label (ID)'),
                Forms\Components\TextInput::make('url')->label('Link')->required()->helperText('Site path (e.g. projects, virobuild) or full URL. Language prefix is added automatically.'),
            ])->columns(3),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->weight('bold'),
            Tables\Columns\TextColumn::make('location')->badge(),
            Tables\Columns\TextColumn::make('items')->label('Items')->formatStateUsing(fn ($record) => count($record->items ?? [])),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMenus::route('/'), 'create' => Pages\CreateMenu::route('/create'), 'edit' => Pages\EditMenu::route('/{record}/edit')];
    }
}
