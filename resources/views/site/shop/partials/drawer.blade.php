@if ($lines->isEmpty())
    <div class="empty"><p>{{ __('shop.empty_bag') }}</p><a class="btn btn--sm" href="{{ localized_url('shop') }}">{{ __('shop.continue') }}</a></div>
@else
    @foreach ($lines as $l)@include('site.shop.partials.line', ['l' => $l])@endforeach
@endif
<template data-foot>
@if ($lines->isNotEmpty())
    @include('site.shop.partials.freebar', ['subtotal' => $subtotal])
    <div class="sum"><div class="sum__total"><span>{{ __('shop.subtotal') }}</span><span>{{ rupiah($subtotal) }}</span></div></div>
    <a class="btn" href="{{ localized_url('checkout') }}">{{ __('shop.checkout') }} @include('partials.icon', ['name' => 'arrow'])</a>
    <a class="link-arrow" style="justify-self:center" href="{{ localized_url('cart') }}">{{ __('shop.view_bag') }}</a>
@endif
</template>
