@extends('layouts.site')

@section('content')
@php
    $locale = app()->getLocale();
    $imgs = $product->images() ?: [['url' => ph_img(), 'card' => ph_img(), 'thumb' => ph_img(), 'alt' => $product->name]];
    $colours = $product->colourOptions();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
    $waText = urlencode(__('shop.wa_product', ['name' => $product->name, 'url' => $product->url()]));
    $details = $product->details ?: [];
    $low = $product->track_stock && $product->stock > 0 && $product->stock <= 5;
@endphp
<div class="wrap pdp">
    <div class="gallery" data-gallery>
        <div class="gallery__thumbs" role="tablist" aria-label="{{ $product->name }}">
            @foreach ($imgs as $k => $im)
                <button type="button" data-src="{{ $im['url'] }}" data-alt="{{ $im['alt'] }}" aria-current="{{ $k === 0 ? 'true' : 'false' }}" aria-label="{{ $k + 1 }} / {{ count($imgs) }}"><img src="{{ $im['thumb'] }}" alt="" loading="lazy"></button>
            @endforeach
        </div>
        <figure class="gallery__main" data-lightbox style="margin:0">
            <img src="{{ $imgs[0]['url'] }}" alt="{{ $imgs[0]['alt'] }}" fetchpriority="high" width="900" height="900">
            <span class="gallery__hint">⤢ {{ $locale === 'id' ? 'Perbesar anyaman' : 'Zoom into the weave' }}</span>
        </figure>
    </div>

    <div class="buy">
        @include('partials.crumbs')
        @if ($product->collection)<a class="eyebrow" href="{{ $product->collection->url() }}">{{ $product->collection->name }}</a>@endif
        <h1 data-split>{{ $product->name }}</h1>
        @if ($product->tagline)<p class="buy__tag">{{ $product->tagline }}</p>@endif
        <div class="buy__price" data-price>{{ rupiah($product->price) }}@if($product->onSale())<s>{{ rupiah($product->compare_at_price) }}</s>@endif</div>
        <p class="buy__note">{{ $locale === 'id' ? 'Harga sudah termasuk PPN · ongkir dihitung saat checkout' : 'Price includes VAT · delivery calculated at checkout' }}</p>

        <form action="{{ route('cart.add') }}" method="post" data-add-form>
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @if ($colours)
                <div class="opt">
                    <div class="opt__label">{{ __('shop.colour') }}:<b data-colour-label>{{ $colours[0]['name'] }}</b></div>
                    <div class="swatch-radio">
                        @foreach ($colours as $k => $c)
                            <input type="radio" name="colour" id="c{{ $k }}" value="{{ $c['name'] }}" @checked($k === 0)><label for="c{{ $k }}" style="background:{{ $c['hex'] }}" title="{{ $c['name'] }}"><span class="sr-only">{{ $c['name'] }}</span></label>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="buy__row">
                <div class="qty" data-qty><button type="button" data-step="-1" aria-label="−">−</button><input type="number" name="qty" value="1" min="1" max="99" aria-label="{{ __('shop.quantity') }}"><button type="button" data-step="1" aria-label="+">+</button></div>
                @if ($product->inStock())
                    <button class="btn" type="submit">{{ __('shop.add') }} · <span data-line-total>{{ rupiah($product->price) }}</span></button>
                @else
                    <button class="btn" type="button" disabled style="opacity:.5">{{ __('shop.sold_out') }}</button>
                @endif
            </div>
        </form>
        <a class="wa-btn" href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'whatsapp']) {{ __('shop.ask_wa') }}</a>
        @if (! $product->inStock())
            <p class="stock stock--out">{{ __('shop.out_of_stock') }}</p>
        @elseif ($low)
            <p class="stock">{{ __('shop.low_stock', ['n' => $product->stock]) }} · {{ __('shop.perk_ship') }}</p>
        @else
            <p class="stock">{{ __('shop.in_stock') }}</p>
        @endif

        <div class="perks">
            <div><b>{{ __('shop.perk_ship') }}</b>{{ __('shop.perk_ship_t') }}</div>
            <div><b>{{ __('shop.perk_world') }}</b>{{ __('shop.perk_world_t') }}</div>
            <div><b>{{ __('shop.perk_returns') }}</b>{{ __('shop.perk_returns_t') }}</div>
            <div><b>{{ __('shop.perk_store') }}</b>{{ __('shop.perk_store_t') }}</div>
        </div>

        <div class="acc-list">
            @if ($product->description)
                <details open><summary>{{ __('shop.details') }}</summary><div class="prose">{!! $product->description !!}</div></details>
            @endif
            <details @if(! $product->description) open @endif><summary>{{ __('shop.made_by_hand') }}</summary>
                <div class="prose"><p>{{ __('shop.handmade_text') }}</p><p><strong>{{ __('shop.material') }}:</strong> {{ __('shop.material_text') }}</p></div>
            </details>
            @if ($details || $product->sku)
                <details><summary>{{ $locale === 'id' ? 'Spesifikasi' : 'Specifications' }}</summary>
                    <table class="spec-table">
                        @foreach ($details as $row)@if(! empty($row['label']))<tr><th>{{ $row['label'] }}</th><td>{{ $row['value'] ?? '' }}</td></tr>@endif @endforeach
                        @if ($product->sku)<tr><th>SKU</th><td>{{ $product->sku }}</td></tr>@endif
                    </table>
                </details>
            @endif
            <details><summary>{{ __('shop.care') }}</summary><div class="prose"><p>{{ $product->care ?: __('shop.care_default') }}</p></div></details>
            <details><summary>{{ __('shop.shipping_returns') }}</summary><div class="prose"><p>{{ $locale === 'id'
                ? 'Pesanan dikemas dalam 1–2 hari kerja. Gratis ongkir di Indonesia untuk belanja di atas '.rupiah(\App\Support\Shop\Shipping::freeThreshold()).'. Pengiriman internasional tersedia; ongkos dihitung saat checkout. Retur dalam 14 hari untuk produk yang belum dipakai di Indonesia.'
                : 'Orders are packed within 1–2 working days. Free delivery in Indonesia over '.rupiah(\App\Support\Shop\Shipping::freeThreshold()).'. International delivery is available and calculated at checkout. Unused pieces can be returned within 14 days in Indonesia.' }}</p></div></details>
        </div>
        @if ($product->summary)
            <div class="glance" style="margin-top:1.6rem;background:var(--olive-soft)"><h2>{{ __('site.at_a_glance') }}</h2><p>{{ $product->summary }}</p></div>
        @endif
    </div>
</div>

<div class="buybar" data-buybar>
    <span class="buybar__p">{{ rupiah($product->price) }}</span>
    @if ($product->inStock())<button class="btn" type="button" data-buybar-add>{{ __('shop.add') }}</button>@endif
</div>

@if ($related->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(32px,4vw,56px);align-items:end">
            <div style="grid-column:span 8">
                <p class="eyebrow">{{ $product->collection ? __('shop.from_collection', ['name' => $product->collection->name]) : __('shop.related') }}</p>
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split>{!! acc(__('shop.related')) !!}</h2>
            </div>
            @if ($product->collection)<div style="grid-column:10/span 3;justify-self:end"><a class="link-arrow" href="{{ $product->collection->url() }}">{{ __('shop.shop_all') }} @include('partials.icon', ['name' => 'arrow'])</a></div>@endif
        </div>
        <div class="prod-grid" data-stagger>@foreach ($related as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
    </div>
</section>
@endif
@include('site.shop.partials.trust')
@endsection
