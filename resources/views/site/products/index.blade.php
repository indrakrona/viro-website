@extends('layouts.site')

@section('content')
@php $locale = app()->getLocale(); @endphp
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
    <div class="wrap">
        @include('partials.crumbs')
        <h1 class="h1" data-split>{!! acc($page?->getTranslation('title', $locale) ?: ($locale === 'id' ? 'Material yang *dirancang*' : 'Materials, *engineered*')) !!}</h1>
        @if ($page?->intro)<p class="lead" data-hero-fade>{{ $page->intro }}</p>@endif
    </div>
</section>
@foreach ($brands as $b)
<section class="section section--tight {{ $loop->even ? 'section--cream' : '' }} theme-{{ $b->slug }}">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(32px,4vw,56px)">
            <a href="{{ $b->url() }}"><img src="{{ $b->img('logo', 'card') ?: asset('brand/'.$b->slug.'-logo-color.svg') }}" alt="{{ $b->name }}" style="height:48px;width:auto"></a>
            <p class="muted" style="margin:0;max-width:44ch">{{ $b->role_line }}</p>
        </div>
        <div class="cards" style="--cols: 3" data-stagger>@foreach ($b->products as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
    </div>
</section>
@endforeach
@include('site.blocks.cta', ['d' => ['eyebrow' => __('site.request_sample'), 'heading' => $locale === 'id' ? 'Sentuh dan *rasakan.*' : 'Touch it. *Feel it.*', 'text' => $locale === 'id' ? 'Kami kirimkan sampel ke studio Anda.' : 'We’ll send physical samples to your studio.', 'primary_label' => __('site.request_sample'), 'primary_url' => 'contact?type=sample'], 'i' => 'cta'])
@endsection
