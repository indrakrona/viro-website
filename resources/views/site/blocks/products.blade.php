@php
    $ids = array_map('intval', (array) ($d['products'] ?? []));
    $source = $d['source'] ?? 'featured';
    $limit = (int) ($d['limit'] ?? 8) ?: 8;
    $q = \App\Models\Product::query()->where('is_active', true)->with(['media', 'collection']);
    $list = match ($source) {
        'selected' => $q->whereIn('id', $ids)->get()->sortBy(fn ($p) => array_search($p->id, $ids))->values(),
        'collection' => $q->where('collection_id', (int) ($d['collection'] ?? 0))->orderBy('sort')->take($limit)->get(),
        'new' => $q->latest('id')->take($limit)->get(),
        default => $q->orderByDesc('is_featured')->orderBy('sort')->take($limit)->get(),
    };
    $rail = ($d['layout'] ?? 'grid') === 'rail';
@endphp
<section class="section {{ ($d['theme'] ?? '') === 'cream' ? 'section--cream' : '' }}">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(36px,4.5vw,64px);align-items:end">
            <div style="grid-column:span 8">
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split>{!! acc($d['heading'] ?? __('shop.shop')) !!}</h2>
                @if (! empty($d['text']))<p class="lead" style="margin-top:1.2rem">{{ $d['text'] }}</p>@endif
            </div>
            <div style="grid-column:10/span 3;justify-self:end"><a class="link-arrow" href="{{ href($d['cta_url'] ?? 'shop') }}">{{ $d['cta_label'] ?? __('shop.shop_all') }} @include('partials.icon', ['name' => 'arrow'])</a></div>
        </div>
        @if ($rail)
            <div class="rail" data-stagger>@foreach ($list as $p)@include('partials.product-card', ['p' => $p, 'showColl' => true])@endforeach</div>
        @else
            <div class="prod-grid" data-stagger>@foreach ($list as $p)@include('partials.product-card', ['p' => $p, 'showColl' => true])@endforeach</div>
        @endif
    </div>
</section>
