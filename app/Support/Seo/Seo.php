<?php

namespace App\Support\Seo;

use App\Models\Brand;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Collects everything the <head> needs for the current request: title, description,
 * canonical, robots, hreflang, Open Graph / X cards and a JSON-LD @graph.
 */
class Seo
{
    public ?Model $model = null;
    public ?string $title = null;
    public ?string $description = null;
    public ?string $image = null;
    public ?string $canonical = null;
    public string $type = 'website';
    public array $breadcrumbs = [];   // [[name, url], ...]
    public array $alternates = [];    // locale => url
    public array $faqs = [];          // [[q, a], ...]
    public array $extraSchema = [];
    public bool $noindex = false;

    public function for(?Model $model): static
    {
        $this->model = $model;
        return $this;
    }

    public function set(array $attrs): static
    {
        foreach ($attrs as $k => $v) {
            $this->$k = $v;
        }
        return $this;
    }

    public function crumb(string $name, string $url): static
    {
        $this->breadcrumbs[] = [$name, $url];
        return $this;
    }

    public function addFaqs(iterable $faqs): static
    {
        foreach ($faqs as $f) {
            $this->faqs[] = $f instanceof Faq ? [$f->question, $f->answer] : $f;
        }
        return $this;
    }

    /* ------------------------------------------------------------------ resolved values */

    public function siteName(): string
    {
        return (string) setting('site_name', 'Viro');
    }

    public function separator(): string
    {
        return (string) setting('seo_separator', '—');
    }

    public function resolvedTitle(): string
    {
        $seoTitle = $this->model?->seo?->title ?: null;
        $base = $seoTitle ?: $this->title ?: ($this->model && method_exists($this->model, 'seoFallbackTitle') ? $this->model->seoFallbackTitle() : null);
        if (! $base) {
            return tsetting('seo_home_title') ?: $this->siteName();
        }
        $tpl = $seoTitle ? '%title%' : (string) setting('seo_title_template', '%title% %sep% %sitename%');
        return $this->vars($tpl, $base);
    }

    public function vars(string $tpl, string $title): string
    {
        return trim(strtr($tpl, ['%title%' => str_replace('*', '', $title), '%sep%' => $this->separator(), '%sitename%' => $this->siteName(), '%year%' => date('Y')]));
    }

    public function resolvedDescription(): ?string
    {
        $d = $this->model?->seo?->description ?: $this->description;
        if (! $d && $this->model && method_exists($this->model, 'seoFallbackDescription')) {
            $d = $this->model->seoFallbackDescription();
        }
        return $d ? Str::limit(trim(strip_tags($d)), 160, '…') : tsetting('seo_default_description');
    }

    public function resolvedImage(): ?string
    {
        if ($this->image) {
            return $this->image;
        }
        if ($this->model && method_exists($this->model, 'img')) {
            if ($u = $this->model->img('cover', 'hero')) {
                return $u;
            }
        }
        $og = setting('seo_default_og_image');
        return $og ? asset('storage/'.$og) : asset('brand/og-default.jpg');
    }

    public function resolvedCanonical(): string
    {
        $c = $this->model?->seo?->canonical_url ?: $this->canonical;
        return $c ?: url()->current();
    }

    public function robots(): string
    {
        $globalNoindex = (bool) setting('seo_discourage_indexing', true);
        $noindex = $globalNoindex || $this->noindex || (bool) $this->model?->seo?->noindex;
        $nofollow = (bool) $this->model?->seo?->nofollow;
        return ($noindex ? 'noindex' : 'index').', '.($nofollow ? 'nofollow' : 'follow').', max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }

    /* ------------------------------------------------------------------ JSON-LD */

    public function organization(): array
    {
        $social = array_values(array_filter((array) setting('social', [])));
        $sameAs = array_values(array_filter(array_map(fn ($s) => is_array($s) ? ($s['url'] ?? null) : $s, $social)));

        return array_filter([
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => $this->siteName(),
            'legalName' => setting('legal_name'),
            'url' => url('/'),
            'logo' => ['@type' => 'ImageObject', '@id' => url('/').'#logo', 'url' => asset('brand/viro-logo-brown.png'), 'width' => 1200, 'height' => 630],
            'description' => tsetting('seo_default_description'),
            'slogan' => tsetting('tagline'),
            'foundingDate' => setting('founding_year'),
            'email' => setting('contact_email'),
            'telephone' => setting('contact_phone'),
            'address' => setting('address_street') ? [
                '@type' => 'PostalAddress',
                'streetAddress' => setting('address_street'),
                'addressLocality' => setting('address_city'),
                'addressRegion' => setting('address_region'),
                'postalCode' => setting('address_postal'),
                'addressCountry' => setting('address_country', 'ID'),
            ] : null,
            'sameAs' => $sameAs ?: null,
            'brand' => Brand::query()->where('is_active', true)->where('kind', '!=', 'master')->get()->map(fn ($b) => ['@id' => $b->url('en').'#brand'])->values()->all() ?: null,
            'contactPoint' => setting('contact_email') ? [[
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => setting('contact_email'),
                'telephone' => setting('contact_phone'),
                'availableLanguage' => ['English', 'Indonesian'],
            ]] : null,
            'knowsAbout' => ['synthetic thatch', 'engineered wood', 'woven architectural surfaces', 'prefabricated tropical buildings', 'sustainable building materials', 'hospitality design'],
        ]);
    }

    public function graph(): array
    {
        $locale = app()->getLocale();
        $url = $this->resolvedCanonical();
        $graph = [
            $this->organization(),
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
                'url' => url('/'),
                'name' => $this->siteName(),
                'publisher' => ['@id' => url('/').'#organization'],
                'inLanguage' => ['en', 'id'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => ['@type' => 'EntryPoint', 'urlTemplate' => localized_url('search').'?q={search_term_string}'],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ];

        $page = [
            '@type' => $this->model instanceof Post ? 'WebPage' : ($this->model instanceof Project || $this->model instanceof Product ? 'ItemPage' : 'WebPage'),
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $this->resolvedTitle(),
            'description' => $this->resolvedDescription(),
            'isPartOf' => ['@id' => url('/').'#website'],
            'inLanguage' => $locale,
            'primaryImageOfPage' => $this->resolvedImage() ? ['@type' => 'ImageObject', 'url' => $this->resolvedImage()] : null,
        ];
        if ($this->breadcrumbs) {
            $page['breadcrumb'] = ['@id' => $url.'#breadcrumb'];
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => collect([[__('site.home'), localized_url('')], ...$this->breadcrumbs])
                    ->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => str_replace('*', '', (string) $c[0]), 'item' => $c[1]])->all(),
            ];
        }
        $graph[] = array_filter($page);

