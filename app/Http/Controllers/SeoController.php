<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Venue;
use Illuminate\Support\Str;

/** XML sitemaps (with hreflang + image entries), robots.txt and llms.txt for AI answer engines. */
class SeoController extends Controller
{
    protected function types(): array
    {
        return [
            'pages' => fn () => Page::published()->with('seo')->get(),
            'brands' => fn () => Brand::active()->with(['seo', 'media'])->get(),
            'products' => fn () => Product::active()->with(['seo', 'media'])->get(),
            'projects' => fn () => Project::published()->with(['seo', 'media'])->get(),
            'venues' => fn () => Venue::active()->with(['seo', 'media'])->get(),
            'journal' => fn () => Post::published()->with(['seo', 'media'])->get(),
        ];
    }

    public function index()
    {
        $maps = collect($this->types())->map(function ($q, $type) {
            $items = $q();
            return ['loc' => url("sitemaps/{$type}.xml"), 'lastmod' => optional($items->max('updated_at'))->toAtomString(), 'count' => $items->count()];
        })->filter(fn ($m) => $m['count'] > 0);
        return response()->view('seo.sitemap-index', compact('maps'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function sitemap(string $type)
    {
        abort_unless(array_key_exists($type, $this->types()), 404);
        $items = $this->types()[$type]()->reject(fn ($m) => $m->seo?->noindex);
        $entries = $items->map(function ($m) use ($type) {
            $alt = ['en' => $m->url('en'), 'id' => $m->url('id')];
            $images = [];
            if (method_exists($m, 'getMedia')) {
                foreach (['cover', 'gallery'] as $col) {
                    foreach ($m->getMedia($col)->take(10) as $media) {
                        $images[] = ['loc' => $media->getUrl(), 'title' => (string) ($m->name ?? $m->title)];
                    }
                }
            }
            $priority = match (true) {
                $m instanceof Page && $m->slug === 'home' => '1.0',
                $m instanceof Brand => '0.9',
                $m instanceof Product => '0.8',
                (bool) ($m->seo?->is_cornerstone) => '0.8',
                default => '0.6',
            };
            return ['alt' => $alt, 'lastmod' => $m->updated_at?->toAtomString(), 'images' => $images, 'priority' => $priority];
        });
        // static listing pages live in the "pages" map
        if ($type === 'pages') {
            foreach (['projects', 'products', 'journal', 'contact'] as $p) {
                if (! Page::where('slug', $p)->exists()) {
                    $entries->push(['alt' => ['en' => localized_url($p, 'en'), 'id' => localized_url($p, 'id')], 'lastmod' => now()->toAtomString(), 'images' => [], 'priority' => '0.7']);
                }
            }
        }
        return response()->view('seo.sitemap', compact('entries'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $discourage = (bool) setting('seo_discourage_indexing', true);
        $custom = (string) setting('robots_txt', '');
        $lines = $discourage
            ? ["# Staging / indexing discouraged in CMS settings", 'User-agent: *', 'Disallow: /']
            : array_filter(['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', 'Disallow: /search', 'Allow: /', '', trim($custom)]);
        $lines[] = '';
        $lines[] = 'Sitemap: '.url('sitemap.xml');
        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** Concise, link-rich site guide for LLMs (llmstxt.org format). */
    public function llms()
    {
        app()->setLocale('en');
        $out = [];
        $out[] = '# '.setting('site_name', 'Viro');
        $out[] = '';
        $out[] = '> '.trim(strip_tags((string) (tsetting('llms_summary') ?: tsetting('seo_default_description'))));
        $out[] = '';
        if ($intro = tsetting('llms_intro')) {
            $out[] = trim(strip_tags($intro));
            $out[] = '';
        }
        $out[] = '## Brands';
        foreach (Brand::active()->get() as $b) {
            $out[] = '- ['.$b->name.']('.$b->url('en').'): '.Str::squish(strip_tags((string) ($b->summary ?: $b->tagline)));
        }
        $out[] = '';
        $out[] = '## Materials and products';
        foreach (Product::active()->with('brand')->get() as $p) {
            $out[] = '- ['.$p->name.']('.$p->url('en').'): '.Str::squish(strip_tags((string) ($p->summary ?: $p->excerpt ?: $p->tagline)));
        }
        $out[] = '';
        $out[] = '## Selected projects';
        foreach (Project::published()->get() as $p) {
            $out[] = '- ['.$p->title.']('.$p->url('en').'): '.collect([$p->location, $p->country, $p->year])->filter()->implode(', ').'. '.Str::squish(strip_tags((string) ($p->summary ?: $p->excerpt)));
        }
        $out[] = '';
        if (($venues = Venue::active()->get())->isNotEmpty()) {
            $out[] = '## Venues (Viro Experience)';
            foreach ($venues as $v) {
                $out[] = '- ['.$v->name.' by Viro]('.$v->url('en').'): '.Str::squish(strip_tags((string) ($v->summary ?: $v->excerpt)));
            }
            $out[] = '';
        }
        $out[] = '## Key pages';
        foreach (Page::published()->whereNotIn('slug', ['home'])->get() as $p) {
            $out[] = '- ['.$p->title.']('.$p->url('en').')';
        }
        $out[] = '- [Contact and sample requests]('.localized_url('contact', 'en').')';
        $out[] = '';
        $out[] = '## Optional';
        $out[] = '- [Full content for LLMs]('.url('llms-full.txt').')';
        $out[] = '- [Bahasa Indonesia version]('.localized_url('', 'id').')';
        return response(implode("\n", $out)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** Long-form, plain-text content dump with entity facts and FAQs. */
    public function llmsFull()
    {
        app()->setLocale('en');
        $o = ['# '.setting('site_name', 'Viro').' — full reference', ''];
        $o[] = trim(strip_tags((string) tsetting('seo_default_description')));
        $o[] = '';
        foreach (Brand::active()->get() as $b) {
            $o[] = '## '.$b->name;
            $o[] = 'URL: '.$b->url('en');
            if ($b->tagline) $o[] = 'Tagline: '.$b->tagline;
            if ($b->role_line) $o[] = 'Role: '.$b->role_line;
            $o[] = Str::squish(strip_tags((string) ($b->summary ?: $b->intro)));
            foreach ((array) $b->facts as $f) {
                if (! empty($f['label'])) $o[] = '- '.$f['label'].': '.($f['value'] ?? '');
            }
            $o[] = '';
        }
        foreach (Product::active()->with('brand')->get() as $p) {
            $o[] = '## '.$p->name.($p->brand ? ' ('.$p->brand->name.')' : '');
            $o[] = 'URL: '.$p->url('en');
            $o[] = Str::squish(strip_tags((string) ($p->summary ?: $p->excerpt)));
            $o[] = Str::squish(strip_tags((string) $p->body));
            foreach ((array) $p->specs as $s) {
                if (! empty($s['label'])) $o[] = '- '.$s['label'].': '.($s['value'] ?? '');
            }
            $o[] = '';
        }
        $o[] = '## Projects';
        foreach (Project::published()->with('products')->get() as $p) {
            $o[] = '### '.$p->title;
            $o[] = 'URL: '.$p->url('en');
            $o[] = 'Location: '.collect([$p->location, $p->country])->filter()->implode(', ').($p->year ? ' · Year: '.$p->year : '');
            if ($p->products->isNotEmpty()) $o[] = 'Materials: '.$p->products->pluck('name')->implode(', ');
            $o[] = Str::squish(strip_tags((string) ($p->summary ?: $p->excerpt)));
            $o[] = '';
        }
        if (($faqs = Faq::active()->get())->isNotEmpty()) {
            $o[] = '## Frequently asked questions';
            foreach ($faqs as $f) {
                $o[] = 'Q: '.strip_tags((string) $f->question);
                $o[] = 'A: '.Str::squish(strip_tags((string) $f->answer));
                $o[] = '';
            }
        }
        foreach (Post::published()->get() as $p) {
            $o[] = '## Journal: '.$p->title;
            $o[] = 'URL: '.$p->url('en').' · Published: '.$p->published_at?->toDateString();
            $o[] = Str::squish(strip_tags((string) $p->body));
            $o[] = '';
        }
        return response(implode("\n", $o)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
