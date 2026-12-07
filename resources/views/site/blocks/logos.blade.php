<section class="section section--tight">
    <div class="wrap">
        @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
        @if (! empty($d['heading']))<h2 class="h3" style="margin:1rem 0 2.4rem;color:var(--deep)">{!! acc($d['heading']) !!}</h2>@endif
        <div class="logos">
            @foreach ($d['items'] ?? [] as $it)
                <div>@if ($u = asset_url($it['logo'] ?? null, 'card'))<img src="{{ $u }}" alt="{{ $it['name'] ?? '' }}" loading="lazy">@else<span>{{ $it['name'] ?? '' }}</span>@endif</div>
            @endforeach
        </div>
    </div>
</section>
