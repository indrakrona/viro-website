@php $theme = $d['theme'] ?? 'paper'; $items = $d['items'] ?? []; @endphp
<section class="section section--tight {{ $theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '') }}">
    <div class="wrap">
        @if (! empty($d['eyebrow']) || ! empty($d['heading']))
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,80px)">
            <div>
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                @if (! empty($d['heading']))<h2 class="h2" style="margin-top:1rem;max-width:16ch;color:inherit" data-split>{!! acc($d['heading']) !!}</h2>@endif
            </div>
            @if (! empty($d['text']))<p class="lead" style="max-width:36ch">{{ $d['text'] }}</p>@endif
        </div>
        @endif
        <div class="stats" style="--n: {{ max(1, min(4, count($items))) }}" data-stagger>
            @foreach ($items as $it)
                <div class="stat">
                    <div class="stat__v"><span data-count="{{ $it['value'] ?? 0 }}">0</span>@if(! empty($it['suffix']))<sup>{{ $it['suffix'] }}</sup>@endif</div>
                    <p class="stat__l">{{ $it['label'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
