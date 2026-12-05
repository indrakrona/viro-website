@extends('layouts.site', ['hero' => true, 'theme' => 'experience'])

@section('content')
@php $locale = app()->getLocale(); @endphp
<section class="brand-hero">
    <div class="brand-hero__media"><img src="{{ $venue->img('cover', 'hero') ?: ph_img('pavilion-opening-stone') }}" alt="{{ $venue->imgAlt() }}" fetchpriority="high"></div>
    <div class="brand-hero__shade"></div>
    <img class="x-mark" src="{{ asset('brand/viro-experience-x-cream.svg') }}" alt="" style="right:-6vw;top:10vh;width:48vw;opacity:.12">
    <div class="wrap brand-hero__in">
        @include('partials.crumbs')
        <p class="eyebrow" style="color:#E7D7C1" data-hero-fade>Viro Experience</p>
        <h1 class="h1" style="margin-top:1.4rem" data-split>{{ $venue->name }} <em class="acc">by Viro</em></h1>
        @if ($venue->tagline)<p class="brand-hero__role" data-hero-fade>{{ $venue->tagline }}</p>@endif
    </div>
    <div class="brand-hero__bar"><div class="wrap"><span>{{ collect([$venue->city, $venue->country])->filter()->implode(', ') }}</span><span>{{ $venue->status === 'open' ? ($locale === 'id' ? 'Buka' : 'Open') : __('site.coming_soon') }}</span></div></div>
</section>

<section class="section">
    <div class="wrap detail">
        <aside class="detail__aside">
            <dl class="facts">
                @if ($venue->address)<div><dt>{{ __('site.location') }}</dt><dd>{{ $venue->address }}<br>{{ $venue->city }}</dd></div>@endif
                @if ($venue->opening_hours)<div><dt>{{ __('site.opening_hours') }}</dt><dd>{!! nl2br(e($venue->opening_hours)) !!}</dd></div>@endif
                @if ($venue->phone)<div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $venue->phone) }}">{{ $venue->phone }}</a></dd></div>@endif
                @if ($venue->email)<div><dt>Email</dt><dd><a href="mailto:{{ $venue->email }}">{{ $venue->email }}</a></dd></div>@endif
            </dl>
            <p style="margin-top:2rem;display:flex;gap:.6rem;flex-wrap:wrap">
                <a class="btn" href="{{ localized_url('contact') }}?type=venue">{{ $locale === 'id' ? 'Rencanakan kunjungan' : 'Plan a visit' }} @include('partials.icon', ['name' => 'arrow'])</a>
                @if ($venue->map_url)<a class="btn btn--ghost" href="{{ $venue->map_url }}" target="_blank" rel="noopener">{{ __('site.get_directions') }}</a>@endif
            </p>
            @if ($venue->summary)<div class="glance"><h2>{{ __('site.at_a_glance') }}</h2><p>{{ $venue->summary }}</p></div>@endif
        </aside>
        <div>
            @if ($venue->excerpt)<p class="lead" style="max-width:none;color:var(--deep);margin-bottom:2rem" data-reveal>{{ $venue->excerpt }}</p>@endif
            <div class="prose" data-reveal>{!! $venue->body !!}</div>
        </div>
    </div>
</section>

@if ($venue->getMedia('gallery')->isNotEmpty())
<section class="section section--tight" style="padding-top:0"><div class="wrap"><div class="masonry">
    @foreach ($venue->getMedia('gallery') as $m)
        <figure data-reveal><a href="{{ $m->getUrl() }}" data-lightbox="venue" data-cursor="+"><img src="{{ $m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl() }}" alt="{{ tr($m->getCustomProperty('alt')) ?: $venue->name }}" loading="lazy"></a></figure>
    @endforeach
</div></div></section>
@endif

@if ($others->isNotEmpty())
<section class="section" style="background:#ECEAE6"><div class="wrap">
    <p class="eyebrow" style="color:#1A1A1A;margin-bottom:2rem">{{ __('site.venues') }}</p>
    <div class="cards" style="--cols: {{ min(3, $others->count()) }}">@foreach ($others as $v)@include('partials.venue-card', ['v' => $v])@endforeach</div>
</div></section>
@endif
@endsection
