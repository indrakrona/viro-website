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
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        $rich = fn (string $n) => Forms\Components\RichEditor::make($n)->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h3', 'undo', 'redo']);
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 3])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('name')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    Forms\Components\TextInput::make('tagline')->helperText('One line under the name, e.g. “A low tray for bread, fruit and keys.”'),
                    $rich('description')->label('Description'),
                ]),
                Forms\Components\Section::make('Photos')->description('The first photo is the cover; the second shows on hover in the shop grid. Square photos work best (at least 1200 × 1200).')->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->required(),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->imageEditor()->panelLayout('grid'),
                ]),
                Forms\Components\Section::make('Details')->collapsible()->schema([
                    Forms\Components\Repeater::make('colours')->label('Colours')->helperText('Shoppers pick one of these when adding to the bag.')
                        ->schema([Forms\Components\TextInput::make('name.en')->label('Name (EN)')->required(), Forms\Components\TextInput::make('name.id')->label('Name (ID)'), Forms\Components\ColorPicker::make('hex')->default('#B98A58')])
                        ->columns(3)->reorderable()->collapsible()->defaultItems(0)->itemLabel(fn ($state) => $state['name']['en'] ?? null),
                    Forms\Components\Repeater::make('details')->label('Specifications (this language)')->schema([Forms\Components\TextInput::make('label'), Forms\Components\TextInput::make('value')])->columns(2)->reorderable()->defaultItems(0),
                    Forms\Components\Textarea::make('care')->rows(2)->helperText('Leave empty for the standard care text.'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(2),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Price & stock')->schema([
                    Forms\Components\TextInput::make('price')->label('Price (IDR)')->numeric()->required()->prefix('Rp')->minValue(0),
                    Forms\Components\TextInput::make('compare_at_price')->label('Compare-at price')->numeric()->prefix('Rp')->helperText('Shows as a sale when higher than the price.'),
                    Forms\Components\TextInput::make('stock')->numeric()->default(10)->minValue(0),
                    Forms\Components\Toggle::make('track_stock')->default(true)->helperText('Off = always available (made to order).'),
                    Forms\Components\TextInput::make('sku')->label('SKU')->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('weight_grams')->label('Weight (g)')->numeric()->default(500),
                ]),
                Forms\Components\Section::make('Shop')->schema([
                    Forms\Components\Select::make('collection_id')->relationship('collection', 'name')->required()->preload(),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('badge')->options(['new' => 'New', 'bestseller' => 'Bestseller', 'limited' => 'Limited'])->placeholder('None'),
                    Forms\Components\Toggle::make('is_featured')->label('Featured on home'),
                    Forms\Components\Toggle::make('is_active')->label('Visible in the shop')->default(true),
                    Forms\Components\TextInput::make('marketplace_url')->label('Tokopedia / Shopee link')->url(),
                ]),
            ]),
            SeoSection::make(['tagline', 'description'])->columnSpanFull(),
        ])->columns(4);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square()->label(''),
            Tables\Columns\TextColumn::make('name')->searchable()->weight('bold')->description(fn ($record) => $record->sku),
            Tables\Columns\TextColumn::make('collection.name')->badge()->color('success'),
            Tables\Columns\TextColumn::make('price')->formatStateUsing(fn ($state) => rupiah($state))->sortable(),
            Tables\Columns\TextInputColumn::make('stock')->type('number')->rules(['integer', 'min:0'])->width('90px'),
            Tables\Columns\ToggleColumn::make('is_featured')->label('Featured'),
            Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
            Tables\Columns\TextColumn::make('seo.scores')->label('SEO')->formatStateUsing(fn ($state, $record) => \App\Filament\Support\Score::dot($record))->html()->toggleable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('collection')->relationship('collection', 'name'),
            Tables\Filters\Filter::make('low')->label('Low stock (≤ 5)')->query(fn ($q) => $q->where('track_stock', true)->where('stock', '<=', 5)),
            Tables\Filters\TernaryFilter::make('is_active')->label('Visible'),
        ])->actions([
            Tables\Actions\Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn ($record) => $record->url(), true)->color('gray'),
            Tables\Actions\EditAction::make(),
            Tables\Actions\ReplicateAction::make()->excludeAttributes(['sku'])->beforeReplicaSaved(fn ($replica) => $replica->slug = $replica->slug.'-copy'),
        ])->bulkActions([
            Tables\Actions\BulkAction::make('hide')->label('Hide from shop')->icon('heroicon-o-eye-slash')->action(fn ($records) => $records->each->update(['is_active' => false])),
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Product::where('track_stock', true)->where('stock', '<=', 5)->where('is_active', true)->count();
        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeColor(): ?string { return 'warning'; }
    public static function getNavigationBadgeTooltip(): ?string { return 'Low stock'; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProducts::route('/'), 'create' => Pages\CreateProduct::route('/create'), 'edit' => Pages\EditProduct::route('/{record}/edit')];
    }
}
