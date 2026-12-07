<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Seo\Seo;
use App\Support\Shop\Cart;
use App\Support\Shop\Midtrans;
use App\Support\Shop\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct(protected Cart $cart, protected Seo $seo) {}

    public function show()
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect(localized_url('cart'));
        }
        $this->seo->set(['title' => __('shop.checkout'), 'noindex' => true])->crumb(__('shop.checkout'), localized_url('checkout'));
        return view('site.shop.checkout', [
            'lines' => $lines, 'subtotal' => $this->cart->subtotal(), 'zones' => Shipping::zones(),
            'midtrans' => Midtrans::enabled(),
        ]);
    }

    public function store(Request $request)
    {
        $methods = ['bank_transfer', 'whatsapp'];
        if (Midtrans::enabled()) {
            $methods[] = 'midtrans';
        }
        $data = $request->validate([
            'customer_name' => 'required|string|max:120', 'customer_email' => 'required|email|max:160', 'customer_phone' => 'required|string|max:40',
            'address' => 'required|string|max:400', 'city' => 'required|string|max:120', 'province' => 'nullable|string|max:120',
            'postal_code' => 'nullable|string|max:12', 'country' => 'required|string|size:2',
            'shipping_zone' => 'required|in:'.implode(',', array_keys(Shipping::zones())),
            'payment_method' => 'required|in:'.implode(',', $methods), 'notes' => 'nullable|string|max:1000',
        ]);
        if ($request->filled('website')) {
            abort(422);
        }

        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect(localized_url('cart'));
        }

        $order = DB::transaction(function () use ($data, $lines) {
            $problems = [];
            foreach ($lines as $l) {
                $p = Product::lockForUpdate()->find($l->product->id);
                if (! $p || ! $p->is_active || ! $p->inStock($l->qty)) {
                    $problems[] = $l->product->name;
                }
            }
            if ($problems) {
                return $problems;
            }
            $subtotal = (int) $lines->sum('total');
            $shipping = Shipping::cost($data['shipping_zone'], $subtotal);
            $order = Order::create($data + [
                'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping,
                'locale' => app()->getLocale(), 'status' => 'pending', 'payment_status' => 'unpaid',
            ]);
            foreach ($lines as $l) {
                $order->items()->create([
                    'product_id' => $l->product->id, 'name' => $l->product->getTranslation('name', 'en'), 'sku' => $l->product->sku,
                    'colour' => $l->colour, 'price' => $l->price, 'quantity' => $l->qty, 'total' => $l->total,
                ]);
                if ($l->product->track_stock) {
                    Product::whereKey($l->product->id)->decrement('stock', $l->qty);
                }
            }
            return $order;
        });

        if (is_array($order)) {
            return redirect(localized_url('cart'))->withErrors(['cart' => __('shop.stock_changed', ['items' => implode(', ', $order)])]);
        }

        $this->cart->clear();
        $this->notify($order);

        if ($order->payment_method === 'midtrans') {
            try {
                $order->update(['payment_reference' => Midtrans::snapToken($order->load('items'))]);
            } catch (\Throwable $e) {
                report($e);
            }
        }
        return redirect($order->url());
    }

    public function order(string $token)
    {
        $order = Order::where('token', $token)->with('items.product.media')->firstOrFail();
        $this->seo->set(['title' => __('shop.order_no', ['n' => $order->number]), 'noindex' => true]);
        return view('site.shop.order', ['order' => $order, 'midtrans' => Midtrans::enabled()]);
    }

    /** Midtrans HTTP notification (payment status webhook). */
    public function midtrans(Request $request)
    {
        $p = $request->all();
        if (! Midtrans::validSignature($p)) {
            abort(403);
        }
        $order = Order::where('number', $p['order_id'] ?? '')->firstOrFail();
        $status = $p['transaction_status'] ?? '';
        if (in_array($status, ['capture', 'settlement'], true) && ($p['fraud_status'] ?? 'accept') === 'accept') {
            $order->update(['payment_status' => 'paid', 'status' => $order->status === 'pending' ? 'paid' : $order->status, 'paid_at' => now()]);
        } elseif (in_array($status, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $order->update(['payment_status' => 'failed']);
        }
        return response()->json(['ok' => true]);
    }

    protected function notify(Order $order): void
    {
        try {
            $to = setting('order_email') ?: setting('contact_email');
            $body = "New ViroLiving order {$order->number}\n\n".$order->items->map(fn ($i) => "{$i->quantity} × {$i->name}".($i->colour ? " ({$i->colour})" : '').' — '.rupiah($i->total))->implode("\n")
                ."\n\nTotal: ".rupiah($order->total)."\nCustomer: {$order->customer_name} · {$order->customer_email} · {$order->customer_phone}\n"
                ."{$order->address}, {$order->city} {$order->postal_code} ({$order->country})\nPayment: {$order->payment_method}\n\n".url('admin/orders/'.$order->id.'/edit');
            if ($to) {
                Mail::raw($body, fn ($m) => $m->to($to)->subject('New order '.$order->number));
            }
            Mail::raw(__('shop.order_received', ['email' => $order->customer_email])."\n\n".$body."\n\n".$order->url(), fn ($m) => $m->to($order->customer_email)->subject('ViroLiving — '.__('shop.order_no', ['n' => $order->number])));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
