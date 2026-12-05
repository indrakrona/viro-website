@extends('layouts.site')

@section('content')
@php $locale = app()->getLocale(); $pre = request('brand', 'all'); @endphp
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
    <div class="wrap">
        @include('partials.crumbs')
        <h1 class="h1" data-split>{!! acc($page?->getTranslation('title', $locale) ?: ($locale === 'id' ? 'Proyek di *seluruh dunia*' : 'Projects around *the world*')) !!}</h1>
        <p class="lead" data-hero-fade>{{ $page?->intro ?: __('site.projects_count', ['n' => $projects->count(), 'c' => $countries]) }}</p>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap" data-project-filter>
        <div class="toolbar">
            <div class="chips" role="group" aria-label="{{ __('site.sector') }}">
                <button class="chip" data-filter="sector:all" aria-pressed="true">{{ __('site.all') }} <sup>{{ $projects->count() }}</sup></button>
                @foreach ($sectors as $s)
                    <button class="chip" data-filter="sector:{{ $s }}" aria-pressed="false">{{ \App\Models\Project::sectors()[$s] ?? $s }} <sup>{{ $projects->where('sector', $s)->count() }}</sup></button>
                @endforeach
            </div>
            <div style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap">
                <div class="chips" role="group" aria-label="{{ __('site.brand') }}">
                    <button class="chip" data-filter="brand:all" aria-pressed="{{ $pre === 'all' ? 'true' : 'false' }}">{{ __('site.brands') }}</button>
                    @foreach ($brands as $b)
                        <button class="chip" data-filter="brand:{{ $b->slug }}" aria-pressed="{{ $pre === $b->slug ? 'true' : 'false' }}">{{ $b->name }}</button>
                    @endforeach
                </div>
                <div class="view-toggle" role="group" aria-label="View"><button data-view="grid" aria-pressed="true">{{ __('site.grid') }}</button><button data-view="map" aria-pressed="false">{{ __('site.map') }}</button></div>
            </div>
        </div>
        <div id="project-grid" class="cards" data-stagger>
            @foreach ($projects as $k => $p)
                @include('partials.project-card', ['p' => $p, 'filterable' => true, 'ar' => ['4/5', '4/3', '1/1'][$k % 3]])
            @endforeach
        </div>
        <div id="project-map" class="project-map" hidden></div>
    </div>
</section>
@if ($pre !== 'all')<script>document.addEventListener('DOMContentLoaded',()=>document.querySelector('[data-filter="brand:{{ e($pre) }}"]')?.click())</script>@endif

@include('site.blocks.cta', ['d' => [
    'eyebrow' => __('site.start_project'),
    'heading' => $locale === 'id' ? 'Proyek Anda *berikutnya?*' : 'Your project, *next?*',
    'text' => $locale === 'id' ? 'Dari satu payung pantai hingga resor di atas air — kami siap membantu.' : 'From a single beach umbrella to an overwater resort — our team is ready to help.',
    'primary_label' => __('site.start_project'), 'primary_url' => 'contact?type=project',
], 'i' => 'cta'])
@endsection
