<section class="hscroll" style="background:var(--deep)">
    <div class="wrap hscroll__head">
        <div>
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            <h2 class="h2" style="margin-top:1rem;max-width:16ch" data-split>{!! acc($d['heading'] ?? '') !!}</h2>
        </div>
        @if (! empty($d['text']))<p class="lead" style="max-width:34ch">{{ $d['text'] }}</p>@endif
    </div>
    <div class="hscroll__track">
        @foreach ($d['panels'] ?? [] as $k => $p)
            <div class="hcard">
                <div class="hcard__img"><img src="{{ asset_url($p['image'] ?? null, 'hero') ?: ph_img() }}" alt="{{ $p['title'] ?? '' }}" loading="lazy"></div>
                <div class="hcard__meta"><div><b>{{ $p['title'] ?? '' }}</b><span>{{ $p['text'] ?? '' }}</span></div><span class="hcard__idx">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span></div>
            </div>
        @endforeach
    </div>
    <div class="hscroll__progress"><b></b></div>
</section>
