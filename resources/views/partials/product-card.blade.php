@php
    $imgs = $p->getMedia('cover')->merge($p->getMedia('gallery'));
    $main = $imgs->get(0); $alt2 = $imgs->get(1);
    $u = fn ($m) => $m ? ($m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl()) : null;
    $soldOut = ! $p->inStock();
    $badge = $p->onSale() ? 'sale' : $p->badge;
    $colours = $p->colourOptions();
@endphp
<article class="prod {{ $soldOut ? 'prod--soldout' : '' }}">
    <a class="prod__img" href="{{ $p->url() }}" data-soldout="{{ __('shop.sold_out') }}" data-cursor="{{ __('site.view_product') }}">
        <img src="{{ $u($main) ?: ph_img() }}" alt="{{ $p->imgAlt() }}" loading="lazy" width="900" height="900">
        @if ($alt2)<img class="alt" src="{{ $u($alt2) }}" alt="" loading="lazy" width="900" height="900">@endif
    </a>
    @if ($badge && ! $soldOut)<span class="prod__badge {{ $badge === 'sale' ? 'prod__badge--sale' : '' }}">{{ __('shop.'.$badge) }}</span>@endif
    @unless ($soldOut)
        <button class="prod__add" type="button" data-add="{{ $p->id }}" @if($colours) data-colour="{{ $colours[0]['name'] }}" @endif aria-label="{{ __('shop.quick_add', ['name' => $p->name]) }}">@include('partials.icon', ['name' => 'plus'])</button>
    @endunless
    <div class="prod__body">
        @if (($showColl ?? false) && $p->collection)<span class="prod__coll">{{ $p->collection->name }}</span>@endif
        <a class="prod__name" href="{{ $p->url() }}">{{ $p->name }}</a>
        <div class="prod__row">
            <span class="price">{{ rupiah($p->price) }}@if($p->onSale())<s>{{ rupiah($p->compare_at_price) }}</s>@endif</span>
            @if (count($colours) > 1)<span class="dots" aria-label="{{ count($colours) }} {{ __('shop.colour') }}">@foreach (array_slice($colours, 0, 4) as $c)<i style="background:{{ $c['hex'] }}" title="{{ $c['name'] }}"></i>@endforeach</span>@endif
        </div>
    </div>
</article>
