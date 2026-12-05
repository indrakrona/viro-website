@php
    $locale = app()->getLocale();
    $path = trim(request()->path(), '/');
    $basePath = preg_replace('#^id(/|$)#', '', $path);
    $alternates = $seo->alternates ?: collect(config('viro.locales'))->mapWithKeys(fn ($c, $l) => [$l => localized_url($basePath, $l)])->all();
    $title = $seo->resolvedTitle();
    $desc = $seo->resolvedDescription();
    $img = $seo->resolvedImage();
    $canonical = $seo->resolvedCanonical();
    $ogTitle = $seo->model?->seo?->og_title ?: $title;
    $ogDesc = $seo->model?->seo?->og_description ?: $desc;
@endphp
<title>{{ $title }}</title>
@if ($desc)<meta name="description" content="{{ $desc }}">@endif
<meta name="robots" content="{{ $seo->robots() }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach ($alternates as $l => $href)
<link rel="alternate" hreflang="{{ config("viro.locales.$l.hreflang", $l) }}" href="{{ $href }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $alternates['en'] ?? url('/') }}">
<meta property="og:site_name" content="{{ $seo->siteName() }}">
<meta property="og:type" content="{{ in_array($seo->type, ['article']) ? 'article' : 'website' }}">
<meta property="og:title" content="{{ $ogTitle }}">
@if ($ogDesc)<meta property="og:description" content="{{ $ogDesc }}">@endif
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ config("viro.locales.$locale.og") }}">
@foreach (config('viro.locales') as $l => $c) @if ($l !== $locale)<meta property="og:locale:alternate" content="{{ $c['og'] }}">@endif @endforeach
@if ($img)<meta property="og:image" content="{{ $img }}"><meta property="og:image:alt" content="{{ $ogTitle }}">@endif
@if ($seo->model instanceof \App\Models\Post && $seo->model->published_at)<meta property="article:published_time" content="{{ $seo->model->published_at->toIso8601String() }}"><meta property="article:modified_time" content="{{ $seo->model->updated_at->toIso8601String() }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
@if ($ogDesc)<meta name="twitter:description" content="{{ $ogDesc }}">@endif
@if ($img)<meta name="twitter:image" content="{{ $img }}">@endif
@if ($tw = setting('twitter_handle'))<meta name="twitter:site" content="{{ $tw }}">@endif
@if ($v = setting('google_site_verification'))<meta name="google-site-verification" content="{{ $v }}">@endif
@if ($v = setting('bing_site_verification'))<meta name="msvalidate.01" content="{{ $v }}">@endif
<script type="application/ld+json">{!! json_encode($seo->graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
