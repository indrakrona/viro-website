@extends('layouts.site')

@section('content')
@php $blocks = $page?->localBlocks() ?? []; @endphp
@if (($blocks[0]['type'] ?? null) !== 'hero')
    <section class="page-intro">
        <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
        <div class="wrap">
            @include('partials.crumbs')
            <h1 class="h1" data-split>{!! acc($page?->title ?? '') !!}</h1>
            @if ($page?->intro)<p class="lead" data-hero-fade>{{ $page->intro }}</p>@endif
        </div>
    </section>
@endif
@foreach ($blocks as $i => $block)
    @includeIf('site.blocks.'.$block['type'], ['d' => $block['data'] ?? [], 'i' => $i, 'isFirst' => $i === 0, 'page' => $page])
@endforeach
@endsection
