<?php

namespace App\Filament\Resources;

use App\Filament\Forms\SeoSection;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    use Translatable;

    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/products/'),
                    ]),
                    Forms\Components\TextInput::make('tagline'),
                    Forms\Components\Textarea::make('excerpt')->rows(3)->helperText('Intro statement on the product page.'),
                    Forms\Components\RichEditor::make('body')->label('Description'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(3),
                ]),
                Forms\Components\Section::make('Specifications')->collapsible()->schema([
                    Forms\Components\Repeater::make('specs')->hiddenLabel()->schema([Forms\Components\TextInput::make('label'), Forms\Components\TextInput::make('value')])->columns(2)->reorderable()->collapsible()->itemLabel(fn ($state) => $state['label'] ?? null),
                ]),
                Forms\Components\Section::make('Why it performs')->collapsible()->schema([
                    Forms\Components\Repeater::make('features')->hiddenLabel()->schema([Forms\Components\TextInput::make('title'), Forms\Components\Textarea::make('text')->rows(2)])->columns(2)->collapsible()->itemLabel(fn ($state) => $state['title'] ?? null),
                    Forms\Components\Textarea::make('applications')->rows(2)->helperText('Comma-separated: roofs, umbrellas, cabanas, ceilings…'),
                ]),
                Forms\Components\Section::make('Media')->collapsible()->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor(),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->panelLayout('grid'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('datasheet')->collection('datasheet')->acceptedFileTypes(['application/pdf'])->helperText('PDF datasheet offered for download.'),
                    Forms\Components\TextInput::make('video_url')->label('Video URL'),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Organise')->schema([
                    Forms\Components\Select::make('brand_id')->relationship('brand', 'name')->required()->preload(),
                    Forms\Components\Select::make('product_category_id')->relationship('category', 'name')->preload()->createOptionForm([Forms\Components\TextInput::make('name')->required(), Forms\Components\TextInput::make('slug')->required()]),
                    Forms\Components\TextInput::make('sku'),
                    Forms\Components\TextInput::make('shop_url')->label('Buy online URL')->url()->helperText('If set, the product page shows “Shop” instead of “Request a sample”.'),
                    Forms\Components\Repeater::make('finishes')->schema([Forms\Components\TextInput::make('name'), Forms\Components\ColorPicker::make('hex')])->columns(2)->collapsed()->itemLabel(fn ($state) => $state['name'] ?? null),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('sort')->numeric()->default(0),
                ]),
            ]),
            SeoSection::make(['excerpt', 'body'], 'name', 'products/')->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort')->defaultSort('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square(),
            Tables\Columns\TextColumn::make('name')->searchable()->weight('bold')->description(fn ($record) => $record->tagline),
            Tables\Columns\TextColumn::make('brand.name')->badge(),
            Tables\Columns\TextColumn::make('projects_count')->counts('projects')->label('Projects'),
            Tables\Columns\IconColumn::make('is_featured')->boolean(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->filters([Tables\Filters\SelectFilter::make('brand')->relationship('brand', 'name')])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\ReplicateAction::make()->excludeAttributes(['slug'])->beforeReplicaSaved(fn ($replica) => $replica->slug = Str::slug($replica->name).'-copy')]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProducts::route('/'), 'create' => Pages\CreateProduct::route('/create'), 'edit' => Pages\EditProduct::route('/{record}/edit')];
    }
}
