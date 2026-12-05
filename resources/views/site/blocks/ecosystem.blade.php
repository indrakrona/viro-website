@php
    $brands = $navBrands->where('kind', '!=', 'master')->values();
    $bgs = ['virobuild' => ['#753626', 1], 'virofab' => ['#4A2E1F', 1], 'viroliving' => ['#EEF0DE', 0], 'experience' => ['#1A1A1A', 1]];
    $fallbackImg = ['virobuild' => 'intercontinental-aerial', 'virofab' => 'salone-2026-furniture', 'viroliving' => 'noema-swing', 'experience' => 'pavilion-opening-ikat'];
@endphp
<section class="eco" id="ecosystem" aria-label="{{ __('site.ecosystem') }}">
    <div class="eco__pin">
        <div class="eco__bg"></div>
        <div class="wrap eco__stage">
            <div class="eco__left">
                <p class="eyebrow">{{ $d['eyebrow'] ?? __('site.ecosystem') }}</p>
                <h2 class="eco__title">{!! acc($d['heading'] ?? 'One master brand.') !!}</h2>
                <p class="eco__role"></p>
                <div class="eco__count"><em>01</em><i><b></b></i><span>{{ str_pad($brands->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
            </div>
            <div class="eco__slides">
                @foreach ($brands as $b)
                    @php [$bg, $dark] = $bgs[$b->slug] ?? [$b->color_primary ?: '#4E3224', 1]; @endphp
                    <article class="eco-slide" data-bg="{{ $b->color_ground ?: $bg }}" data-dark="{{ $dark }}"
                        data-title="{{ e($b->name) }}<em class='acc'>{{ e(plain($b->tagline)) }}</em>" data-role="{{ $b->role_line }}">
                        <img class="eco-slide__logo" src="{{ $dark ? ($b->img('logo_reversed', 'card') ?: asset('brand/'.($b->slug === 'experience' ? 'viro-experience-logo-cream' : $b->slug.'-logo-reversed').'.svg')) : ($b->img('logo', 'card') ?: asset('brand/'.$b->slug.'-logo-color.svg')) }}" alt="{{ $b->name }}" loading="lazy">
                        <a class="eco-slide__img" href="{{ $b->url() }}" data-cursor="{{ __('site.explore') }}"><img src="{{ $b->img('cover', 'hero') ?: ph_img($fallbackImg[$b->slug] ?? 'waldorf-aerial') }}" alt="{{ $b->name }}" loading="lazy"></a>
                        <div class="eco-slide__foot" style="color: {{ $dark ? 'var(--viro-cream)' : 'var(--viro-brown)' }}">
                            <p>{{ \Illuminate\Support\Str::limit(plain(strip_tags((string) ($b->intro ?: $b->summary))), 160) }}</p>
                            <a class="link-arrow" href="{{ $b->url() }}">{{ __('site.discover') }} {{ $b->name }} @include('partials.icon', ['name' => 'arrow'])</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
