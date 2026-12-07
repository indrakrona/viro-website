<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Seo\Seo;
use App\Support\Shop\Cart;
use App\Support\Shop\Shipping;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected Cart $cart, protected Seo $seo) {}

    public function show(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->json();
        }
        $this->seo->set(['title' => __('shop.your_bag'), 'noindex' => true])->crumb(__('shop.your_bag'), localized_url('cart'));
        return view('site.shop.cart', ['lines' => $this->cart->lines(), 'subtotal' => $this->cart->subtotal()]);
    }

    public function add(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|integer', 'qty' => 'nullable|integer|min:1|max:99', 'colour' => 'nullable|string|max:60']);
        $product = Product::where('is_active', true)->findOrFail($data['product_id']);
        $qty = (int) ($data['qty'] ?? 1);
        $already = (int) collect($this->cart->raw())->where('product_id', $product->id)->sum('qty');
        if (! $product->inStock($already + $qty)) {
            $msg = __('shop.out_of_stock');
            return $request->wantsJson() ? response()->json(['ok' => false, 'message' => $msg], 422) : back()->withErrors(['cart' => $msg]);
        }
        $this->cart->add($product, $qty, $data['colour'] ?? null);
        return $request->wantsJson() ? $this->json(['message' => __('shop.added')]) : redirect(localized_url('cart'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['key' => 'required|string|max:100', 'qty' => 'required|integer|min:0|max:99']);
        $this->cart->update($data['key'], (int) $data['qty']);
        return $request->wantsJson() ? $this->json() : back();
    }

    protected function json(array $extra = [])
    {
        $lines = $this->cart->lines();
        $subtotal = $this->cart->subtotal();
        $free = Shipping::freeThreshold();
        return response()->json(array_merge([
            'ok' => true,
            'count' => $this->cart->count(),
            'subtotal' => rupiah($subtotal),
            'html' => view('site.shop.partials.drawer', compact('lines', 'subtotal', 'free'))->render(),
        ], $extra));
    }
}