        if ($entity = $this->entitySchema($url)) {
            $graph[] = $entity;
        }

        if ($this->faqs) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $url.'#faq',
                'mainEntity' => collect($this->faqs)->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => strip_tags((string) $f[0]),
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags((string) $f[1])],
                ])->all(),
            ];
        }

        foreach ($this->extraSchema as $s) {
            $graph[] = $s;
        }

        // Manual override from the CMS replaces/extends the graph
        if ($override = $this->model?->seo?->schema_override) {
            $graph[] = $override;
        }

        return ['@context' => 'https://schema.org', '@graph' => array_values($graph)];
    }

    protected function entitySchema(string $url): ?array
    {
        $m = $this->model;
        $type = $m?->seo?->schema_type;
        $org = ['@id' => url('/').'#organization'];

        return match (true) {
            $m instanceof Brand && $m->kind !== 'master' => array_filter([
                '@type' => $type ?: 'Brand',
                '@id' => $m->url('en').'#brand',
                'name' => $m->name,
                'slogan' => $m->tagline,
                'description' => strip_tags((string) ($m->summary ?: $m->intro)),
                'url' => $url,
                'logo' => $m->img('logo', 'card'),
                'parentOrganization' => $org,
            ]),
            $m instanceof Product => array_filter([
                '@type' => $type ?: 'Product',
                '@id' => $url.'#product',
                'name' => $m->name,
                'description' => strip_tags((string) ($m->summary ?: $m->excerpt)),
                'image' => array_values(array_filter([$m->img('cover', 'hero'), ...$m->getMedia('gallery')->take(4)->map->getUrl()->all()])),
                'sku' => $m->sku,
                'brand' => ['@type' => 'Brand', 'name' => $m->brand?->name ?? 'Viro'],
                'manufacturer' => $org,
                'category' => $m->category?->name,
                'additionalProperty' => collect((array) $m->specs)->filter(fn ($s) => ! empty($s['label']))->map(fn ($s) => ['@type' => 'PropertyValue', 'name' => $s['label'], 'value' => $s['value'] ?? ''])->values()->all() ?: null,
            ]),
            $m instanceof Project => array_filter([
                '@type' => $type ?: 'CreativeWork',
                '@id' => $url.'#project',
                'name' => $m->title,
                'headline' => $m->title,
                'description' => strip_tags((string) ($m->summary ?: $m->excerpt)),
                'image' => $m->img('cover', 'hero'),
                'dateCreated' => $m->year ? (string) $m->year : null,
                'creator' => $org,
                'locationCreated' => $m->location ? array_filter(['@type' => 'Place', 'name' => $m->location, 'address' => $m->country, 'geo' => $m->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $m->lat, 'longitude' => $m->lng] : null]) : null,
                'material' => $m->products->pluck('name')->all() ?: null,
                'sourceOrganization' => $org,
            ]),
            $m instanceof Post => array_filter([
                '@type' => $type ?: 'Article',
                '@id' => $url.'#article',
                'headline' => Str::limit((string) $m->title, 110, ''),
                'description' => strip_tags((string) $m->excerpt),
                'image' => $m->img('cover', 'hero'),
                'datePublished' => $m->published_at?->toIso8601String(),
                'dateModified' => $m->updated_at?->toIso8601String(),
                'author' => $m->author ? ['@type' => 'Person', 'name' => $m->author->name] : $org,
                'publisher' => $org,
                'mainEntityOfPage' => ['@id' => $url.'#webpage'],
                'inLanguage' => app()->getLocale(),
                'keywords' => $m->tags ? implode(', ', (array) $m->tags) : null,
            ]),
            $m instanceof Venue => array_filter([
                '@type' => $type ?: 'TouristAttraction',
                '@id' => $url.'#venue',
                'name' => $m->name.' by Viro',
                'description' => strip_tags((string) ($m->summary ?: $m->excerpt)),
                'image' => $m->img('cover', 'hero'),
                'telephone' => $m->phone,
                'email' => $m->email,
                'address' => $m->address ? ['@type' => 'PostalAddress', 'streetAddress' => $m->address, 'addressLocality' => $m->city, 'addressCountry' => $m->country] : null,
                'geo' => $m->lat ? ['@type' => 'GeoCoordinates', 'latitude' => $m->lat, 'longitude' => $m->lng] : null,
                'hasMap' => $m->map_url,
                'publicAccess' => true,
                'isAccessibleForFree' => true,
                'parentOrganization' => $org,
            ]),
            $m instanceof Page && $m->slug === 'about' => ['@type' => 'AboutPage', '@id' => $url.'#about', 'about' => $org],
            $m instanceof Page && $m->slug === 'contact' => ['@type' => 'ContactPage', '@id' => $url.'#contact', 'about' => $org],
            default => null,
        };
    }
}
