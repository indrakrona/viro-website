<?php

namespace App\Filament\Forms;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Collection;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

/** Page builder: every block maps to a designed section of the front end. */
class BlockBuilder
{
    public static function make(string $name = 'blocks'): Builder
    {
        $eyebrow = fn () => TextInput::make('eyebrow')->label('Eyebrow (small label)')->maxLength(80);
        $heading = fn () => TextInput::make('heading')->label('Heading')->helperText('Wrap a word in *asterisks* for the italic serif accent.');
        $theme = fn (array $opts = ['paper' => 'Paper', 'cream' => 'Olive tint', 'dark' => 'Deep green']) => Select::make('theme')->options($opts)->default('paper')->selectablePlaceholder(false);
        $rich = fn (string $n = 'body') => RichEditor::make($n)->toolbarButtons(['bold', 'italic', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo']);

        return Builder::make($name)->label('Page sections')->collapsible()->collapsed()->cloneable()->reorderableWithDragAndDrop()
            ->blockNumbers(false)->addActionLabel('Add section')
            ->blockPickerColumns(3)
            ->blocks([
                Block::make('hero')->label('Hero (parallax)')->icon('heroicon-o-photo')->schema([
                    Grid::make(2)->schema([$eyebrow(), Select::make('layout')->options(['full' => 'Full-bleed photo / video', 'split' => 'Split (text + image)'])->default('full')]),
                    TextInput::make('title')->required()->helperText('Wrap a word in *asterisks* for the accent. Line break: press Shift+Enter in the textarea below instead.'),
                    Textarea::make('subtitle')->rows(2),
                    Grid::make(2)->schema([AssetPicker::make('image', 'Background image'), AssetPicker::make('video', 'Background video (MP4, optional)')]),
                    TextInput::make('image_alt')->label('Image alt text'),
                    Grid::make(4)->schema([TextInput::make('cta_label'), TextInput::make('cta_url')->placeholder('contact or https://…'), TextInput::make('cta2_label'), TextInput::make('cta2_url')]),
                    TextInput::make('caption')->label('Small caption (bottom right)'),
                ]),
                Block::make('statement')->label('Statement')->icon('heroicon-o-chat-bubble-bottom-center-text')->schema([
                    $eyebrow(), Textarea::make('text')->rows(3)->required()->helperText('Big words that light up as you scroll. *Accent* supported.'),
                    Grid::make(3)->schema([$theme(), TextInput::make('cta_label'), TextInput::make('cta_url')]),
                ]),
                Block::make('text')->label('Rich text')->icon('heroicon-o-document-text')->schema([Grid::make(2)->schema([$eyebrow(), $theme()]), $heading(), $rich()]),
                Block::make('image_text')->label('Image + text')->icon('heroicon-o-photo')->schema([
                    Grid::make(3)->schema([$eyebrow(), $theme(), Toggle::make('reverse')->label('Image on the right')->inline(false)]),
                    $heading(), $rich(), AssetPicker::make('image'), TextInput::make('image_alt'),
                    Grid::make(2)->schema([TextInput::make('cta_label'), TextInput::make('cta_url')]),
                ]),
                Block::make('stats')->label('Numbers')->icon('heroicon-o-chart-bar')->schema([
                    Grid::make(2)->schema([$eyebrow(), $theme()]), $heading(), Textarea::make('text')->rows(2),
                    Repeater::make('items')->schema([TextInput::make('value')->numeric()->required(), TextInput::make('suffix')->placeholder('+, %, k'), TextInput::make('label')->required()])->columns(3)->maxItems(4)->defaultItems(3)->reorderable(),
                ]),
                Block::make('collections')->label('Collections (parallax tiles)')->icon('heroicon-o-squares-2x2')->schema([
                    Grid::make(2)->schema([$eyebrow(), Select::make('theme')->options(['paper' => 'Paper', 'cream' => 'Olive tint'])->default('paper')]), $heading(), Textarea::make('text')->rows(2),
                    Select::make('collections')->multiple()->options(fn () => Collection::all()->mapWithKeys(fn ($c) => [$c->id => $c->name]))->helperText('Empty = all visible collections'),
                ]),
                Block::make('products')->label('Products')->icon('heroicon-o-shopping-bag')->schema([
                    Grid::make(4)->schema([$eyebrow(), Select::make('theme')->options(['paper' => 'Paper', 'cream' => 'Olive tint'])->default('paper'), Select::make('layout')->options(['grid' => 'Grid', 'rail' => 'Sideways rail'])->default('grid'), Select::make('source')->options(['featured' => 'Featured', 'new' => 'Newest', 'collection' => 'From a collection', 'selected' => 'Hand-picked'])->default('featured')->live()]),
                    $heading(), Textarea::make('text')->rows(2),
                    Select::make('collection')->options(fn () => Collection::all()->mapWithKeys(fn ($c) => [$c->id => $c->name]))->visible(fn ($get) => $get('source') === 'collection'),
                    Select::make('products')->multiple()->searchable()->options(fn () => Product::all()->mapWithKeys(fn ($p) => [$p->id => $p->name.' — '.rupiah($p->price)]))->visible(fn ($get) => $get('source') === 'selected'),
                    Grid::make(3)->schema([TextInput::make('limit')->numeric()->default(8), TextInput::make('cta_label')->placeholder('Shop all'), TextInput::make('cta_url')->placeholder('shop')]),
                ]),
                Block::make('trust')->label('Trust strip (handwoven · fibre · delivery · payments)')->icon('heroicon-o-shield-check')->schema([Placeholder::make('note')->content('Shows the four shop promises. Texts follow Site settings → Shop.')]),
                Block::make('gallery')->label('Gallery (masonry + lightbox)')->icon('heroicon-o-rectangle-group')->schema([$eyebrow(), $heading(), AssetPicker::make('images', 'Images', true)]),
                Block::make('horizontal')->label('Horizontal scroll story')->icon('heroicon-o-arrows-right-left')->schema([
                    $eyebrow(), $heading(), Textarea::make('text')->rows(2),
                    Repeater::make('panels')->schema([AssetPicker::make('image'), TextInput::make('title'), TextInput::make('text')])->columns(3)->collapsible(),
                ]),
                Block::make('video')->label('Video')->icon('heroicon-o-play-circle')->schema([
                    Grid::make(2)->schema([$eyebrow(), Select::make('theme')->options(['paper' => 'Paper', 'dark' => 'Dark'])->default('paper')]), $heading(), Textarea::make('text')->rows(2),
                    TextInput::make('video_url')->label('YouTube / Vimeo / MP4 URL'), AssetPicker::make('file', 'Or a video from the Media Library'), AssetPicker::make('poster', 'Poster image'),
                ]),
                Block::make('quote')->label('Quote')->icon('heroicon-o-chat-bubble-left-right')->schema([Textarea::make('quote')->required()->rows(3), Grid::make(3)->schema([TextInput::make('author'), TextInput::make('role'), Select::make('theme')->options(['cream' => 'Cream', 'dark' => 'Brown'])->default('cream')])]),
                Block::make('pillars')->label('Pillars / qualities grid')->icon('heroicon-o-squares-2x2')->schema([Grid::make(2)->schema([$eyebrow(), Select::make('theme')->options(['paper' => 'Paper', 'cream' => 'Cream'])->default('paper')]), $heading(), Repeater::make('items')->schema([TextInput::make('title')->required(), Textarea::make('text')->rows(2)])->columns(2)->collapsible()->maxItems(9)]),
                Block::make('timeline')->label('Timeline')->icon('heroicon-o-clock')->schema([$eyebrow(), $heading(), Repeater::make('items')->schema([TextInput::make('year'), TextInput::make('title'), Textarea::make('text')->rows(2)])->columns(3)->collapsible()]),
                Block::make('weave')->label('Weave band (supergraphic)')->icon('heroicon-o-sparkles')->schema([
                    Grid::make(4)->schema([
                        Select::make('style')->options(['brown' => 'Rattan on brown', 'paper' => 'Sand on paper', 'cream' => 'Sand on cream'])->default('brown'),
                        Select::make('mode')->options(['step' => 'Diagonal step', 'band' => 'Full band', 'corner' => 'Corner', 'right' => 'Right half', 'full' => 'Full'])->default('step'),
                        TextInput::make('height')->numeric()->placeholder('auto'), TextInput::make('caption'),
                    ]),
                ]),
                Block::make('facts')->label('Key facts / At a glance (AI search)')->icon('heroicon-o-list-bullet')->schema([
                    $eyebrow(), $heading(), Textarea::make('summary')->rows(3)->helperText('A short, factual summary that answer engines can quote.'),
                    Repeater::make('items')->schema([TextInput::make('label'), TextInput::make('value')])->columns(2)->reorderable(),
                ]),
                Block::make('faq')->label('FAQ (adds FAQ schema)')->icon('heroicon-o-question-mark-circle')->schema([
                    Grid::make(3)->schema([$eyebrow(), Select::make('group')->options(fn () => Faq::query()->distinct()->pluck('group', 'group'))->placeholder('All'), $theme(['paper' => 'Paper', 'dark' => 'Brown'])]), $heading(),
                ]),
                Block::make('logos')->label('Logos / clients')->icon('heroicon-o-building-library')->schema([$eyebrow(), $heading(), Repeater::make('items')->schema([TextInput::make('name'), AssetPicker::make('logo', 'Logo'), TextInput::make('url')])->columns(3)->collapsible()]),
                Block::make('journal')->label('Latest journal')->icon('heroicon-o-newspaper')->schema([$eyebrow(), $heading(), TextInput::make('limit')->numeric()->default(3)])->columns(3),
                Block::make('cta')->label('Call to action')->icon('heroicon-o-megaphone')->schema([
                    $eyebrow(), $heading(), Textarea::make('text')->rows(2),
                    Grid::make(4)->schema([TextInput::make('primary_label'), TextInput::make('primary_url'), TextInput::make('secondary_label'), TextInput::make('secondary_url')]),
                ]),
            ]);
    }
}
