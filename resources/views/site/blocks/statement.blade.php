@php $theme = $d['theme'] ?? 'paper'; @endphp
<section class="section {{ $theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '') }}">
    <div class="wrap statement-wrap">
        <div>@if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif</div>
        <div>
            <p class="statement" data-statement>{!! acc($d['text'] ?? '') !!}</p>
            @if (! empty($d['cta_label']))<p style="margin-top:3rem"><a class="link-arrow" href="{{ href($d['cta_url'] ?? '') }}">{{ $d['cta_label'] }} @include('partials.icon', ['name' => 'arrow'])</a></p>@endif
        </div>
    </div>
</section>
