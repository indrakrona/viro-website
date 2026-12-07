@php $items = $d['items'] ?? []; $n = count($items) % 3 === 0 ? 3 : min(4, max(1, count($items))); @endphp
<section class="section {{ ($d['theme'] ?? '') === 'cream' ? 'section--cream' : '' }}">
    <div class="wrap">
        @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
        @if (! empty($d['heading']))<h2 class="h2" style="margin:1rem 0 clamp(40px,5vw,72px);color:var(--deep);max-width:18ch" data-split>{!! acc($d['heading']) !!}</h2>@endif
        <div class="pillars pillars--grid" style="--n: {{ $n }}" data-stagger>
            @foreach ($items as $k => $pl)
                <div class="pillar"><span class="pillar__n">{{ ['i', 'ii', 'iii', 'iv', 'v', 'vi', 'vii', 'viii', 'ix'][$k] ?? $k + 1 }}</span><h3>{{ $pl['title'] ?? '' }}</h3><p>{{ $pl['text'] ?? '' }}</p></div>
            @endforeach
        </div>
    </div>
</section>
