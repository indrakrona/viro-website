<?php

namespace App\Support\Shop;

use App\Models\Product;
use Illuminate\Support\Collection;

/** Session cart. Lines are keyed by product id + colour. */
class Cart
{
    protected const KEY = 'viroliving.cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $qty = 1, ?string $colour = null): void
    {
        $lines = $this->raw();
        $key = $product->id.'|'.($colour ?? '');
        $current = $lines[$key]['qty'] ?? 0;
        $lines[$key] = ['product_id' => $product->id, 'colour' => $colour, 'qty' => min(99, $current + max(1, $qty))];
        session([self::KEY => $lines]);
    }

    public function update(string $key, int $qty): void
    {
        $lines = $this->raw();
        if ($qty <= 0) {
            unset($lines[$key]);
        } elseif (isset($lines[$key])) {
            $lines[$key]['qty'] = min(99, $qty);
        }
        session([self::KEY => $lines]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('qty');
    }

    /** Lines with live product data; lines whose product vanished are dropped. */
    public function lines(): Collection
    {
        $raw = $this->raw();
        $products = Product::with('media')->whereIn('id', collect($raw)->pluck('product_id'))->where('is_active', true)->get()->keyBy('id');
        return collect($raw)->map(function ($l, $key) use ($products) {
            $p = $products->get($l['product_id']);
            if (! $p) {
                return null;
            }
            return (object) ['key' => $key, 'product' => $p, 'colour' => $l['colour'], 'qty' => $l['qty'], 'price' => $p->price, 'total' => $p->price * $l['qty']];
        })->filter()->values();
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('total');
    }

    public function weight(): int
    {
        return (int) $this->lines()->sum(fn ($l) => $l->product->weight_grams * $l->qty);
    }
}
