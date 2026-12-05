@php
    $poster = asset_url($d['poster'] ?? null, 'hero') ?: ph_img('osaka-pavilion-cafe');
    $file = ! empty($d['file']) ? \App\Models\Asset::find(is_array($d['file']) ? $d['file'][0] : $d['file'])?->getFirstMediaUrl('file') : null;
    $src = $file ?: ($d['video_url'] ?? null);
@endphp
<section class="section section--tight {{ ($d['theme'] ?? '') === 'dark' ? 'section--deeper' : '' }}">
    <div class="wrap">
        @if (! empty($d['heading']))
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;margin-bottom:2.4rem;flex-wrap:wrap">
            <div>@if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif<h2 class="h2" style="margin-top:1rem" data-split>{!! acc($d['heading']) !!}</h2></div>
            @if (! empty($d['text']))<p class="lead" style="max-width:36ch">{{ $d['text'] }}</p>@endif
        </div>
        @endif
        @if ($src)
        <div class="video reveal-img" data-video="{{ $src }}" data-cursor="{{ __('site.watch_film') }}" role="button" tabindex="0" aria-label="{{ __('site.watch_film') }}">
            <img src="{{ $poster }}" alt="" loading="lazy"><span class="video__play">Play</span>
        </div>
        @endif
    </div>
</section>
