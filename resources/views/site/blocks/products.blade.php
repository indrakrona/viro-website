@php
    $ids = array_map('intval', (array) ($d['products'] ?? []));
    $list = \App\Models\Product::active()->with('media')->when($ids, fn ($q) => $q->whereIn('id', $ids))->get();
@endphp
<section class="section {{ ($d['theme'] ?? '') === 'cream' ? 'section--cream' : '' }}">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(40px,5vw,72px)">
            <div style="grid-column:span 6">
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! acc($d['heading'] ?? __('site.products')) !!}</h2>
            </div>
            @if (! empty($d['text']))<p class="lead" style="grid-column:8/span 5;align-self:end">{{ $d['text'] }}</p>@endif
        </div>
        <div class="cards" style="--cols: 3" data-stagger>
            @foreach ($list as $p)@include('partials.product-card', ['p' => $p])@endforeach
        </div>
    </div>
</section>
