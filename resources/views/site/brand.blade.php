@extends('layouts.site', ['hero' => true, 'theme' => $brand->slug])

@section('content')
@php
    $locale = app()->getLocale();
    $isExp = $brand->slug === 'experience';
    $fallback = ['virobuild' => 'intercontinental-aerial', 'virofab' => 'salone-2026-furniture', 'viroliving' => 'noema-swing', 'experience' => 'pavilion-opening-ikat'][$brand->slug] ?? 'waldorf-aerial';
    $logoRev = $brand->img('logo_reversed', 'card') ?: asset('brand/'.($isExp ? 'viro-experience-logo-cream' : $brand->slug.'-logo-reversed').'.svg');
    $video = $brand->getFirstMediaUrl('video');
@endphp

<section class="brand-hero">
    <div class="brand-hero__media">
        @if ($video)
            <video src="{{ $video }}" poster="{{ $brand->img('cover', 'hero') }}" autoplay muted loop playsinline></video>
        @else
            <img src="{{ $brand->img('cover', 'hero') ?: ph_img($fallback) }}" alt="{{ $brand->imgAlt() }}" fetchpriority="high">
        @endif
    </div>
    <div class="brand-hero__shade"></div>
    <div class="wrap brand-hero__in">
        @include('partials.crumbs')
        <img class="brand-hero__logo" src="{{ $logoRev }}" alt="{{ $brand->name }}" data-hero-fade>
        <h1 class="h1" data-split>{!! acc($brand->tagline ?: $brand->name) !!}</h1>
        @if ($brand->role_line)<p class="brand-hero__role" data-hero-fade>{{ $brand->role_line }}</p>@endif
        @if ($brand->cta_label)
        <p data-hero-fade style="margin-top:2rem;display:flex;gap:.8rem;flex-wrap:wrap">
            <a class="btn btn--light" href="{{ href($brand->cta_url) }}" @if(str_starts_with((string) $brand->cta_url, 'http')) target="_blank" rel="noopener" @endif>{{ $brand->cta_label }} @include('partials.icon', ['name' => str_starts_with((string) $brand->cta_url, 'http') ? 'arrow-ul' : 'arrow'])</a>
            @if ($brand->cta2_label)<a class="btn btn--ghost" href="{{ href($brand->cta2_url) }}" @if(str_starts_with((string) $brand->cta2_url, 'http')) target="_blank" rel="noopener" @endif>{{ $brand->cta2_label }}</a>@endif
        </p>
        @endif
    </div>
    <div class="brand-hero__bar">
        <div class="wrap">
            <span class="endorse"><img src="{{ asset('brand/viro-logo-cream.svg') }}" alt="Viro">{{ $locale === 'id' ? 'Bagian dari ekosistem Viro' : 'Part of the Viro ecosystem' }}</span>
            @if ($brand->audience)<span>{{ $brand->audience }}</span>@endif
            <span class="scroll-cue"><i></i>{{ __('site.scroll') }}</span>
        </div>
    </div>
</section>

@if ($brand->intro)
<section class="section">
    <div class="wrap statement-wrap">
        <div><p class="eyebrow">{{ $brand->name }}</p></div>
        <div>
            <p class="statement" data-statement>{!! acc($brand->intro) !!}</p>
        </div>
    </div>
</section>
@endif

@if (! empty($brand->pillars))
<section class="section section--tight" style="padding-top:0">
    <div class="wrap">
        <div class="pillars" style="--n: {{ min(4, count($brand->pillars)) }}" data-stagger>
            @foreach ($brand->pillars as $k => $pl)
                <div class="pillar"><span class="pillar__n">{{ ['i', 'ii', 'iii', 'iv'][$k] ?? $k + 1 }}</span><h3>{{ $pl['title'] ?? '' }}</h3><p>{{ $pl['text'] ?? '' }}</p></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<div class="weave-band weave-band--brown" style="background:var(--deep)" aria-hidden="true"><div class="weave" data-weave data-mode="step" data-stroke="{{ $brand->slug === 'viroliving' ? '#9DBB6A' : ($isExp ? '#8f8a83' : '#B98A58') }}"></div></div>

@if ($brand->products->isNotEmpty())
<section class="section section--cream">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(40px,5vw,72px)">
            <div style="grid-column:span 6"><p class="eyebrow">{{ ['virofab' => $locale === 'id' ? 'Lini produk' : 'Product lines', 'viroliving' => $locale === 'id' ? 'Koleksi' : 'Collections'][$brand->slug] ?? ($locale === 'id' ? 'Material' : 'Materials') }}</p><h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! $brand->products_heading ? acc($brand->products_heading) : ($locale === 'id' ? 'Dirancang untuk <em class="acc">tropis.</em>' : 'Engineered for the <em class="acc">tropics.</em>') !!}</h2></div>
            @if ($brand->shop_url)
            <div style="grid-column:8/span 5;align-self:end;display:flex;flex-direction:column;gap:1rem;align-items:flex-start">
                <a class="btn" href="{{ $brand->shop_url }}" target="_blank" rel="noopener">{{ $brand->cta_label ?: __('site.shop_online') }} @include('partials.icon', ['name' => 'arrow-ul'])</a>
                @if (! empty($brand->social))<p class="small muted" style="margin:0">{{ __('site.also_on') }} @foreach ($brand->social as $s)@if(! empty($s['url']))<a href="{{ $s['url'] }}" target="_blank" rel="noopener" style="text-decoration:underline;text-underline-offset:.2em">{{ $s['label'] ?? '' }}</a>@if(! $loop->last) · @endif @endif @endforeach</p>@endif
            </div>
            @endif
        </div>
        <div class="cards" style="--cols: 3" data-stagger>
            @foreach ($brand->products as $p)@include('partials.product-card', ['p' => $p])@endforeach
        </div>
    </div>
