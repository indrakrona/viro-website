@php
    $source = $d['source'] ?? 'featured';
    $q = \App\Models\Project::published()->with('media');
    if ($source === 'selected' && ! empty($d['projects'])) {
        $ids = array_map('intval', (array) $d['projects']);
        $list = $q->whereIn('id', $ids)->get()->sortBy(fn ($p) => array_search($p->id, $ids))->values();
    } else {
        $list = ($source === 'featured' ? $q->where('is_featured', true) : $q)->take((int) ($d['limit'] ?? 8))->get();
    }
    $layout = $d['layout'] ?? 'horizontal';
@endphp
@if ($layout === 'horizontal')
<section class="hscroll">
    <div class="wrap hscroll__head">
        <div>
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            <h2 class="h2" style="margin-top:1rem;max-width:14ch" data-split>{!! acc($d['heading'] ?? __('site.projects')) !!}</h2>
        </div>
        <div style="max-width:34ch">
            @if (! empty($d['text']))<p class="lead">{{ $d['text'] }}</p>@endif
            <a class="link-arrow" href="{{ localized_url('projects') }}" style="color:var(--viro-honey)">{{ __('site.view_all') }} @include('partials.icon', ['name' => 'arrow'])</a>
        </div>
    </div>
    <div class="hscroll__track">
        @foreach ($list as $k => $p)
            <a class="hcard" href="{{ $p->url() }}" data-cursor="{{ __('site.view_project') }}">
                <div class="hcard__img"><img src="{{ $p->img('cover', 'hero') ?: ph_img() }}" alt="{{ $p->imgAlt() }}" loading="lazy"></div>
                <div class="hcard__meta">
                    <div><b>{{ $p->title }}</b><span>{{ collect([$p->location, $p->country])->filter()->implode(', ') }}</span></div>
                    <span class="hcard__idx">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
            </a>
        @endforeach
        <a class="hcard hcard--end" href="{{ localized_url('projects') }}"><span class="h3">{{ __('site.view_all') }}<br><em class="acc">{{ __('site.projects') }}</em></span></a>
    </div>
    <div class="hscroll__progress"><b></b></div>
</section>
@else
<section class="section">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,72px)">
            <div>
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! acc($d['heading'] ?? __('site.projects')) !!}</h2>
            </div>
            <a class="link-arrow" href="{{ localized_url('projects') }}">{{ __('site.view_all') }} @include('partials.icon', ['name' => 'arrow'])</a>
        </div>
        <div class="cards" data-stagger>
            @foreach ($list as $p)@include('partials.project-card', ['p' => $p])@endforeach
        </div>
    </div>
</section>
@endif
