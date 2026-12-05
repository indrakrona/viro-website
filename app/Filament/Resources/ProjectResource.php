<?php

namespace App\Filament\Resources;

use App\Filament\Forms\SeoSection;
use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    use Translatable;

    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('title')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/projects/'),
                    Forms\Components\Textarea::make('excerpt')->rows(3)->helperText('Lead statement shown beside the facts.'),
                    Forms\Components\RichEditor::make('body')->label('Project story'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(3),
                    Forms\Components\Repeater::make('facts')->label('Extra facts')->schema([Forms\Components\TextInput::make('label'), Forms\Components\TextInput::make('value')])->columns(2)->collapsed(),
                ]),
                Forms\Components\Section::make('Media')->schema([
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->required(),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->panelLayout('grid')->maxFiles(40),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('video')->collection('video')->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(204800),
                    Forms\Components\TextInput::make('video_url')->label('Or video URL (YouTube / Vimeo / Instagram)'),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Details')->schema([
                    Forms\Components\TextInput::make('client'),
                    Forms\Components\TextInput::make('location')->placeholder('Ubud, Bali'),
                    Forms\Components\TextInput::make('country'),
                    Forms\Components\TextInput::make('year')->numeric()->minValue(1990)->maxValue(2100),
                    Forms\Components\Select::make('sector')->options(fn () => Project::sectors()),
                    Forms\Components\TextInput::make('architect'),
                    Forms\Components\TextInput::make('photo_credit'),
                    Forms\Components\Grid::make(2)->schema([Forms\Components\TextInput::make('lat')->numeric(), Forms\Components\TextInput::make('lng')->numeric()]),
                ]),
                Forms\Components\Section::make('Relations')->schema([
                    Forms\Components\Select::make('brands')->relationship('brands', 'name')->multiple()->preload(),
                    Forms\Components\Select::make('products')->relationship('products', 'name')->multiple()->preload(),
                ]),
                Forms\Components\Section::make('Publishing')->schema([
                    Forms\Components\Toggle::make('is_published')->default(true),
                    Forms\Components\Toggle::make('is_featured')->helperText('Shown on the home page showcase.'),
                    Forms\Components\DateTimePicker::make('published_at')->default(now()),
                    Forms\Components\TextInput::make('sort')->numeric()->default(0),
                ]),
            ]),
            SeoSection::make(['excerpt', 'body'], 'title', 'projects/')->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort')->defaultSort('sort')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square(),
            Tables\Columns\TextColumn::make('title')->searchable()->weight('bold')->description(fn ($record) => collect([$record->location, $record->country])->filter()->implode(', ')),
            Tables\Columns\TextColumn::make('sector')->badge()->formatStateUsing(fn ($state) => Project::sectors()[$state] ?? $state),
            Tables\Columns\TextColumn::make('year')->sortable(),
            Tables\Columns\TextColumn::make('products.name')->badge()->limitList(2)->toggleable(),
            Tables\Columns\IconColumn::make('is_featured')->boolean(),
            Tables\Columns\ToggleColumn::make('is_published'),
            Tables\Columns\TextColumn::make('seo.scores')->label('SEO')->formatStateUsing(fn ($state, $record) => self::scoreDot($record))->html(),
        ])->filters([
            Tables\Filters\SelectFilter::make('sector')->options(fn () => Project::sectors()),
            Tables\Filters\SelectFilter::make('brands')->relationship('brands', 'name'),
            Tables\Filters\TernaryFilter::make('is_featured'),
        ])->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([
                Tables\Actions\BulkAction::make('feature')->icon('heroicon-o-star')->action(fn ($records) => $records->each->update(['is_featured' => true])),
                Tables\Actions\DeleteBulkAction::make(),
            ])]);
    }

    public static function scoreDot($record): string
    {
        $s = $record->seo?->scores['en']['seo'] ?? null;
        if ($s === null) return '<span style="opacity:.4">—</span>';
        $c = $s >= 70 ? '#16a34a' : ($s >= 40 ? '#f59e0b' : '#dc2626');
        return "<span style='display:inline-flex;align-items:center;gap:6px'><span style='width:10px;height:10px;border-radius:50%;background:{$c}'></span>{$s}</span>";
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProjects::route('/'), 'create' => Pages\CreateProject::route('/create'), 'edit' => Pages\EditProject::route('/{record}/edit')];
    }
}
