<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RedirectResource\Pages;
use App\Models\Redirect;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-uturn-right';
    protected static ?string $navigationGroup = 'SEO';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('from_path')->label('Old path')->required()->placeholder('/old-page')->helperText('Path only, e.g. /products/thatch-old. With “Regex” on: a pattern such as ^/blog/(.*)$'),
            Forms\Components\TextInput::make('to_url')->label('Redirect to')->required()->placeholder('/projects or https://…')->helperText('Regex redirects may use $1, $2…'),
            Forms\Components\Select::make('status_code')->options([301 => '301 — Moved permanently', 302 => '302 — Found (temporary)', 307 => '307 — Temporary redirect', 410 => '410 — Content deleted'])->default(301)->required(),
            Forms\Components\Toggle::make('is_regex')->label('Regex'),
            Forms\Components\Toggle::make('is_active')->default(true),
            Forms\Components\TextInput::make('note'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            Tables\Columns\TextColumn::make('from_path')->searchable()->fontFamily('mono'),
            Tables\Columns\TextColumn::make('to_url')->searchable()->fontFamily('mono')->limit(50),
            Tables\Columns\TextColumn::make('status_code')->badge(),
            Tables\Columns\TextColumn::make('hits')->sortable(),
            Tables\Columns\TextColumn::make('last_hit_at')->since()->sortable(),
            Tables\Columns\ToggleColumn::make('is_active'),
        ])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListRedirects::route('/'), 'create' => Pages\CreateRedirect::route('/create'), 'edit' => Pages\EditRedirect::route('/{record}/edit')];
    }
}
