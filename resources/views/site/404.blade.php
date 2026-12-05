@extends('layouts.site', ['hero' => true])

@section('content')
<section class="nf">
    <div class="weave" data-weave data-mode="corner" data-stroke="#B98A58" style="inset:0"></div>
    <div class="wrap" style="position:relative;z-index:2">
        <p class="eyebrow" style="color:var(--viro-honey)">404</p>
        <h1 class="h1" style="margin:1.4rem 0;max-width:12ch;color:var(--viro-cream)">{{ __('site.not_found_title') }}</h1>
        <p class="lead" style="color:rgba(245,237,225,.8)">{{ __('site.not_found_text') }}</p>
        <p style="margin-top:2.4rem;display:flex;gap:.6rem;flex-wrap:wrap">
            <a class="btn btn--light" href="{{ localized_url('projects') }}">{{ __('site.projects') }} @include('partials.icon', ['name' => 'arrow'])</a>
            <a class="btn btn--ghost" href="{{ localized_url('') }}">{{ __('site.home') }}</a>
            <button class="btn btn--ghost" data-search-open>{{ __('site.search') }}</button>
        </p>
    </div>
</section>
@endsection
