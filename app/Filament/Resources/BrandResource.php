<?php

namespace App\Filament\Resources;

use App\Filament\Forms\BlockBuilder;
use App\Filament\Forms\SeoSection;
use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BrandResource extends Resource
{
    use Translatable;

    protected static ?string $model = Brand::class;
    protected static ?string $navigationIcon = 'heroicon-o-swatch';
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make()->columnSpanFull()->persistTabInQueryString()->tabs([
                Forms\Components\Tabs\Tab::make('Identity')->icon('heroicon-o-identification')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('name')->required()->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, $set, $get, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->helperText('Brand pages live at /{slug}.'),
                        Forms\Components\Select::make('kind')->options(['master' => 'Master brand', 'portfolio' => 'Portfolio brand', 'experience' => 'Experience layer'])->default('portfolio')->required(),
                    ]),
                    Forms\Components\TextInput::make('tagline')->helperText('Shown as the hero headline. *Accent* supported.'),
                    Forms\Components\TextInput::make('role_line')->label('Role line')->placeholder('We make the materials.'),
                    Forms\Components\TextInput::make('audience')->label('Primary buyer')->placeholder('Architects & specifiers'),
                    Forms\Components\Textarea::make('intro')->rows(3)->helperText('Large statement under the hero.'),
                    Forms\Components\RichEditor::make('body')->label('Story'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(3)->helperText('One factual paragraph used in llms.txt, schema and “At a glance”.'),
                ]),
                Forms\Components\Tabs\Tab::make('Pillars & facts')->icon('heroicon-o-view-columns')->schema([
                    Forms\Components\Repeater::make('pillars')->schema([Forms\Components\TextInput::make('title'), Forms\Components\Textarea::make('text')->rows(2)])->columns(2)->collapsible()->maxItems(4),
                    Forms\Components\Repeater::make('facts')->label('Key facts')->schema([Forms\Components\TextInput::make('label'), Forms\Components\TextInput::make('value')])->columns(2)->collapsible(),
                ]),
                Forms\Components\Tabs\Tab::make('Look')->icon('heroicon-o-paint-brush')->schema([
                    Forms\Components\Grid::make(4)->schema([
                        Forms\Components\ColorPicker::make('color_primary'), Forms\Components\ColorPicker::make('color_secondary'),
                        Forms\Components\ColorPicker::make('color_accent'), Forms\Components\ColorPicker::make('color_ground')->label('Ecosystem slide ground'),
                    ]),
                    Forms\Components\TextInput::make('heading_font')->placeholder('Figtree'),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('logo')->collection('logo')->image()->helperText('Colour logo (SVG/PNG) for light grounds.'),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('logo_reversed')->collection('logo_reversed')->image()->helperText('Reversed logo for dark grounds.'),
                    ]),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->helperText('Hero photo (min. 2400px wide).'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('video')->collection('video')->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(204800)->helperText('Optional hero video loop (MP4, muted). Max 200 MB.'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->panelLayout('grid'),
                    Forms\Components\TextInput::make('video_url')->label('Film URL (YouTube / Vimeo)'),
                ]),
                Forms\Components\Tabs\Tab::make('Extra sections')->icon('heroicon-o-rectangle-stack')->schema([BlockBuilder::make('blocks')]),
                Forms\Components\Tabs\Tab::make('Call to action')->icon('heroicon-o-cursor-arrow-rays')->schema([
                    Forms\Components\Placeholder::make('cta_help')->hiddenLabel()->content('Buttons in the brand hero and the closing section. Leave empty to use “Start a project / Request a sample”. Use a full URL (e.g. https://viroliving.com/) to send visitors to another site.'),
                    Forms\Components\TextInput::make('cta_heading')->label('Closing heading')->helperText('*Accent* supported.'),
                    Forms\Components\Textarea::make('cta_text')->label('Closing text')->rows(2),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('cta_label')->label('Primary button'), Forms\Components\TextInput::make('cta_url')->label('Primary link'),
                        Forms\Components\TextInput::make('cta2_label')->label('Secondary button'), Forms\Components\TextInput::make('cta2_url')->label('Secondary link'),
                    ]),
                    Forms\Components\TextInput::make('products_heading')->label('Products section heading'),
                ]),
                Forms\Components\Tabs\Tab::make('Channels')->icon('heroicon-o-share')->schema([
                    Forms\Components\TextInput::make('shop_url')->label('Online shop URL')->url()->helperText('Shows a “Shop” button on the brand page.'),
                    Forms\Components\TextInput::make('website_url')->url(),
                    Forms\Components\Repeater::make('social')->schema([Forms\Components\TextInput::make('label'), Forms\Components\TextInput::make('url')->url()])->columns(2),
                    Forms\Components\Grid::make(2)->schema([Forms\Components\TextInput::make('sort')->numeric()->default(0), Forms\Components\Toggle::make('is_active')->default(true)->inline(false)]),
                ]),
            ]),
            SeoSection::make(['intro', 'body', 'blocks'], 'name')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort')->defaultSort('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')->collection('logo')->height(28),
            Tables\Columns\TextColumn::make('name')->searchable()->weight('bold'),
            Tables\Columns\TextColumn::make('kind')->badge(),
            Tables\Columns\TextColumn::make('role_line')->limit(40)->toggleable(),
            Tables\Columns\ColorColumn::make('color_primary')->label('Colour'),
            Tables\Columns\TextColumn::make('products_count')->counts('products')->label('Products'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListBrands::route('/'), 'create' => Pages\CreateBrand::route('/create'), 'edit' => Pages\EditBrand::route('/{record}/edit')];
    }
}
