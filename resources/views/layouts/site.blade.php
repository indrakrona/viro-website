@php
    $locale = app()->getLocale();
    $basePath = preg_replace('#^id(/|$)#', '', trim(request()->path(), '/'));
    $headerMenu = \App\Models\Menu::at('header');
    $cartCount = app(\App\Support\Shop\Cart::class)->count();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#2f4232">
@include('partials.seo-head')
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="alternate" type="text/plain" title="LLMs" href="{{ url('llms.txt') }}">
@vite(['resources/css/site.css', 'resources/css/shop.css', 'resources/js/site.js', 'resources/js/shop.js'])
@if ($ga = setting('ga4_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $ga }}');</script>
@endif
{!! setting('head_scripts') !!}
</head>
<body class="theme-viroliving" data-hero="{{ ($hero ?? false) ? 1 : 0 }}" data-cart-url="{{ localized_url('cart') }}" data-locale="{{ $locale }}">
<a class="skip" href="#main">{{ __('site.skip') }}</a>

<div class="preloader" aria-hidden="true">
    <div class="preloader__weave"></div>
    <img class="preloader__mark" src="{{ asset('brand/viroliving-logo-reversed.svg') }}" alt="">
</div>

<div class="announce" role="note">
    <span>{!! __('shop.announce_free', ['amount' => rupiah(\App\Support\Shop\Shipping::freeThreshold())]) !!}</span>
    <span>{!! __('shop.announce_world') !!}</span>
    <span>{{ __('shop.announce_pay') }}</span>
</div>

<header class="site-header {{ ($hero ?? false) ? 'is-hero' : '' }}">
    <div class="wrap">
        <a href="{{ localized_url('') }}" class="logo" aria-label="ViroLiving — {{ __('site.home') }}">@include('partials.logo')</a>
        <nav class="nav-main" aria-label="Main">
            @forelse ($headerMenu as $item)
                @php $href = href($item['url'] ?? ''); @endphp
                <a href="{{ $href }}" @if(url()->current() === $href) aria-current="page" @endif>{{ tr($item['label'] ?? '') }}</a>
            @empty
                <a class="is-shop" href="{{ localized_url('shop') }}">{{ __('shop.shop_all') }}</a>
                @foreach ($navCollections as $c)
                    <a href="{{ $c->url() }}" @if(url()->current() === $c->url()) aria-current="page" @endif>{{ $c->name }}</a>
                @endforeach
                <a href="{{ localized_url('our-craft') }}">{{ __('shop.our_craft') }}</a>
            @endforelse
        </nav>
        <div class="header-tools">
            <nav class="lang-switch" aria-label="{{ __('site.language') }}">
                @foreach (config('viro.locales') as $l => $c)
                    <a href="{{ localized_url($basePath, $l) }}" hreflang="{{ $l }}" lang="{{ $l }}" aria-current="{{ $l === $locale ? 'true' : 'false' }}" title="{{ $c['native'] }}">{{ strtoupper($l) }}</a>
                @endforeach
            </nav>
            <button class="icon-btn" data-search-open aria-label="{{ __('site.search') }}">@include('partials.icon', ['name' => 'search'])</button>
            <a class="icon-btn cart-btn" href="{{ localized_url('cart') }}" data-cart-open aria-label="{{ __('shop.bag') }}">@include('partials.icon', ['name' => 'bag'])<span class="cart-btn__n" data-cart-count data-n="{{ $cartCount }}">{{ $cartCount ?: '' }}</span></a>
            <button class="burger" data-menu-toggle aria-expanded="false" aria-controls="site-menu"><span class="burger__lines"></span><span class="burger__label">{{ __('site.menu') }}</span></button>
        </div>
    </div>
</header>

<div class="menu" id="site-menu" aria-hidden="true">
    <div class="wrap menu__grid">
        <ul class="menu__primary">
            <li><a href="{{ localized_url('shop') }}">{{ __('shop.shop_all') }} <small>01</small></a></li>
            <li><a href="{{ localized_url('our-craft') }}">{{ __('shop.our_craft') }} <small>02</small></a></li>
            <li><a href="{{ localized_url('journal') }}">{{ __('site.journal') }} <small>03</small></a></li>
            <li><a href="{{ localized_url('showroom') }}">{{ __('shop.showroom') }} <small>04</small></a></li>
            <li><a href="{{ localized_url('contact') }}">{{ __('site.contact') }} <small>05</small></a></li>
        </ul>
        <div>
            <p class="eyebrow" style="color:#C7D89A;margin-bottom:1.2rem">{{ __('shop.collections') }}</p>
            <div class="menu__brands">
                @foreach ($navCollections as $c)
                    <a class="menu-coll" href="{{ $c->url() }}"><img src="{{ $c->img('cover', 'card') ?: ph_img() }}" alt="" loading="lazy"><span>{{ $c->name }}</span></a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="wrap menu__foot">
        <span>{{ tsetting('tagline', 'Handcrafted for tropical homes.') }}</span>
        <nav class="lang-switch" aria-label="{{ __('site.language') }}">@foreach (config('viro.locales') as $l => $c)<a href="{{ localized_url($basePath, $l) }}" hreflang="{{ $l }}" aria-current="{{ $l === $locale ? 'true' : 'false' }}">{{ $c['native'] }}</a>@endforeach</nav>
        <span><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp +{{ $wa }}</a></span>
    </div>
</div>

<div class="search-ov" role="dialog" aria-modal="true" aria-label="{{ __('site.search') }}" data-endpoint="{{ localized_url('search') }}" data-none="{{ __('site.search_none') }}">
    <div class="search-ov__panel">
        <form action="{{ localized_url('search') }}" class="wrap" style="padding:0">
            <label class="sr-only" for="q-ov">{{ __('site.search') }}</label>
            <input id="q-ov" name="q" type="search" placeholder="{{ __('shop.search_placeholder') }}" autocomplete="off">
        </form>
        <div class="search-ov__results"></div>
    </div>
</div>

<main id="main">
    @yield('content')
</main>

@include('partials.footer')

<aside class="drawer" id="cart-drawer" aria-hidden="true" aria-label="{{ __('shop.bag') }}">
    <div class="drawer__shade" data-cart-close></div>
    <div class="drawer__panel" role="dialog" aria-modal="true">
        <div class="drawer__head"><h2>{{ __('shop.your_bag') }}</h2><button class="icon-btn" data-cart-close aria-label="{{ __('site.close') }}">@include('partials.icon', ['name' => 'close'])</button></div>
        <div class="drawer__body" data-cart-body></div>
        <div class="drawer__foot" data-cart-foot></div>
    </div>
</aside>
<div class="toast" role="status" aria-live="polite"></div>

<div class="cursor" aria-hidden="true"></div>
<div class="lightbox" role="dialog" aria-modal="true" aria-label="Gallery">
    <img src="" alt="">
    <p class="lightbox__cap"></p>
    <button class="lb-close" aria-label="{{ __('site.close') }}">@include('partials.icon', ['name' => 'close'])</button>
    <button class="lb-prev" aria-label="{{ __('site.prev') }}">@include('partials.icon', ['name' => 'left'])</button>
    <button class="lb-next" aria-label="{{ __('site.next') }}">@include('partials.icon', ['name' => 'right'])</button>
</div>
{!! setting('body_scripts') !!}
</body>
</html>
