<?php

namespace App\Support\Shop;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

/** Midtrans Snap (QRIS, e-wallets, virtual accounts, cards). Active only when MIDTRANS_SERVER_KEY is set. */
class Midtrans
{
    public static function enabled(): bool
    {
        return filled(config('viro.midtrans.server_key')) && filled(config('viro.midtrans.client_key'));
    }

    public static function snapUrl(): string
    {
        return config('viro.midtrans.production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public static function snapToken(Order $order): string
    {
        $base = config('viro.midtrans.production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
        $items = $order->items->map(fn ($i) => ['id' => (string) ($i->sku ?: $i->product_id), 'price' => (int) $i->price, 'quantity' => (int) $i->quantity, 'name' => mb_substr($i->name, 0, 50)])->values()->all();
        if ($order->shipping > 0) {
            $items[] = ['id' => 'shipping', 'price' => (int) $order->shipping, 'quantity' => 1, 'name' => 'Delivery'];
        }
        $res = Http::withBasicAuth(config('viro.midtrans.server_key'), '')->acceptJson()->post($base.'/snap/v1/transactions', [
            'transaction_details' => ['order_id' => $order->number, 'gross_amount' => (int) $order->total],
            'item_details' => $items,
            'customer_details' => ['first_name' => $order->customer_name, 'email' => $order->customer_email, 'phone' => $order->customer_phone],
            'callbacks' => ['finish' => $order->url()],
        ])->throw();
        return (string) $res->json('token');
    }

    public static function validSignature(array $p): bool
    {
        $key = (string) config('viro.midtrans.server_key');
        if ($key === '' || empty($p['signature_key'])) {
            return false;
        }
        $expected = hash('sha512', ($p['order_id'] ?? '').($p['status_code'] ?? '').($p['gross_amount'] ?? '').$key);
        return hash_equals($expected, (string) $p['signature_key']);
    }
}
