@extends('layouts.site', ['hero' => (bool) $collection])

@section('content')
@php $locale = app()->getLocale(); $base = $collection ? $collection->url() : localized_url('shop'); @endphp
@if ($collection)
<section class="coll-banner">
    <div class="coll-banner__media" data-parallax="14"><img src="{{ $collection->img('cover', 'hero') ?: ph_img() }}" alt="{{ $collection->imgAlt() }}" fetchpriority="high"></div>
    <div class="wrap">
        @include('partials.crumbs')
        <h1 class="h1" data-split>{!! acc($collection->tagline ?: $collection->name) !!}</h1>
        @if ($collection->description)<p class="lead" data-hero-fade>{{ strip_tags($collection->description) }}</p>@endif
    </div>
</section>
@else
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D9DEC4"></div>
    <div class="wrap shop-head">
        <div>
            @include('partials.crumbs')
            <h1 class="h1" data-split>{!! acc($locale === 'id' ? 'Semua *koleksi.*' : 'The whole *collection.*') !!}</h1>
        </div>
        <p class="lead" data-hero-fade>{{ $locale === 'id' ? 'Keranjang, tas, dan peralatan saji yang dianyam tangan dari serat Viro — tahan lama, tahan cuaca, dan dapat didaur ulang.' : 'Baskets, bags and tableware handwoven from Viro fibre — made to last, weatherproof and recyclable.' }}</p>
    </div>
</section>
@endif

<section class="section" style="padding-top:{{ $collection ? 'clamp(32px,4vw,56px)' : '0' }}">
    <div class="wrap">
        <div class="toolbar">
            <div class="chips" role="navigation" aria-label="{{ __('shop.collections') }}">
                <a class="chip {{ $collection ? '' : 'is-active' }}" href="{{ localized_url('shop') }}">{{ __('shop.all') }}</a>
                @foreach ($navCollections as $c)
                    <a class="chip {{ $collection?->id === $c->id ? 'is-active' : '' }}" href="{{ $c->url() }}">{{ $c->name }}<sup>{{ $c->products_count }}</sup></a>
                @endforeach
            </div>
            <form method="get" action="{{ $base }}" class="small" style="display:flex;gap:.6rem;align-items:center">
                <span class="muted">{{ __('shop.showing', ['n' => $products->count()]) }} ·</span>
                <label for="sort" class="muted">{{ __('shop.sort') }}</label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    @foreach (['featured' => 'sort_featured', 'new' => 'sort_new', 'price-asc' => 'sort_low', 'price-desc' => 'sort_high'] as $v => $k)
                        <option value="{{ $v }}" @selected($sort === $v)>{{ __('shop.'.$k) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        @if ($products->isEmpty())
            <p class="empty">{{ __('shop.nothing') }}</p>
        @else
            <div class="prod-grid" data-stagger>
                @foreach ($products as $p)@include('partials.product-card', ['p' => $p, 'showColl' => ! $collection])@endforeach
            </div>
        @endif
    </div>
</section>
@include('site.shop.partials.trust')
@endsection
