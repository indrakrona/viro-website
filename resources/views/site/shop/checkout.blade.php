@extends('layouts.site')

@section('content')
@php $locale = app()->getLocale(); $countries = ['ID' => 'Indonesia', 'SG' => 'Singapore', 'MY' => 'Malaysia', 'AU' => 'Australia', 'US' => 'United States', 'GB' => 'United Kingdom', 'NL' => 'Netherlands', 'DE' => 'Germany', 'FR' => 'France', 'JP' => 'Japan', 'AE' => 'United Arab Emirates', 'QA' => 'Qatar', 'MV' => 'Maldives']; @endphp
<div class="wrap shop-page">
    @include('partials.crumbs')
    <h1 data-split>{!! acc($locale === 'id' ? '*Checkout*' : '*Checkout*') !!}</h1>
    @if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
    <form class="co" method="post" action="{{ route('checkout.store') }}" data-checkout data-free="{{ \App\Support\Shop\Shipping::freeThreshold() }}" data-subtotal="{{ $subtotal }}">
        @csrf
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div>
            <fieldset><legend><i>01</i> {{ __('shop.contact') }}</legend>
                <div class="form">
                    <div class="field"><label for="c-name">{{ __('shop.name') }}</label><input id="c-name" name="customer_name" value="{{ old('customer_name') }}" required autocomplete="name"></div>
                    <div class="form-row">
                        <div class="field"><label for="c-email">{{ __('shop.email') }}</label><input id="c-email" type="email" name="customer_email" value="{{ old('customer_email') }}" required autocomplete="email"></div>
                        <div class="field"><label for="c-phone">{{ __('shop.phone') }}</label><input id="c-phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required autocomplete="tel" placeholder="+62"></div>
                    </div>
                </div>
            </fieldset>
            <fieldset><legend><i>02</i> {{ __('shop.delivery') }}</legend>
                <div class="form">
                    <div class="field"><label for="c-country">{{ __('shop.country') }}</label><select id="c-country" name="country" data-country>@foreach ($countries as $k => $v)<option value="{{ $k }}" @selected(old('country', 'ID') === $k)>{{ $v }}</option>@endforeach</select></div>
                    <div class="field"><label for="c-address">{{ __('shop.address') }}</label><input id="c-address" name="address" value="{{ old('address') }}" required autocomplete="street-address"></div>
                    <div class="form-row">
                        <div class="field"><label for="c-city">{{ __('shop.city') }}</label><input id="c-city" name="city" value="{{ old('city') }}" required autocomplete="address-level2"></div>
                        <div class="field"><label for="c-prov">{{ __('shop.province') }}</label><input id="c-prov" name="province" value="{{ old('province') }}" autocomplete="address-level1"></div>
                    </div>
                    <div class="field" style="max-width:220px"><label for="c-postal">{{ __('shop.postal') }}</label><input id="c-postal" name="postal_code" value="{{ old('postal_code') }}" autocomplete="postal-code"></div>
                    <div><span class="opt__label" style="display:block">{{ __('shop.zone') }}</span>
                        <div class="pick">
                            @foreach ($zones as $k => $z)
                                <label><input type="radio" name="shipping_zone" value="{{ $k }}" data-rate="{{ $z['rate'] }}" data-intl="{{ $k === 'international' ? 1 : 0 }}" @checked(old('shipping_zone', 'jabodetabek') === $k)><span>{{ $z[$locale] ?? $z['en'] }}</span><b>{{ rupiah($z['rate']) }}</b></label>
                            @endforeach
                        </div>
                    </div>
                    <div class="field"><label for="c-notes">{{ __('shop.notes') }}</label><textarea id="c-notes" name="notes" rows="2" style="min-height:80px">{{ old('notes') }}</textarea></div>
                </div>
            </fieldset>
            <fieldset><legend><i>03</i> {{ __('shop.payment') }}</legend>
                <div class="pick">
                    @if ($midtrans)
                        <label><input type="radio" name="payment_method" value="midtrans" @checked(old('payment_method', 'midtrans') === 'midtrans')><span>{{ __('shop.pay_midtrans') }}<small>{{ __('shop.pay_midtrans_t') }}</small></span></label>
                    @endif
                    <label><input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method', $midtrans ? 'midtrans' : 'bank_transfer') === 'bank_transfer')><span>{{ __('shop.pay_bank') }}<small>{{ __('shop.pay_bank_t') }}</small></span></label>
                    <label><input type="radio" name="payment_method" value="whatsapp" @checked(old('payment_method') === 'whatsapp')><span>{{ __('shop.pay_wa') }}<small>{{ __('shop.pay_wa_t') }}</small></span></label>
                </div>
            </fieldset>
        </div>
        <aside class="co__box">
            <h2>{{ __('shop.order_summary') }}</h2>
            @foreach ($lines as $l)
                <div class="line" style="grid-template-columns:60px 1fr auto">
                    <span class="line__img"><img src="{{ $l->product->img('cover', 'thumb') ?: ph_img() }}" alt="" loading="lazy"></span>
                    <div><span class="line__name">{{ $l->product->name }}</span><div class="line__meta">{{ $l->colour ? $l->colour.' · ' : '' }}× {{ $l->qty }}</div></div>
                    <span class="line__total">{{ rupiah($l->total) }}</span>
                </div>
            @endforeach
            <div class="sum" style="margin-top:1rem">
                <div><span>{{ __('shop.subtotal') }}</span><span>{{ rupiah($subtotal) }}</span></div>
                <div><span>{{ __('shop.shipping') }}</span><span data-ship-out data-free-label="{{ __('shop.free') }}">—</span></div>
                <div class="sum__total"><span>{{ __('shop.total') }}</span><span data-total-out>{{ rupiah($subtotal) }}</span></div>
            </div>
            <button class="btn" type="submit" style="width:100%;justify-content:center;margin-top:1.4rem">{{ __('shop.place_order') }} @include('partials.icon', ['name' => 'arrow'])</button>
            <p class="small muted" style="margin-top:1rem;text-align:center">🔒 {{ __('shop.secure') }} · {{ __('shop.agree') }}</p>
        </aside>
    </form>
</div>
@endsection
