@extends('layouts.site', ['theme' => $product->brand?->slug])

@section('content')
@php $locale = app()->getLocale(); $gallery = $product->getMedia('gallery'); $sheet = $product->getFirstMedia('datasheet'); @endphp
<section class="hero hero--split">
    <div class="wrap hero__inner">
        <div>
            @include('partials.crumbs')
            @if ($product->brand)<a href="{{ $product->brand->url() }}" data-hero-fade><img src="{{ $product->brand->img('logo', 'card') ?: asset('brand/'.$product->brand->slug.'-logo-color.svg') }}" alt="{{ $product->brand->name }}" style="height:34px;width:auto;margin-bottom:2rem"></a>@endif
            <h1 class="hero__title" data-split>{{ $product->name }}</h1>
            @if ($product->tagline)<p class="hero__sub" style="margin-top:1.6rem" data-hero-fade>{{ $product->tagline }}</p>@endif
            <p style="margin-top:2.4rem;display:flex;gap:.6rem;flex-wrap:wrap" data-hero-fade>
                @if ($product->shop_url)
                <a class="btn" href="{{ $product->shop_url }}" target="_blank" rel="noopener">{{ __('site.shop_online') }} @include('partials.icon', ['name' => 'arrow-ul'])</a>
                <a class="btn btn--ghost" href="{{ localized_url('experience/pavilion') }}">{{ __('site.visit_showroom') }}</a>
                @else
                <a class="btn" href="{{ localized_url('contact') }}?type=sample">{{ __('site.request_sample') }} @include('partials.icon', ['name' => 'arrow'])</a>
                @endif
                @if ($sheet)<a class="btn btn--ghost" href="{{ $sheet->getUrl() }}" target="_blank" rel="noopener">@include('partials.icon', ['name' => 'download']) {{ __('site.download_datasheet') }}</a>@endif
            </p>
        </div>
        <div class="hero__img"><img src="{{ $product->img('cover', 'hero') ?: ph_img($product->shop_url ? 'noema-play-weave' : 'waldorf-thatch-detail') }}" alt="{{ $product->imgAlt() }}" data-parallax="8" fetchpriority="high"></div>
    </div>
</section>

<section class="section">
    <div class="wrap detail">
        <aside class="detail__aside">
            @if (! empty($product->specs))
                <p class="eyebrow" style="margin-bottom:1rem">{{ __('site.specifications') }}</p>
                <table class="spec-table"><tbody>@foreach ($product->specs as $s)@if(! empty($s['label']))<tr><th scope="row">{{ $s['label'] }}</th><td>{{ $s['value'] ?? '' }}</td></tr>@endif @endforeach</tbody></table>
            @endif
            @if (! empty($product->finishes))
                <p class="eyebrow" style="margin:2.4rem 0 1rem">{{ __('site.finishes') }}</p>
                <div class="swatches">@foreach ($product->finishes as $f)<span class="swatch"><i style="background: {{ $f['hex'] ?? '#ccc' }}"></i>{{ $f['name'] ?? '' }}</span>@endforeach</div>
            @endif
            @if ($product->summary)<div class="glance"><h2>{{ __('site.at_a_glance') }}</h2><p>{{ $product->summary }}</p></div>@endif
        </aside>
        <div>
            @if ($product->excerpt)<p class="statement" style="font-size:clamp(1.6rem,1rem + 2vw,3rem);max-width:none;margin-bottom:2.4rem" data-statement>{{ $product->excerpt }}</p>@endif
            <div class="prose" data-reveal>{!! $product->body !!}</div>
            @if (! empty($product->applications))
                <p class="eyebrow" style="margin:2.4rem 0 1rem">{{ __('site.applications') }}</p>
                <div class="tags">@foreach (preg_split('/\s*[,\n]\s*/', (string) $product->applications) as $a)@if($a)<span class="tag">{{ $a }}</span>@endif @endforeach</div>
            @endif
        </div>
    </div>
</section>

@if (! empty($product->features))
<section class="section section--tight" style="padding-top:0"><div class="wrap">
    <p class="eyebrow" style="margin-bottom:2rem">{{ __('site.features') }}</p>
    <div class="features" data-stagger>@foreach ($product->features as $k => $f)<div class="feature"><span class="feature__n">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $f['title'] ?? '' }}</h3><p>{{ $f['text'] ?? '' }}</p></div>@endforeach</div>
</div></section>
@endif

@if ($gallery->isNotEmpty())
<section class="section section--tight"><div class="wrap"><div class="masonry">
    @foreach ($gallery as $m)<figure data-reveal><a href="{{ $m->getUrl() }}" data-lightbox="product" data-cursor="+"><img src="{{ $m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl() }}" alt="{{ tr($m->getCustomProperty('alt')) ?: $product->name }}" loading="lazy"></a></figure>@endforeach
</div></div></section>
@endif

@if ($product->projects->isNotEmpty())
<section class="section section--cream"><div class="wrap">
    <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,72px)"><div><p class="eyebrow">{{ __('site.used_in') }}</p><h2 class="h2" style="margin-top:1rem;color:var(--deep)">{{ $product->name }} <em class="acc">{{ $locale === 'id' ? 'di lapangan' : 'in the field' }}</em></h2></div></div>
    <div class="cards">@foreach ($product->projects->take(6) as $p)@include('partials.project-card', ['p' => $p])@endforeach</div>
</div></section>
@endif

@if ($product->shop_url)
@include('site.blocks.cta', ['d' => ['eyebrow' => $product->name, 'heading' => $locale === 'id' ? 'Belanja di *viroliving.com*' : 'Shop it at *viroliving.com*', 'text' => $locale === 'id' ? 'Lihat desain, warna, dan harga terbaru — atau kunjungi showroom ViroPavilion di PIK 2.' : 'See current designs, colours and prices — or visit the ViroPavilion showroom in PIK 2.', 'primary_label' => __('site.shop_online'), 'primary_url' => $product->shop_url, 'secondary_label' => __('site.visit_showroom'), 'secondary_url' => 'experience/pavilion'], 'i' => 'cta'])
@else
@include('site.blocks.cta', ['d' => ['eyebrow' => $product->name, 'heading' => $locale === 'id' ? 'Minta *sampel.*' : 'Request a *sample.*', 'text' => $locale === 'id' ? 'Rasakan tekstur dan warnanya sebelum menentukan.' : 'Feel the texture and colour before you specify.', 'primary_label' => __('site.request_sample'), 'primary_url' => 'contact?type=sample', 'secondary_label' => __('site.start_project'), 'secondary_url' => 'contact?type=project'], 'i' => 'cta'])
@endif
@endsection
