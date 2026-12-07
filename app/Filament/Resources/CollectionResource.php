<?php

namespace App\Filament\Resources;

use App\Filament\Forms\SeoSection;
use App\Filament\Resources\CollectionResource\Pages;
use App\Models\Collection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CollectionResource extends Resource
{
    use Translatable;

    protected static ?string $model = Collection::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 3])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    Forms\Components\TextInput::make('tagline')->helperText('Big headline on the collection page. Wrap a word in *asterisks* for the italic accent.'),
                    Forms\Components\Textarea::make('description')->rows(3),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(2),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Collection')->schema([
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/shop/'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->helperText('Lifestyle photo for the banner and home tiles.'),
                    Forms\Components\Toggle::make('is_featured')->label('Show on home')->default(true),
                    Forms\Components\Toggle::make('is_active')->label('Visible')->default(true),
                ]),
            ]),
            SeoSection::make(['tagline', 'description'])->columnSpanFull(),
        ])->columns(4);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->label(''),
            Tables\Columns\TextColumn::make('name')->weight('bold')->searchable(),
            Tables\Columns\TextColumn::make('products_count')->counts('products')->label('Products'),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
        ])->actions([
            Tables\Actions\Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn ($record) => $record->url(), true)->color('gray'),
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListCollections::route('/'), 'create' => Pages\CreateCollection::route('/create'), 'edit' => Pages\EditCollection::route('/{record}/edit')];
    }
}
