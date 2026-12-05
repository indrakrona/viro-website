<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetResource\Pages;
use App\Models\Asset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class AssetResource extends Resource
{
    use Translatable;

    protected static ?string $model = Asset::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Media';
    protected static ?string $navigationLabel = 'Library';
    protected static ?string $modelLabel = 'Media file';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\SpatieMediaLibraryFileUpload::make('file')->collection('file')->required()->imageEditor()
                ->acceptedFileTypes(['image/*', 'video/mp4', 'video/webm', 'application/pdf'])->maxSize(204800)->columnSpanFull()
                ->helperText('Images (JPG, PNG, WebP, SVG), videos (MP4/WebM, up to 200 MB) or PDFs. Web-sized versions are generated automatically.'),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('folder')->default('General')->datalist(fn () => Asset::query()->distinct()->pluck('folder')->all()),
            Forms\Components\TextInput::make('alt')->label('Alt text')->helperText('Describe the image for screen readers and search engines (per language).'),
            Forms\Components\TextInput::make('caption'),
            Forms\Components\TextInput::make('credit')->label('Photo credit'),
            Forms\Components\TagsInput::make('tags'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')
            ->contentGrid(['md' => 3, 'xl' => 5])
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\SpatieMediaLibraryImageColumn::make('file')->collection('file')->conversion('thumb')->height(150)->width('100%')->extraImgAttributes(['style' => 'object-fit:cover;border-radius:8px;width:100%']),
                    Tables\Columns\TextColumn::make('title')->weight('bold')->searchable()->limit(30),
                    Tables\Columns\TextColumn::make('folder')->badge()->color('gray'),
                    Tables\Columns\TextColumn::make('meta')->state(fn (Asset $record) => ($m = $record->getFirstMedia('file')) ? strtoupper(pathinfo($m->file_name, PATHINFO_EXTENSION)).' · '.Number::fileSize($m->size) : '')->color('gray')->size('xs'),
                    Tables\Columns\IconColumn::make('alt')->label('Alt')->state(fn (Asset $record) => filled($record->getTranslation('alt', 'en', false)))->boolean()->trueIcon('heroicon-m-check-badge')->falseIcon('heroicon-m-exclamation-triangle')->tooltip(fn ($state) => $state ? 'Alt text set' : 'Alt text missing'),
                ])->space(2),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('folder')->options(fn () => Asset::query()->distinct()->pluck('folder', 'folder')),
                Tables\Filters\Filter::make('missing_alt')->label('Missing alt text')->query(fn ($query) => $query->where(fn ($w) => $w->whereNull('alt')->orWhere('alt', 'like', '%"en":""%')->orWhere('alt', '{}'))),
            ])
            ->actions([
                Tables\Actions\Action::make('copy')->icon('heroicon-o-link')->label('URL')->color('gray')
                    ->modalContent(fn (Asset $record) => new \Illuminate\Support\HtmlString('<input readonly style="width:100%;padding:8px;border:1px solid #ddd;border-radius:6px" value="'.e($record->getFirstMediaUrl('file')).'" onclick="this.select()">'))->modalSubmitAction(false),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([
                Tables\Actions\BulkAction::make('move')->label('Move to folder')->icon('heroicon-o-folder')->form([Forms\Components\TextInput::make('folder')->required()])->action(fn ($records, $data) => $records->each->update(['folder' => $data['folder']])),
                Tables\Actions\DeleteBulkAction::make(),
            ])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListAssets::route('/'), 'create' => Pages\CreateAsset::route('/create'), 'edit' => Pages\EditAsset::route('/{record}/edit')];
    }
}
