<?php

namespace App\Filament\Forms;

use App\Models\SeoMeta;
use App\Support\Blocks;
use App\Support\Seo\SeoAnalyzer;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

/**
 * Yoast-style SEO panel: per-language SEO title, meta description, focus keyphrase and social
 * texts; live SEO + readability analysis of the language being edited; Google and social previews;
 * canonical, robots, cornerstone and schema settings.
 */
class SeoSection
{
    public static function make(array $contentFields = ['body'], string $titleField = 'title', string $urlPrefix = ''): Section
    {
        $langTab = fn (string $l, string $label) => Tabs\Tab::make($label)->schema([
            TextInput::make("seo.focus_keyphrase.$l")->label('Focus keyphrase')->live(onBlur: true)
                ->helperText('The search phrase this page should rank for.'),
            TagsInput::make("seo.related_keyphrases.$l")->label('Related keyphrases / synonyms')->placeholder('Add phrase'),
            TextInput::make("seo.title.$l")->label('SEO title')->live(onBlur: true)->maxLength(120)
                ->helperText(fn (Get $get) => self::counter($get("seo.title.$l"), 60, 'Leave empty to use “Title — Viro”.')),
            Textarea::make("seo.description.$l")->label('Meta description')->rows(3)->live(onBlur: true)->maxLength(320)
                ->helperText(fn (Get $get) => self::counter($get("seo.description.$l"), 156, 'Aim for 120–156 characters.')),
            Fieldset::make('Social (Open Graph / X)')->schema([
                TextInput::make("seo.og_title.$l")->label('Social title')->placeholder('Defaults to SEO title'),
                Textarea::make("seo.og_description.$l")->label('Social description')->rows(2)->placeholder('Defaults to meta description'),
            ])->columns(1),
            TextInput::make("seo.breadcrumb_title.$l")->label('Breadcrumb title')->placeholder('Defaults to title'),
        ]);

        return Section::make('SEO & AI search')
            ->description('Search appearance, content analysis and structured data.')
            ->icon('heroicon-o-magnifying-glass-circle')
            ->collapsible()
            ->schema([
                Grid::make(['default' => 1, 'lg' => 5])->schema([
                    Tabs::make('seo_lang')->tabs([$langTab('en', 'English'), $langTab('id', 'Bahasa Indonesia')])->columnSpan(['lg' => 3]),
                    Placeholder::make('seo_analysis')->hiddenLabel()->columnSpan(['lg' => 2])
                        ->content(fn (Get $get, $livewire, ?Model $record) => self::analysis($get, $livewire, $record, $contentFields, $titleField, $urlPrefix)),
                ]),
                Section::make('Advanced')->collapsed()->compact()->schema([
                    Grid::make(3)->schema([
                        Toggle::make('seo.noindex')->label('Hide from search engines (noindex)'),
                        Toggle::make('seo.nofollow')->label('Don’t follow links (nofollow)'),
                        Toggle::make('seo.is_cornerstone')->label('Cornerstone content')->helperText('Your most important pages: stricter length checks, higher sitemap priority.'),
                    ]),
                    TextInput::make('seo.canonical_url')->label('Canonical URL')->url()->placeholder('Defaults to this page’s own URL'),
                    Select::make('seo.schema_type')->label('Schema type')->placeholder('Automatic')->options([
                        'WebPage' => 'Web page', 'AboutPage' => 'About page', 'ContactPage' => 'Contact page', 'CollectionPage' => 'Collection page',
                        'Article' => 'Article', 'NewsArticle' => 'News article', 'BlogPosting' => 'Blog post',
                        'Product' => 'Product', 'Brand' => 'Brand', 'CreativeWork' => 'Creative work (project)', 'Place' => 'Place',
                        'TouristAttraction' => 'Tourist attraction', 'LocalBusiness' => 'Local business', 'Event' => 'Event',
                    ]),
                    Textarea::make('seo.schema_override_json')->label('Extra JSON-LD (advanced)')->rows(5)
                        ->helperText('Optional schema.org object added to this page’s @graph. Must be valid JSON.')
                        ->rule(fn () => function ($attr, $value, $fail) {
                            if (filled($value) && json_decode($value) === null) {
                                $fail('This is not valid JSON.');
                            }
                        }),
                ]),
            ]);
    }

    protected static function counter(?string $v, int $max, string $hint): HtmlString
    {
        $n = mb_strlen((string) $v);
        $color = $n === 0 ? '#9ca3af' : ($n > $max ? '#dc2626' : ($n >= $max * .5 ? '#16a34a' : '#d97706'));
        $pct = min(100, (int) round($n / max(1, $max) * 100));
        return new HtmlString("<span style='display:flex;align-items:center;gap:.6rem'><span style='flex:0 0 120px;height:6px;border-radius:9px;background:#e5e7eb;overflow:hidden'><span style='display:block;height:100%;width:{$pct}%;background:{$color}'></span></span><span>{$n}/{$max} · ".e($hint).'</span></span>');
    }

