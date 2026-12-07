<?php

namespace App\Support\Seo;

use App\Models\Collection;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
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
        return (string) setting('site_name', 'ViroLiving');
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
            'logo' => ['@type' => 'ImageObject', '@id' => url('/').'#logo', 'url' => asset('brand/viroliving-logo-color.svg')],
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
            'brand' => ['@type' => 'Brand', 'name' => 'ViroLiving'],
            'parentOrganization' => ['@type' => 'Organization', 'name' => 'Viro', 'url' => setting('viro_url', 'https://viroworld.com')],
            'contactPoint' => setting('contact_email') ? [[
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => setting('contact_email'),
                'telephone' => setting('contact_phone'),
                'availableLanguage' => ['English', 'Indonesian'],
            ]] : null,
            'knowsAbout' => ['handwoven baskets', 'woven homeware', 'synthetic rattan', 'storage baskets', 'woven tote bags', 'tableware', 'Indonesian craft'],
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
            '@type' => $this->model instanceof Post ? 'WebPage' : ($this->model instanceof Product ? 'ItemPage' : ($this->model instanceof Collection ? 'CollectionPage' : 'WebPage')),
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
            $m instanceof Product => array_filter([
                '@type' => $type ?: 'Product',
                '@id' => $url.'#product',
                'name' => $m->name,
                'description' => strip_tags((string) ($m->summary ?: $m->tagline ?: $m->description)),
                'image' => array_values(array_filter(array_map(fn ($i) => $i['url'], array_slice($m->images(), 0, 5)))),
                'sku' => $m->sku,
                'brand' => ['@type' => 'Brand', 'name' => 'ViroLiving'],
                'manufacturer' => $org,
                'material' => 'Viro synthetic fibre (HDPE)',
                'color' => collect($m->colourOptions())->pluck('name')->implode(', ') ?: null,
                'category' => $m->collection?->name,
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $url,
                    'priceCurrency' => 'IDR',
                    'price' => (string) $m->price,
                    'availability' => $m->inStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'itemCondition' => 'https://schema.org/NewCondition',
                    'seller' => $org,
                    'shippingDetails' => ['@type' => 'OfferShippingDetails', 'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => 'ID']],
                ],
            ]),
            $m instanceof Collection => array_filter([
                '@type' => 'ItemList',
                '@id' => $url.'#list',
                'name' => $m->name,
                'itemListElement' => $m->products()->where('is_active', true)->orderBy('sort')->take(30)->get()->values()->map(fn ($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => $p->url()])->all() ?: null,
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
            $m instanceof Page && $m->slug === 'about' => ['@type' => 'AboutPage', '@id' => $url.'#about', 'about' => $org],
            $m instanceof Page && $m->slug === 'contact' => ['@type' => 'ContactPage', '@id' => $url.'#contact', 'about' => $org],
            default => null,
        };
    }
}
