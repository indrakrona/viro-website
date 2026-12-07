@extends('layouts.site')

@section('content')
<section class="page-intro">
    <div class="wrap">
        @include('partials.crumbs')
        <form action="{{ localized_url('search') }}" class="search-ov" style="display:block;position:static;background:none;backdrop-filter:none">
            <label class="sr-only" for="q">{{ __('site.search') }}</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="{{ __('site.search_placeholder') }}" autofocus>
        </form>
    </div>
</section>
<section class="section" style="padding-top:0"><div class="wrap">
    @if ($q !== '')
        <p class="eyebrow" style="margin-bottom:2rem">{{ __('site.search_results', ['q' => $q]) }} · {{ $results->count() }}</p>
        @if ($results->isEmpty())<p class="lead">{{ __('site.search_none', ['q' => $q]) }}</p>@endif
        <div class="search-ov__results">@foreach ($results as $r)<a class="result" href="{{ $r['url'] }}">@if($r['img'])<img src="{{ $r['img'] }}" alt="">@else<span class="ph"></span>@endif<span><small>{{ $r['kind'] }}</small><b>{{ $r['title'] }}</b></span></a>@endforeach</div>
    @endif
</div></section>
@endsection
