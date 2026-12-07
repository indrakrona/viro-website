<section class="section">
    <div class="wrap">
        @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
        @if (! empty($d['heading']))<h2 class="h2" style="margin:1rem 0 clamp(40px,5vw,80px);color:var(--deep)" data-split>{!! acc($d['heading']) !!}</h2>@endif
        <div class="timeline" data-stagger>
            @foreach ($d['items'] ?? [] as $it)
                <div class="tl"><span class="tl__y">{{ $it['year'] ?? '' }}</span><h3>{{ $it['title'] ?? '' }}</h3><p>{{ $it['text'] ?? '' }}</p></div>
            @endforeach
        </div>
    </div>
</section>
