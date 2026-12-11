<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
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
        if ($slug === 'home') {
            return redirect(localized_url(''), 301);
        }
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        $this->seo->for($page)->crumb($page->seo->breadcrumb_title ?: $page->title, $page->url());
        return view('site.page', ['page' => $page, 'isHome' => false, 'hero' => (($b = ($page->localBlocks()[0] ?? [])) && ($b['type'] ?? null) === 'hero' && (($b['data']['layout'] ?? 'full') !== 'split'))]);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();
        if (mb_strlen($q) >= 2) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $results = collect()
                ->merge(Product::active()->with('media')->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('tagline', 'like', $like)->orWhere('description', 'like', $like)->orWhere('sku', 'like', $like))->take(16)->get()->map(fn ($m) => ['kind' => rupiah($m->price), 'title' => $m->name, 'text' => $m->tagline, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Collection::active()->with('media')->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('description', 'like', $like))->get()->map(fn ($m) => ['kind' => __('shop.collections'), 'title' => $m->name, 'text' => $m->tagline, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Post::published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))->take(6)->get()->map(fn ($m) => ['kind' => __('site.journal'), 'title' => $m->title, 'text' => $m->excerpt, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]))
                ->merge(Page::published()->where('slug', '!=', 'home')->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('intro', 'like', $like)->orWhere('blocks', 'like', $like))->take(4)->get()->map(fn ($m) => ['kind' => 'ViroLiving', 'title' => plain($m->title), 'text' => $m->intro, 'url' => $m->url(), 'img' => $m->img('cover', 'thumb')]));
        }
        if ($request->wantsJson()) {
            return response()->json($results->take(10)->values());
        }
        $this->seo->set(['title' => $q ? __('site.search_results', ['q' => $q]) : __('site.search'), 'noindex' => true])->crumb(__('site.search'), localized_url('search'));
        return view('site.search', compact('q', 'results'));
    }
}
