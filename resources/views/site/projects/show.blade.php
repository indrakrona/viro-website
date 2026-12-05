@extends('layouts.site', ['hero' => true])

@section('content')
@php $locale = app()->getLocale(); $gallery = $project->getMedia('gallery'); @endphp
<section class="hero">
    <div class="hero__media"><img src="{{ $project->img('cover', 'hero') ?: ph_img() }}" alt="{{ $project->imgAlt() }}" fetchpriority="high"></div>
    <div class="hero__shade"></div>
    <div class="wrap hero__inner">
        @include('partials.crumbs')
        <p class="eyebrow" style="color:var(--viro-honey);margin-bottom:1.4rem" data-hero-fade>{{ \App\Models\Project::sectors()[$project->sector] ?? '' }}@if($project->year) · {{ $project->year }}@endif</p>
        <h1 class="hero__title" style="font-size:var(--fs-h1);max-width:18ch" data-split>{{ $project->title }}</h1>
        <div class="hero__row"><p class="hero__sub" data-hero-fade>{{ collect([$project->location, $project->country])->filter()->implode(', ') }}</p><div class="hero__meta" data-hero-fade><span class="scroll-cue"><i></i>{{ __('site.scroll') }}</span></div></div>
    </div>
</section>

<section class="section">
    <div class="wrap detail">
        <aside class="detail__aside">
            <dl class="facts">
                @if ($project->client)<div><dt>{{ __('site.client') }}</dt><dd>{{ $project->client }}</dd></div>@endif
                <div><dt>{{ __('site.location') }}</dt><dd>{{ collect([$project->location, $project->country])->filter()->implode(', ') }}</dd></div>
                @if ($project->year)<div><dt>{{ __('site.year') }}</dt><dd>{{ $project->year }}</dd></div>@endif
                @if ($project->sector)<div><dt>{{ __('site.sector') }}</dt><dd>{{ \App\Models\Project::sectors()[$project->sector] ?? $project->sector }}</dd></div>@endif
                @if ($project->architect)<div><dt>{{ __('site.architect') }}</dt><dd>{{ $project->architect }}</dd></div>@endif
                @if ($project->products->isNotEmpty())<div><dt>{{ __('site.materials_used') }}</dt><dd>@foreach ($project->products as $pr)<a href="{{ $pr->url() }}" style="text-decoration:underline;text-underline-offset:.2em">{{ $pr->name }}</a>@if(! $loop->last), @endif @endforeach</dd></div>@endif
                @if ($project->brands->isNotEmpty())<div><dt>{{ __('site.brand') }}</dt><dd>{{ $project->brands->pluck('name')->implode(', ') }}</dd></div>@endif
                @foreach ((array) $project->facts as $f)@if(! empty($f['label']))<div><dt>{{ $f['label'] }}</dt><dd>{{ $f['value'] ?? '' }}</dd></div>@endif @endforeach
                @if ($project->photo_credit)<div><dt>{{ __('site.photo') }}</dt><dd>{{ $project->photo_credit }}</dd></div>@endif
            </dl>
            @if ($project->summary)<div class="glance"><h2>{{ __('site.at_a_glance') }}</h2><p>{{ $project->summary }}</p></div>@endif
        </aside>
        <div>
            @if ($project->excerpt)<p class="statement" style="font-size:clamp(1.6rem,1rem + 2vw,3rem);max-width:none;margin-bottom:2.4rem" data-statement>{{ $project->excerpt }}</p>@endif
            <div class="prose" data-reveal>{!! $project->body !!}</div>
        </div>
    </div>
</section>

@if ($gallery->isNotEmpty())
<section class="section section--tight" style="padding-top:0"><div class="wrap"><div class="masonry">
    @foreach ($gallery as $m)
        <figure data-reveal><a href="{{ $m->hasGeneratedConversion('hero') ? $m->getUrl('hero') : $m->getUrl() }}" data-lightbox="project" data-caption="{{ tr($m->getCustomProperty('caption')) }}" data-cursor="+"><img src="{{ $m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl() }}" alt="{{ tr($m->getCustomProperty('alt')) ?: $project->title }}" loading="lazy"></a></figure>
    @endforeach
</div></div></section>
@endif

@if ($project->video_url || $project->getFirstMediaUrl('video'))
    @include('site.blocks.video', ['d' => ['video_url' => $project->getFirstMediaUrl('video') ?: $project->video_url], 'i' => 'pv'])
@endif

@if ($project->products->isNotEmpty())
<section class="section section--cream"><div class="wrap">
    <p class="eyebrow" style="margin-bottom:2rem">{{ __('site.materials_used') }}</p>
    <div class="cards" style="--cols: 3">@foreach ($project->products as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
</div></section>
@endif

@if ($next && $next->id !== $project->id)
<a class="next-project" href="{{ $next->url() }}" data-cursor="{{ __('site.next') }}">
    <div class="next-project__img"><img src="{{ $next->img('cover', 'hero') ?: ph_img() }}" alt="" loading="lazy"></div>
    <div class="wrap next-project__in"><small>{{ __('site.next') }}</small><p class="h1" style="margin-top:1rem;max-width:16ch">{{ $next->title }}</p></div>
</a>
@endif
@endsection
