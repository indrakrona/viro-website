@if (! empty($seo->breadcrumbs))
<nav aria-label="Breadcrumb"><ol class="crumbs">
    <li><a href="{{ localized_url('') }}">{{ __('site.home') }}</a></li>
    @foreach ($seo->breadcrumbs as [$name, $url])
        <li>@if (! $loop->last)<a href="{{ $url }}">{{ plain($name) }}</a>@else<span aria-current="page">{{ plain($name) }}</span>@endif</li>
    @endforeach
</ol></nav>
@endif
