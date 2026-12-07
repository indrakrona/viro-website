@php $posts = \App\Models\Post::published()->with('media')->take((int) ($d['limit'] ?? 3))->get(); @endphp
@if ($posts->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,72px)">
            <div>
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! acc($d['heading'] ?? __('site.journal')) !!}</h2>
            </div>
            <a class="link-arrow" href="{{ localized_url('journal') }}">{{ __('site.view_all') }} @include('partials.icon', ['name' => 'arrow'])</a>
        </div>
        <div class="cards" data-stagger>@foreach ($posts as $p)@include('partials.post-card', ['p' => $p])@endforeach</div>
    </div>
</section>
@endif
