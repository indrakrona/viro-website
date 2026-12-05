@php $theme = $d['theme'] ?? 'paper'; $img = asset_url($d['image'] ?? null, 'hero') ?: ph_img('salone-2026-team'); @endphp
<section class="section {{ $theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '') }}">
    <div class="wrap split {{ ! empty($d['reverse']) ? 'split--rev' : '' }}">
        <figure class="split__media reveal-img" style="margin:0"><img src="{{ $img }}" alt="{{ $d['image_alt'] ?? strip_tags($d['heading'] ?? '') }}" loading="lazy" data-parallax="10"></figure>
        <div class="split__body">
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            @if (! empty($d['heading']))<h2 class="h2" data-split>{!! acc($d['heading']) !!}</h2>@endif
            <div class="prose" data-reveal>{!! $d['body'] ?? '' !!}</div>
            @if (! empty($d['cta_label']))<a class="btn {{ $theme === 'dark' ? 'btn--light' : '' }}" href="{{ href($d['cta_url'] ?? '') }}" data-reveal>{{ $d['cta_label'] }} @include('partials.icon', ['name' => 'arrow'])</a>@endif
        </div>
    </div>
</section>
