<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    use Translatable;

    protected static ?string $model = Faq::class;
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'FAQs';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('question')->required()->columnSpanFull()->helperText('Phrase it the way people ask: answer engines quote these directly.'),
            Forms\Components\RichEditor::make('answer')->required()->columnSpanFull()->toolbarButtons(['bold', 'italic', 'link', 'bulletList']),
            Forms\Components\TextInput::make('group')->default('general')->datalist(fn () => Faq::query()->distinct()->pluck('group')->all()),
            Forms\Components\Select::make('brand_id')->relationship('brand', 'name')->helperText('Show on this brand’s page.'),
            Forms\Components\Toggle::make('is_active')->default(true),
            Forms\Components\TextInput::make('sort')->numeric()->default(0),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort')->defaultSort('sort')->columns([
            Tables\Columns\TextColumn::make('question')->searchable()->wrap()->weight('bold'),
            Tables\Columns\TextColumn::make('group')->badge(),
            Tables\Columns\TextColumn::make('brand.name'),
            Tables\Columns\ToggleColumn::make('is_active'),
        ])->filters([Tables\Filters\SelectFilter::make('group')->options(fn () => Faq::query()->distinct()->pluck('group', 'group'))])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListFaqs::route('/'), 'create' => Pages\CreateFaq::route('/create'), 'edit' => Pages\EditFaq::route('/{record}/edit')];
    }
}
