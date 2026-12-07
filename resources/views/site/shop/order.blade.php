@extends('layouts.site')

@section('content')
@php
    $locale = app()->getLocale();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
    $waText = urlencode(__('shop.wa_order', ['n' => $order->number, 'total' => rupiah($order->total)]));
    $flow = ['pending', 'paid', 'processing', 'shipped', 'completed'];
    $reached = array_search($order->status, $flow, true);
@endphp
<div class="wrap shop-page">
    <div class="co">
        <div>
            <p class="eyebrow">{{ __('shop.order_no', ['n' => $order->number]) }}</p>
            <h1 style="margin-top:1rem" data-split>{!! acc(__('shop.thanks', ['name' => '*'.explode(' ', $order->customer_name)[0].'*'])) !!}</h1>
            <p class="lead">{{ __('shop.order_received', ['email' => $order->customer_email]) }}</p>
            <div class="order-status">
                @if ($order->status === 'cancelled')
                    <span class="on">{{ __('shop.status.cancelled') }}</span>
                @else
                    @foreach ($flow as $k => $s)<span class="{{ $reached !== false && $k <= $reached ? 'on' : '' }}">{{ __('shop.status.'.$s) }}</span>@endforeach
                @endif
            </div>
            @if ($order->tracking_number)<p><strong>{{ __('shop.tracking') }}:</strong> {{ $order->courier }} {{ $order->tracking_number }}</p>@endif

            @if ($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                @if ($order->payment_method === 'midtrans' && $midtrans && $order->payment_reference)
                    <div class="paybox">
                        <p style="margin:0 0 1rem">{{ __('shop.pay_midtrans') }}</p>
                        <button class="btn" type="button" data-snap="{{ $order->payment_reference }}">{{ __('shop.pay_now') }} · {{ rupiah($order->total) }}</button>
                        <script src="{{ \App\Support\Shop\Midtrans::snapUrl() }}" data-client-key="{{ config('viro.midtrans.client_key') }}" defer></script>
                    </div>
                @elseif ($order->payment_method === 'whatsapp')
                    <div class="paybox"><p style="margin:0 0 1rem">{{ __('shop.pay_wa_t') }}</p><a class="btn" href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'whatsapp']) WhatsApp</a></div>
                @else
                    <div class="paybox">
                        <p style="margin:0">{{ __('shop.pay_instructions') }}</p>
                        <dl>
                            <dt>{{ __('shop.bank') }}</dt><dd>{{ setting('bank_name', 'BCA') }}</dd>
                            <dt>{{ __('shop.account_name') }}</dt><dd>{{ setting('bank_account_name', 'PT Polymindo Permata') }}</dd>
                            <dt>{{ __('shop.account_no') }}</dt><dd>{{ setting('bank_account_number', '— (set in CMS → Site settings → Shop)') }}</dd>
                            <dt>{{ __('shop.amount') }}</dt><dd>{{ rupiah($order->total) }}</dd>
                        </dl>
                        <p style="margin:1.2rem 0 0"><a class="btn btn--sm" href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'whatsapp']) {{ __('shop.send_receipt') }}</a></p>
                    </div>
                @endif
            @endif
            <p style="margin-top:2rem"><a class="link-arrow" href="{{ localized_url('shop') }}">{{ __('shop.continue') }} @include('partials.icon', ['name' => 'arrow'])</a></p>
        </div>
        <aside class="co__box">
            <h2>{{ __('shop.order_summary') }}</h2>
            @foreach ($order->items as $i)
                <div class="line" style="grid-template-columns:60px 1fr auto">
                    <span class="line__img"><img src="{{ $i->product?->img('cover', 'thumb') ?: ph_img() }}" alt="" loading="lazy"></span>
                    <div><span class="line__name">{{ $i->product?->name ?: $i->name }}</span><div class="line__meta">{{ $i->colour ? $i->colour.' · ' : '' }}× {{ $i->quantity }}</div></div>
                    <span class="line__total">{{ rupiah($i->total) }}</span>
                </div>
            @endforeach
            <div class="sum" style="margin-top:1rem">
                <div><span>{{ __('shop.subtotal') }}</span><span>{{ rupiah($order->subtotal) }}</span></div>
                <div><span>{{ __('shop.shipping') }}</span><span class="{{ $order->shipping ? '' : 'free' }}">{{ $order->shipping ? rupiah($order->shipping) : __('shop.free') }}</span></div>
                <div class="sum__total"><span>{{ __('shop.total') }}</span><span>{{ rupiah($order->total) }}</span></div>
            </div>
            <p class="small muted" style="margin-top:1.2rem">{{ $order->customer_name }}<br>{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}<br>{{ $order->country }} · {{ $order->customer_phone }}</p>
        </aside>
    </div>
</div>
@endsection
