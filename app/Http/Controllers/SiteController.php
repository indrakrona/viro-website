<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Venue;
use App\Support\Seo\Seo;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function home()
    {
        $page = Page::published()->where('slug', 'home')->first();
        $this->seo->for($page)->set(['title' => null]);
        return view('site.page', ['page' => $page, 'isHome' => true, 'hero' => (($b = ($page?->localBlocks()[0] ?? [])) && ($b['type'] ?? null) === 'hero' && (($b['data']['layout'] ?? 'full') !== 'split'))]);
    }

    public function resolve(string $slug)
    {
        if ($brand = Brand::where('slug', $slug)->where('is_active', true)->first()) {
            return $this->brand($brand);
        }
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        if ($slug === 'home') {
            return redirect(localized_url(''), 301);
        }
        $this->seo->for($page)->crumb($page->seo->breadcrumb_title ?: $page->title, $page->url());
        return view('site.page', ['page' => $page, 'isHome' => false, 'hero' => (($b = ($page->localBlocks()[0] ?? [])) && ($b['type'] ?? null) === 'hero' && (($b['data']['layout'] ?? 'full') !== 'split'))]);
    }

    protected function brand(Brand $brand)
    {
        $brand->load(['products' => fn ($q) => $q->where('is_active', true), 'venues' => fn ($q) => $q->where('is_active', true)]);
        $projects = $brand->projects()->published()->with('media')->take(9)->get();
        $faqs = $brand->faqs()->where('is_active', true)->get();
        $this->seo->for($brand)->crumb($brand->name, $brand->url())->addFaqs($faqs);
        $siblings = Brand::active()->where('kind', '!=', 'master')->where('id', '!=', $brand->id)->get();
        return view('site.brand', compact('brand', 'projects', 'faqs', 'siblings'));
    }

    public function experience()
    {
        $brand = Brand::where('slug', 'experience')->where('is_active', true)->firstOrFail();
        return $this->brand($brand);
    }

    public function venue(string $slug)
    {
        $venue = Venue::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $exp = Brand::where('slug', 'experience')->first();
        $this->seo->for($venue)->set(['type' => 'place'])
            ->crumb($exp?->name ?? 'Viro Experience', localized_url('experience'))
            ->crumb($venue->name.' by Viro', $venue->url());
        $others = Venue::active()->where('id', '!=', $venue->id)->get();
        return view('site.venue', compact('venue', 'others'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();
        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $results = collect()
                ->merge(Product::active()->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('tagline', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))->take(12)->get()->map(fn ($m) => ['kind' => __('site.products'), 'title' => $m->name, 'text' => $m->tagline, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Project::published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('location', 'like', $like)->orWhere('country', 'like', $like)->orWhere('client', 'like', $like)->orWhere('excerpt', 'like', $like))->take(12)->get()->map(fn ($m) => ['kind' => __('site.projects'), 'title' => $m->title, 'text' => $m->location, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Brand::active()->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('tagline', 'like', $like)->orWhere('intro', 'like', $like))->get()->map(fn ($m) => ['kind' => __('site.brands'), 'title' => $m->name, 'text' => $m->tagline, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Post::published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))->take(8)->get()->map(fn ($m) => ['kind' => __('site.journal'), 'title' => $m->title, 'text' => $m->excerpt, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Page::published()->where('slug', '!=', 'home')->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('intro', 'like', $like)->orWhere('blocks', 'like', $like))->take(6)->get()->map(fn ($m) => ['kind' => 'Viro', 'title' => $m->title, 'text' => $m->intro, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]));
        }
        if ($request->wantsJson()) {
            return response()->json($results->take(10)->values());
        }
        $this->seo->set(['title' => $q ? __('site.search_results', ['q' => $q]) : __('site.search'), 'noindex' => true])->crumb(__('site.search'), localized_url('search'));
        return view('site.search', compact('q', 'results'));
    }
}
