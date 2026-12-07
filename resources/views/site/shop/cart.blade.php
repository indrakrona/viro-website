@extends('layouts.site')

@section('content')
<div class="wrap shop-page">
    @include('partials.crumbs')
    <h1 data-split>{!! acc(app()->getLocale() === 'id' ? 'Keranjang *Anda.*' : 'Your *bag.*') !!}</h1>
    @if ($errors->has('cart'))<div class="alert">{{ $errors->first('cart') }}</div>@endif
    @if ($lines->isEmpty())
        <p class="lead">{{ __('shop.empty_bag') }}</p>
        <p style="margin-top:2rem"><a class="btn" href="{{ localized_url('shop') }}">{{ __('shop.continue') }} @include('partials.icon', ['name' => 'arrow'])</a></p>
    @else
        <div class="co" data-cart-page>
            <div>@foreach ($lines as $l)@include('site.shop.partials.line', ['l' => $l])@endforeach</div>
            <aside class="co__box">
                <h2>{{ __('shop.order_summary') }}</h2>
                @include('site.shop.partials.freebar', ['subtotal' => $subtotal])
                <div class="sum" style="margin-top:1.2rem">
                    <div><span>{{ __('shop.subtotal') }}</span><span>{{ rupiah($subtotal) }}</span></div>
                    <div><span>{{ __('shop.shipping') }}</span><span>{{ __('shop.calc_at_checkout') }}</span></div>
                    <div class="sum__total"><span>{{ __('shop.total') }}</span><span>{{ rupiah($subtotal) }}</span></div>
                </div>
                <p style="margin-top:1.4rem"><a class="btn" style="width:100%;justify-content:center" href="{{ localized_url('checkout') }}">{{ __('shop.checkout') }} @include('partials.icon', ['name' => 'arrow'])</a></p>
                <p class="small muted" style="text-align:center;margin-top:1rem"><a class="link-arrow" href="{{ localized_url('shop') }}">{{ __('shop.continue') }}</a></p>
            </aside>
        </div>
    @endif
</div>
@endsection
