<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Page;
use App\Models\Product;
use App\Support\Seo\Seo;

class ProductController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function index()
    {
        $page = Page::where('slug', 'products')->first();
        $brands = Brand::active()->with(['products' => fn ($q) => $q->where('is_active', true)->with('media')])->get()->filter(fn ($b) => $b->products->isNotEmpty());
        $this->seo->for($page)->set(['title' => $page?->title ?: __('site.products')])->crumb(__('site.products'), localized_url('products'));
        return view('site.products.index', compact('page', 'brands'));
    }

    public function show(string $slug)
    {
        $product = Product::active()->where('slug', $slug)->with(['brand', 'category', 'media', 'projects' => fn ($q) => $q->published()->with('media')])->firstOrFail();
        $this->seo->for($product)->set(['type' => 'product'])
            ->crumb(__('site.products'), localized_url('products'))
            ->crumb($product->name, $product->url());
        $others = Product::active()->where('id', '!=', $product->id)->with('media')->take(3)->get();
        return view('site.products.show', compact('product', 'others'));
    }
}
