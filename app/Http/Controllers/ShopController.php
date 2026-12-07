<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;
use App\Support\Seo\Seo;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function index(Request $request)
    {
        $products = $this->query($request)->get();
        $this->seo->set(['title' => __('shop.shop_all')])->crumb(__('shop.shop_all'), localized_url('shop'));
        return view('site.shop.index', ['products' => $products, 'collection' => null, 'sort' => $request->query('sort', 'featured')]);
    }

    public function collection(Request $request, string $slug)
    {
        $collection = Collection::where('slug', $slug)->where('is_active', true)->with('media')->firstOrFail();
        $products = $this->query($request)->where('collection_id', $collection->id)->get();
        $this->seo->for($collection)->crumb(__('shop.shop_all'), localized_url('shop'))->crumb($collection->name, $collection->url());
        return view('site.shop.index', ['products' => $products, 'collection' => $collection, 'sort' => $request->query('sort', 'featured')]);
    }

    public function show(string $slug)
    {
        $product = Product::active()->where('slug', $slug)->with(['collection', 'media'])->firstOrFail();
        $related = Product::active()->with(['media', 'collection'])->where('id', '!=', $product->id)
            ->when($product->collection_id, fn ($q) => $q->where('collection_id', $product->collection_id))
            ->inRandomOrder()->take(4)->get();
        $this->seo->for($product)->set(['type' => 'product'])->crumb(__('shop.shop_all'), localized_url('shop'));
        if ($product->collection) {
            $this->seo->crumb($product->collection->name, $product->collection->url());
        }
        $this->seo->crumb($product->name, $product->url());
        return view('site.shop.product', compact('product', 'related'));
    }

    protected function query(Request $request)
    {
        $q = Product::query()->where('is_active', true)->with(['media', 'collection']);
        return match ($request->query('sort')) {
            'new' => $q->latest('id'),
            'price-asc' => $q->orderBy('price'),
            'price-desc' => $q->orderByDesc('price'),
            default => $q->orderByDesc('is_featured')->orderBy('sort'),
        };
    }
}
