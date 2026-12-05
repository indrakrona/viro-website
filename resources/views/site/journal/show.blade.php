@extends('layouts.site', ['theme' => $post->brand?->slug])

@section('content')
@php $locale = app()->getLocale(); @endphp
<article>
<header class="page-intro" style="padding-bottom:clamp(32px,5vh,64px)">
    <div class="wrap" style="max-width:1200px">
        @include('partials.crumbs')
        <div class="card__meta" data-hero-fade>@if($post->category)<span>{{ $post->category->name }}</span>@endif<time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('j F Y') }}</time><span>{{ __('site.reading_time', ['n' => $post->reading_minutes ?: 1]) }}</span></div>
        <h1 class="h1" style="font-size:clamp(2.6rem,1.4rem + 4.6vw,6.6rem);max-width:20ch;margin-top:1rem" data-split>{{ $post->title }}</h1>
        @if ($post->excerpt)<p class="lead" data-hero-fade>{{ $post->excerpt }}</p>@endif
    </div>
</header>
@if ($c = $post->img('cover', 'hero'))
<figure class="wrap" style="margin-block:0 clamp(40px,6vw,96px)"><div class="split__media reveal-img" style="aspect-ratio:16/8"><img src="{{ $c }}" alt="{{ $post->imgAlt() }}" data-parallax="8"></div></figure>
@endif
<div class="wrap" style="max-width:1200px">
    <div class="detail" style="grid-template-columns:3fr 9fr">
        <aside class="detail__aside small muted">
            @if ($post->author)<p><b style="color:var(--deep)">{{ $post->author->name }}</b><br>{{ $post->author->title }}</p>@endif
            @if ($post->summary)<div class="glance"><h2>{{ __('site.at_a_glance') }}</h2><p>{{ $post->summary }}</p></div>@endif
            <p style="margin-top:2rem">{{ __('site.share') }}:
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($post->url()) }}" target="_blank" rel="noopener">LinkedIn</a> ·
                <a href="https://wa.me/?text={{ urlencode($post->title.' '.$post->url()) }}" target="_blank" rel="noopener">WhatsApp</a>
            </p>
        </aside>
        <div class="prose" style="font-size:1.15rem">{!! $post->body !!}
            @if (! empty($post->tags))<div class="tags" style="margin-top:3rem">@foreach ((array) $post->tags as $t)<span class="tag">#{{ $t }}</span>@endforeach</div>@endif
        </div>
    </div>
</div>
</article>
@if ($more->isNotEmpty())
<section class="section"><div class="wrap"><p class="eyebrow" style="margin-bottom:2rem">{{ __('site.journal') }}</p><div class="cards">@foreach ($more as $p)@include('partials.post-card', ['p' => $p])@endforeach</div></div></section>
@endif
@endsection
