<?php

namespace App\Filament\Resources;

use App\Filament\Forms\SeoSection;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    use Translatable;

    protected static ?string $model = Post::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Journal';
    protected static ?string $modelLabel = 'Journal post';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('title')->required()->live(onBlur: true)->afterStateUpdated(fn ($state, $set, $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/journal/'),
                    Forms\Components\Textarea::make('excerpt')->rows(2),
                    Forms\Components\RichEditor::make('body')->required()->fileAttachmentsDirectory('journal')->live(onBlur: true),
                    Forms\Components\Textarea::make('summary')->label('Key takeaway (AI search)')->rows(2),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Publishing')->schema([
                    Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required(),
                    Forms\Components\DateTimePicker::make('published_at')->default(now())->helperText('Future dates schedule the post.'),
                    Forms\Components\Select::make('author_id')->relationship('author', 'name')->default(fn () => auth()->id()),
                    Forms\Components\Select::make('post_category_id')->relationship('category', 'name')->label('Category')->createOptionForm([Forms\Components\TextInput::make('name')->required(), Forms\Components\TextInput::make('slug')->required()]),
                    Forms\Components\Select::make('brand_id')->relationship('brand', 'name')->label('Brand (theme)'),
                    Forms\Components\TagsInput::make('tags'),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor(),
                ]),
            ]),
            SeoSection::make(['excerpt', 'body'], 'title', 'journal/')->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('published_at', 'desc')->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb'),
            Tables\Columns\TextColumn::make('title')->searchable()->weight('bold')->limit(60),
            Tables\Columns\TextColumn::make('category.name')->badge(),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => $state === 'published' ? 'success' : 'gray'),
            Tables\Columns\TextColumn::make('published_at')->dateTime('j M Y')->sortable(),
            Tables\Columns\TextColumn::make('seo.scores')->label('SEO')->formatStateUsing(fn ($state, $record) => ProjectResource::scoreDot($record))->html(),
        ])->filters([Tables\Filters\SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListPosts::route('/'), 'create' => Pages\CreatePost::route('/create'), 'edit' => Pages\EditPost::route('/{record}/edit')];
    }
}
