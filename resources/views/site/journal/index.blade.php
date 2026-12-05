@extends('layouts.site')

@section('content')
@php $locale = app()->getLocale(); @endphp
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
    <div class="wrap">
        @include('partials.crumbs')
        <h1 class="h1" data-split>{!! acc($page?->getTranslation('title', $locale) ?: ($locale === 'id' ? 'Jurnal *Viro*' : 'The Viro *Journal*')) !!}</h1>
        @if ($page?->intro)<p class="lead" data-hero-fade>{{ $page->intro }}</p>@endif
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap">
        @if ($categories->isNotEmpty())
        <div class="toolbar"><div class="chips">
            <a class="chip {{ ! $cat ? 'is-active' : '' }}" href="{{ localized_url('journal') }}">{{ __('site.all') }}</a>
            @foreach ($categories as $c)<a class="chip {{ $cat === $c->slug ? 'is-active' : '' }}" href="{{ localized_url('journal') }}?category={{ $c->slug }}">{{ $c->name }}</a>@endforeach
        </div></div>
        @endif
        <div class="cards" data-stagger>@foreach ($posts as $p)@include('partials.post-card', ['p' => $p])@endforeach</div>
        @if ($posts->hasPages())
        <nav class="pager" aria-label="Pagination">
            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $n => $u)
                @if ($n === $posts->currentPage())<span class="is-current">{{ $n }}</span>@else<a href="{{ $u }}">{{ $n }}</a>@endif
            @endforeach
        </nav>
        @endif
    </div>
</section>
@endsection
