@php
    $img = asset_url($d['image'] ?? null, 'hero') ?: ph_img('waldorf-aerial');
    $vfile = ! empty($d['video']) ? \App\Models\Asset::find(is_array($d['video']) ? $d['video'][0] : $d['video'])?->getFirstMediaUrl('file') : null;
    $layout = $d['layout'] ?? 'full';
@endphp
@if ($layout === 'split')
<section class="hero hero--split">
    <div class="wrap hero__inner">
        <div>
            @include('partials.crumbs')
            @if (! empty($d['eyebrow']))<p class="eyebrow" data-hero-fade>{{ $d['eyebrow'] }}</p>@endif
            <h1 class="hero__title" data-split style="margin-top:1.4rem">{!! acc($d['title'] ?? $page?->title) !!}</h1>
            @if (! empty($d['subtitle']))<p class="hero__sub" data-hero-fade style="margin-top:2rem">{{ $d['subtitle'] }}</p>@endif
            @if (! empty($d['cta_label']))<p data-hero-fade style="margin-top:2.4rem"><a class="btn" href="{{ href($d['cta_url'] ?? '') }}">{{ $d['cta_label'] }} @include('partials.icon', ['name' => 'arrow'])</a></p>@endif
        </div>
        <div class="hero__img"><img src="{{ $img }}" alt="" data-parallax="8" fetchpriority="high"></div>
    </div>
</section>
@else
<section class="hero {{ $isFirst ? '' : 'hero--page' }}">
    <div class="hero__media">
        @if ($vfile)
            <video src="{{ $vfile }}" poster="{{ $img }}" autoplay muted loop playsinline preload="metadata"></video>
        @else
            <img src="{{ $img }}" alt="{{ $d['image_alt'] ?? '' }}" fetchpriority="high">
        @endif
    </div>
    <div class="hero__shade"></div>
    <div class="wrap hero__inner">
        @if (! $isFirst || ! request()->routeIs('*.home'))@include('partials.crumbs')@endif
        @if (! empty($d['eyebrow']))<p class="eyebrow" style="color:var(--viro-honey);margin-bottom:1.6rem" data-hero-fade>{{ $d['eyebrow'] }}</p>@endif
        <h1 class="hero__title" data-split>{!! acc($d['title'] ?? $page?->title) !!}</h1>
        <div class="hero__row">
            <div>
                @if (! empty($d['subtitle']))<p class="hero__sub" data-hero-fade>{{ $d['subtitle'] }}</p>@endif
                @if (! empty($d['cta_label']) || ! empty($d['cta2_label']))
                <p data-hero-fade style="margin-top:2rem;display:flex;gap:.8rem;flex-wrap:wrap">
                    @if (! empty($d['cta_label']))<a class="btn btn--light" href="{{ href($d['cta_url'] ?? '') }}">{{ $d['cta_label'] }} @include('partials.icon', ['name' => 'arrow'])</a>@endif
                    @if (! empty($d['cta2_label']))<a class="btn btn--ghost" href="{{ href($d['cta2_url'] ?? '') }}">{{ $d['cta2_label'] }}</a>@endif
                </p>
                @endif
            </div>
            <div class="hero__meta" data-hero-fade>
                @if (! empty($d['caption']))<span>{{ $d['caption'] }}</span>@endif
                <span class="scroll-cue"><i></i>{{ __('site.scroll') }}</span>
            </div>
        </div>
    </div>
</section>
@endif
