@php
    $order = ['virobuild', 'virofab', 'viroliving'];
    $chain = $navBrands->whereIn('slug', $order)->sortBy(fn ($b) => array_search($b->slug, $order))->values();
    $exp = $navBrands->firstWhere('slug', 'experience');
    $nums = ['i', 'ii', 'iii'];
@endphp
<section class="section">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(48px,6vw,96px)">
            <div style="grid-column:span 5">
                @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:var(--deep)" data-split>{!! acc($d['heading'] ?? '') !!}</h2>
            </div>
            @if (! empty($d['text']))<p class="lead" style="grid-column:7/span 6;align-self:end">{{ $d['text'] }}</p>@endif
        </div>
        <div class="chain">
            <span class="chain__line"></span>
            @foreach ($chain as $k => $b)
                <a class="chain__step" href="{{ $b->url() }}" data-reveal style="--d: {{ $k * .12 }}s">
                    <div class="chain__dot">{{ $nums[$k] ?? '' }}</div>
                    <img src="{{ $b->img('logo', 'card') ?: asset('brand/'.$b->slug.'-logo-color.svg') }}" alt="{{ $b->name }}" loading="lazy">
                    <h3>{{ $b->role_line }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(plain(strip_tags((string) $b->intro)), 140) }}</p>
                </a>
            @endforeach
        </div>
        @if ($exp)
        <a class="chain__base" href="{{ $exp->url() }}" data-reveal>
            <img src="{{ asset('brand/viro-experience-logo-black.svg') }}" alt="Viro Experience" loading="lazy">
            <span class="muted" style="max-width:52ch">{{ plain($exp->role_line ?: $exp->tagline) }}</span>
            <span class="link-arrow">{{ __('site.venues') }} @include('partials.icon', ['name' => 'arrow'])</span>
        </a>
        @endif
    </div>
</section>
