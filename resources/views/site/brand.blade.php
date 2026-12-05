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
            <div style="grid-column:span 6"><p class="eyebrow">{{ $locale === 'id' ? 'Material' : 'Materials' }}</p><h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! $locale === 'id' ? 'Dirancang untuk <em class="acc">tropis.</em>' : 'Engineered for the <em class="acc">tropics.</em>' !!}</h2></div>
        </div>
        <div class="cards" style="--cols: 3" data-stagger>
            @foreach ($brand->products as $p)@include('partials.product-card', ['p' => $p])@endforeach
        </div>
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
    'heading' => $locale === 'id' ? 'Mari wujudkan *bersama.*' : 'Let’s build it *together.*',
    'text' => $locale === 'id' ? 'Ceritakan proyek Anda, atau minta sampel material untuk studio Anda.' : 'Tell us about your project, or request material samples for your studio.',
    'primary_label' => __('site.start_project'), 'primary_url' => 'contact?type=project',
    'secondary_label' => __('site.request_sample'), 'secondary_url' => 'contact?type=sample',
], 'i' => 'cta'])
@endsection
