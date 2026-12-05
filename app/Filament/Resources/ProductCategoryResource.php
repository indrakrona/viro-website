<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductCategoryResource\Pages;
use App\Models\ProductCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductCategoryResource extends Resource
{
    use Translatable;

    protected static ?string $model = ProductCategory::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationLabel = 'Product categories';

    public static function form(Form $form): Form
    {
        return $form->schema([Forms\Components\TextInput::make('name')->required(), Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true), Forms\Components\Textarea::make('description')->columnSpanFull(), Forms\Components\TextInput::make('sort')->numeric()->default(0)]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([Tables\Columns\TextColumn::make('name')->searchable(), Tables\Columns\TextColumn::make('slug'), Tables\Columns\TextColumn::make('products_count')->counts('products')])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProductCategories::route('/'), 'create' => Pages\CreateProductCategory::route('/create'), 'edit' => Pages\EditProductCategory::route('/{record}/edit')];
    }
}
