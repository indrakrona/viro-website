<?php

namespace App\Filament\Pages;

use App\Models\Brand;
use App\Models\Page as CmsPage;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Venue;
use App\Filament\Forms\SeoSection;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/** Site-wide SEO health: score per item and language, missing titles/descriptions/keyphrases, quick links to fix. */
class SeoOverview extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $navigationGroup = 'SEO';
    protected static ?int $navigationSort = 1;
    protected static ?string $title = 'SEO overview';
    protected static string $view = 'filament.pages.seo-overview';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'editor']) ?? false;
    }

    public function getRows(): array
    {
        $rows = [];
        $sources = [
            'Page' => [CmsPage::class, 'pages', fn ($m) => str_replace('*', '', (string) $m->title)],
            'Brand' => [Brand::class, 'brands', fn ($m) => $m->name],
            'Product' => [Product::class, 'products', fn ($m) => $m->name],
            'Project' => [Project::class, 'projects', fn ($m) => $m->title],
            'Venue' => [Venue::class, 'venues', fn ($m) => $m->name],
            'Journal' => [Post::class, 'posts', fn ($m) => $m->title],
        ];
        foreach ($sources as $type => [$class, $slug, $label]) {
            foreach ($class::with('seo')->get() as $m) {
                $seo = $m->seo;
                $rows[] = [
                    'type' => $type,
                    'title' => $label($m),
                    'edit' => url("admin/{$slug}/{$m->id}/edit"),
                    'view' => method_exists($m, 'url') ? $m->url() : null,
                    'kp' => [$seo->getTranslation('focus_keyphrase', 'en', false), $seo->getTranslation('focus_keyphrase', 'id', false)],
                    'title_set' => [filled($seo->getTranslation('title', 'en', false)), filled($seo->getTranslation('title', 'id', false))],
                    'desc_set' => [filled($seo->getTranslation('description', 'en', false)), filled($seo->getTranslation('description', 'id', false))],
                    'scores' => $seo->scores ?? [],
                    'noindex' => (bool) $seo->noindex,
                    'cornerstone' => (bool) $seo->is_cornerstone,
                ];
            }
        }
        return $rows;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('rescore')->label('Recalculate scores')->icon('heroicon-o-arrow-path')->action(function () {
                foreach ([CmsPage::class, Brand::class, Product::class, Project::class, Venue::class, Post::class] as $c) {
                    foreach ($c::with('seo')->get() as $m) {
                        $seo = $m->seo()->firstOrNew([]);
                        $seo->scores = SeoSection::scoresFor($m, $seo);
                        $m->seo()->save($seo);
                    }
                }
                Notification::make()->title('Scores updated')->success()->send();
            }),
            Action::make('sitemap')->label('Open sitemap')->icon('heroicon-o-map')->color('gray')->url(url('sitemap.xml'), true),
        ];
    }
}
