<?php

namespace App\Filament\Resources;

use App\Filament\Forms\SeoSection;
use App\Filament\Resources\VenueResource\Pages;
use App\Models\Venue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class VenueResource extends Resource
{
    use Translatable;

    protected static ?string $model = Venue::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Venues (Experience)';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->helperText('Venue name without “by Viro”, e.g. Pavilion.')->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/experience/'),
                    ]),
                    Forms\Components\TextInput::make('tagline'),
                    Forms\Components\Textarea::make('excerpt')->rows(2),
                    Forms\Components\RichEditor::make('body'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(3),
                    Forms\Components\Textarea::make('opening_hours')->rows(3)->placeholder("Mon–Fri 09:00–17:00\nSat by appointment"),
                ]),
                Forms\Components\Section::make('Media')->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor(),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->panelLayout('grid'),
                ]),
            ]),
            Forms\Components\Section::make('Visit')->columnSpan(1)->schema([
                Forms\Components\Select::make('kind')->options(['pavilion' => 'Pavilion', 'avenue' => 'Avenue', 'space' => 'Space', 'vending' => 'Vending machine', 'popup' => 'Pop-up']),
                Forms\Components\Select::make('status')->options(['open' => 'Open', 'coming_soon' => 'Coming soon', 'temporary' => 'Temporary'])->default('open'),
                Forms\Components\TextInput::make('address'), Forms\Components\TextInput::make('city'), Forms\Components\TextInput::make('country'),
                Forms\Components\TextInput::make('phone'), Forms\Components\TextInput::make('email')->email(),
                Forms\Components\TextInput::make('map_url')->url()->label('Google Maps link'),
                Forms\Components\Grid::make(2)->schema([Forms\Components\TextInput::make('lat')->numeric(), Forms\Components\TextInput::make('lng')->numeric()]),
                Forms\Components\Select::make('brand_id')->relationship('brand', 'name')->label('Brand'),
                Forms\Components\Toggle::make('is_active')->default(true),
                Forms\Components\TextInput::make('sort')->numeric()->default(0),
            ]),
            SeoSection::make(['excerpt', 'body'], 'name', 'experience/')->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort')->defaultSort('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square(),
            Tables\Columns\TextColumn::make('name')->formatStateUsing(fn ($state) => $state.' by Viro')->weight('bold')->searchable(),
            Tables\Columns\TextColumn::make('city'),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => $state === 'open' ? 'success' : 'warning'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListVenues::route('/'), 'create' => Pages\CreateVenue::route('/create'), 'edit' => Pages\EditVenue::route('/{record}/edit')];
    }
}
