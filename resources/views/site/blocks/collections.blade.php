@php
    $ids = array_map('intval', (array) ($d['collections'] ?? []));
    $list = \App\Models\Collection::active()->with('media')->withCount(['products' => fn ($q) => $q->where('is_active', true)])
        ->when($ids, fn ($q) => $q->whereIn('id', $ids))->get();
@endphp
<section class="section {{ ($d['theme'] ?? '') === 'cream' ? 'section--cream' : '' }}">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(40px,5vw,72px);align-items:end">
            <div style="grid-column:span 7">
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split>{!! acc($d['heading'] ?? __('shop.collections')) !!}</h2>
            </div>
            @if (! empty($d['text']))<p class="lead" style="grid-column:9/span 4">{{ $d['text'] }}</p>@endif
        </div>
        <div class="colls" style="--n: {{ min(4, max(1, $list->count())) }}">
            @foreach ($list as $c)
                <a class="coll" href="{{ $c->url() }}" data-cursor="{{ __('shop.shop') }}">
                    <img src="{{ $c->img('cover', 'hero') ?: ph_img() }}" alt="{{ $c->imgAlt() }}" loading="lazy" data-parallax="8">
                    <span class="coll__in"><b>{{ $c->name }}</b><span>{{ $c->tagline ? plain($c->tagline) : '' }}<em style="font-style:normal;white-space:nowrap">{{ __('shop.products_count', ['n' => $c->products_count]) }} →</em></span></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
