<?php

namespace App\Filament\Resources;

use App\Filament\Forms\BlockBuilder;
use App\Filament\Forms\SeoSection;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    use Translatable;

    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 3])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('title')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug(strip_tags(str_replace('*', '', $state)))) : null),
                    Forms\Components\Textarea::make('intro')->rows(2)->helperText('Lead paragraph (used when the page starts without a Hero section).'),
                ]),
                Forms\Components\Section::make('Sections')->description('Build the page from designed sections. Drag to reorder. Each language has its own set — switch language at the top.')->schema([BlockBuilder::make('blocks')->hiddenLabel()]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Page')->schema([
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->helperText('“home” is the home page.'),
                    Forms\Components\Select::make('parent_id')->relationship('parent', 'slug')->label('Parent page'),
                    Forms\Components\Toggle::make('is_published')->default(true),
                    Forms\Components\DateTimePicker::make('published_at'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->helperText('Social sharing image.'),
                    Forms\Components\Textarea::make('summary')->label('Entity summary (AI search)')->rows(3),
                ]),
            ]),
            SeoSection::make(['intro', 'blocks'])->columnSpanFull(),
        ])->columns(4);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->weight('bold')->formatStateUsing(fn ($state) => str_replace('*', '', $state)),
            Tables\Columns\TextColumn::make('slug')->prefix('/')->color('gray'),
            Tables\Columns\TextColumn::make('blocks')->label('Sections')->formatStateUsing(fn ($record) => count($record->localBlocks('en'))),
            Tables\Columns\ToggleColumn::make('is_published'),
            Tables\Columns\TextColumn::make('seo.scores')->label('SEO')->formatStateUsing(fn ($state, $record) => \App\Filament\Support\Score::dot($record))->html(),
            Tables\Columns\TextColumn::make('updated_at')->since()->sortable(),
        ])->actions([
            Tables\Actions\Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn ($record) => $record->url(), true)->color('gray'),
            Tables\Actions\EditAction::make(),
            Tables\Actions\ReplicateAction::make()->beforeReplicaSaved(fn ($replica) => $replica->slug = $replica->slug.'-copy'),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListPages::route('/'), 'create' => Pages\CreatePage::route('/create'), 'edit' => Pages\EditPage::route('/{record}/edit')];
    }
}
