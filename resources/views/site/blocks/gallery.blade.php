@php $assets = \App\Models\Asset::with('media')->whereIn('id', (array) ($d['images'] ?? []))->get()->sortBy(fn ($a) => array_search($a->id, (array) $d['images'])); $g = 'g'.$i; @endphp
<section class="section section--tight">
    <div class="wrap">
        @if (! empty($d['heading']))
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            <h2 class="h2" style="margin:1rem 0 clamp(32px,4vw,64px);color:var(--deep)" data-split>{!! acc($d['heading']) !!}</h2>
        @endif
        <div class="masonry">
            @foreach ($assets as $a)
                <figure data-reveal><a href="{{ $a->url('hero') }}" data-lightbox="{{ $g }}" data-caption="{{ $a->caption }}" data-cursor="+"><img src="{{ $a->url('card') }}" alt="{{ $a->alt ?: $a->title }}" loading="lazy"></a>@if($a->caption)<figcaption>{{ $a->caption }}</figcaption>@endif</figure>
            @endforeach
        </div>
    </div>
</section>
