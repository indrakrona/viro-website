<section class="section--tight" style="padding-top:0">
    <div class="wrap">
        <div class="trust">
            <div><b>{{ __('shop.trust_hand') }}</b>{{ __('shop.trust_hand_t') }}</div>
            <div><b>{{ __('shop.trust_fibre') }}</b>{{ __('shop.trust_fibre_t') }}</div>
            <div><b>{{ __('shop.trust_ship') }}</b>{{ __('shop.trust_ship_t', ['amount' => rupiah(\App\Support\Shop\Shipping::freeThreshold())]) }}</div>
            <div><b>{{ __('shop.trust_pay') }}</b>{{ __('shop.trust_pay_t') }}</div>
        </div>
    </div>
</section>