</section>
@endif

@if (($gal = $brand->getMedia('gallery'))->isNotEmpty())
<section class="section section--tight">
    <div class="wrap">
        <div class="masonry">
            @foreach ($gal as $m)
                <figure data-reveal><a href="{{ $m->hasGeneratedConversion('hero') ? $m->getUrl('hero') : $m->getUrl() }}" data-lightbox="brand" data-cursor="+"><img src="{{ $m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl() }}" alt="{{ tr($m->getCustomProperty('alt')) ?: $brand->name }}" loading="lazy"></a></figure>
            @endforeach
        </div>
        @if ($brand->shop_url)<p style="margin-top:2rem;text-align:center"><a class="link-arrow" href="{{ $brand->shop_url }}" target="_blank" rel="noopener">{{ __('site.shop_online') }} @include('partials.icon', ['name' => 'arrow-ul'])</a></p>@endif
    </div>
</section>
@endif

@if ($brand->body)
<section class="section">
    <div class="wrap grid-12">
        <div style="grid-column:span 4"><p class="eyebrow">{{ __('site.at_a_glance') }}</p>
            @if (! empty($brand->facts))
            <dl class="facts" style="margin-top:1.6rem">@foreach ($brand->facts as $f)<div><dt>{{ $f['label'] ?? '' }}</dt><dd>{{ $f['value'] ?? '' }}</dd></div>@endforeach</dl>
            @endif
        </div>
        <div class="prose" style="grid-column:6/span 7" data-reveal>{!! $brand->body !!}</div>
    </div>
</section>
@endif

@foreach ($brand->localBlocks() as $i => $block)
    @includeIf('site.blocks.'.$block['type'], ['d' => $block['data'] ?? [], 'i' => $i, 'isFirst' => false, 'page' => null])
@endforeach

@if ($isExp || $brand->venues->isNotEmpty())
    @include('site.blocks.venues', ['d' => ['eyebrow' => 'Pavilion · Avenue · Space', 'heading' => $locale === 'id' ? 'Lihat. Rasakan. *Terhubung.*' : 'See. Feel. *Connect.*', 'text' => $brand->summary], 'i' => 'v'])
@endif

@if ($projects->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,72px)">
            <div><p class="eyebrow">{{ __('site.projects') }}</p><h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! $locale === 'id' ? 'Terpasang di <em class="acc">seluruh dunia.</em>' : 'Installed around <em class="acc">the world.</em>' !!}</h2></div>
            <a class="link-arrow" href="{{ localized_url('projects') }}?brand={{ $brand->slug }}">{{ __('site.view_all') }} @include('partials.icon', ['name' => 'arrow'])</a>
        </div>
        <div class="cards" data-stagger>@foreach ($projects->take(6) as $p)@include('partials.project-card', ['p' => $p])@endforeach</div>
    </div>
</section>
@endif

@if ($faqs->isNotEmpty())
<section class="section section--cream">
    <div class="wrap grid-12">
        <div style="grid-column:span 4"><p class="eyebrow">FAQ</p><h2 class="h2" style="margin-top:1rem;color:var(--deep)">{{ __('site.faq') }}</h2></div>
        <div class="faq" style="grid-column:6/span 7">
            @foreach ($faqs as $f)<details @if($loop->first) open @endif><summary>{{ $f->question }}<i></i></summary><div class="faq__a prose">{!! $f->answer !!}</div></details>@endforeach
        </div>
    </div>
</section>
@endif

<section class="section section--tight">
    <div class="wrap">
        <p class="eyebrow" style="margin-bottom:2rem">{{ $locale === 'id' ? 'Satu ekosistem' : 'One ecosystem' }}</p>
        <div class="sibling-brands">
            @foreach ($siblings as $s)
                <a class="sib" href="{{ $s->url() }}">
                    <img src="{{ $s->img('logo', 'card') ?: asset('brand/'.($s->slug === 'experience' ? 'viro-experience-logo-black' : $s->slug.'-logo-color').'.svg') }}" alt="{{ $s->name }}" loading="lazy">
                    <p>{{ plain($s->role_line ?: $s->tagline) }}</p>
                    <span class="link-arrow">{{ __('site.discover') }} @include('partials.icon', ['name' => 'arrow'])</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('site.blocks.cta', ['d' => [
    'eyebrow' => $brand->name,
    'heading' => $brand->cta_heading ?: ($locale === 'id' ? 'Mari wujudkan *bersama.*' : 'Let’s build it *together.*'),
    'text' => $brand->cta_text ?: ($locale === 'id' ? 'Ceritakan proyek Anda, atau minta sampel material untuk studio Anda.' : 'Tell us about your project, or request material samples for your studio.'),
    'primary_label' => $brand->cta_label ?: __('site.start_project'), 'primary_url' => $brand->cta_url ?: 'contact?type=project',
    'secondary_label' => $brand->cta_label ? $brand->cta2_label : __('site.request_sample'), 'secondary_url' => $brand->cta_label ? $brand->cta2_url : 'contact?type=sample',
], 'i' => 'cta'])
@endsection