    protected static function analysis(Get $get, $livewire, ?Model $record, array $contentFields, string $titleField, string $urlPrefix)
    {
        $locale = property_exists($livewire, 'activeLocale') && $livewire->activeLocale ? $livewire->activeLocale : 'en';
        $html = '';
        foreach ($contentFields as $f) {
            $v = $get($f);
            $html .= is_array($v) ? Blocks::toHtml($v) : (string) $v;
        }
        $pageTitle = (string) ($get($titleField) ?? '');
        $seoTitle = (string) ($get("seo.title.$locale") ?: ($pageTitle ? $pageTitle.' '.setting('seo_separator', '—').' '.setting('site_name', 'Viro') : ''));
        $desc = (string) ($get("seo.description.$locale") ?? '');
        $kp = (string) ($get("seo.focus_keyphrase.$locale") ?? '');
        $slug = (string) ($get('slug') ?? '');
        $others = SeoMeta::query()
            ->when($record, fn ($q) => $q->where(fn ($w) => $w->where('seoable_type', '!=', $record->getMorphClass())->orWhere('seoable_id', '!=', $record->getKey())))
            ->get()->map(fn ($m) => $m->getTranslation('focus_keyphrase', $locale, false))->filter()->values()->all();
        $hasCover = ! empty($get('cover'));

        $res = SeoAnalyzer::make(
            title: $seoTitle, description: $desc, slug: $slug, keyphrase: $kp, html: $html, locale: $locale,
            cornerstone: (bool) $get('seo.is_cornerstone'), otherKeyphrases: $others,
            coverAlt: $hasCover ? $pageTitle : null, siteHost: (string) parse_url(config('app.url'), PHP_URL_HOST),
        )->run();

        $url = rtrim(localized_url($urlPrefix.$slug, $locale), '/');

        return view('filament.seo-analysis', [
            'res' => $res, 'locale' => $locale, 'title' => $seoTitle, 'desc' => $desc ?: \Illuminate\Support\Str::limit(strip_tags($html), 155), 'url' => $url,
        ]);
    }

    /* ------------------------------------------------------------------ persistence helpers */

    public static function load(?Model $record): array
    {
        $seo = $record?->seo;
        if (! $seo || ! $seo->exists) {
            return [];
        }
        $out = [];
        foreach ($seo->translatable as $f) {
            $out[$f] = $seo->getTranslations($f);
        }
        foreach (['noindex', 'nofollow', 'is_cornerstone', 'canonical_url', 'schema_type'] as $f) {
            $out[$f] = $seo->$f;
        }
        $out['schema_override_json'] = $seo->schema_override ? json_encode($seo->schema_override, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null;
        return $out;
    }

    public static function save(Model $record, ?array $data): void
    {
        if ($data === null) {
            return;
        }
        $seo = $record->seo()->firstOrNew([]);
        foreach ((new SeoMeta)->translatable as $f) {
            $vals = array_filter((array) ($data[$f] ?? []), fn ($v) => filled($v));
            $seo->setTranslations($f, $vals);
        }
        foreach (['noindex', 'nofollow', 'is_cornerstone'] as $f) {
            $seo->$f = (bool) ($data[$f] ?? false);
        }
        $seo->canonical_url = $data['canonical_url'] ?? null;
        $seo->schema_type = $data['schema_type'] ?? null;
        $seo->schema_override = filled($data['schema_override_json'] ?? null) ? json_decode($data['schema_override_json'], true) : null;
        $seo->scores = self::scoresFor($record, $seo);
        $record->seo()->save($seo);
    }

    /** Cached per-language scores for the SEO overview table. */
    public static function scoresFor(Model $record, SeoMeta $seo): array
    {
        $scores = [];
        foreach (['en', 'id'] as $l) {
            $html = '';
            $previous = app()->getLocale();
            app()->setLocale($l);
            $html = method_exists($record, 'seoContent') ? $record->seoContent() : '';
            $title = $seo->getTranslation('title', $l, false) ?: (method_exists($record, 'seoFallbackTitle') ? $record->seoFallbackTitle().' — '.setting('site_name', 'Viro') : '');
            $r = SeoAnalyzer::make(
                title: (string) $title,
                description: (string) $seo->getTranslation('description', $l, false),
                slug: (string) ($record->slug ?? ''),
                keyphrase: (string) $seo->getTranslation('focus_keyphrase', $l, false),
                html: $html, locale: $l, cornerstone: (bool) $seo->is_cornerstone,
                coverAlt: method_exists($record, 'getFirstMedia') && $record->getFirstMedia('cover') ? (string) ($record->name ?? $record->title) : null,
            )->run();
            app()->setLocale($previous);
            $scores[$l] = ['seo' => $r['seo_score'], 'readability' => $r['readability_score']];
        }
        return $scores;
    }
}
