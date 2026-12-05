@php $theme = $d['theme'] ?? 'paper'; @endphp
<section class="section section--tight {{ $theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '') }}">
    <div class="wrap grid-12">
        <div style="grid-column: span 4" class="detail-aside-col">
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            @if (! empty($d['heading']))<h2 class="h3" style="margin-top:1rem;color:var(--deep)" data-split>{!! acc($d['heading']) !!}</h2>@endif
        </div>
        <div class="prose" style="grid-column: 6 / span 7" data-reveal>{!! $d['body'] ?? '' !!}</div>
    </div>
</section>
<style>@media (max-width:860px){.detail-aside-col,.detail-aside-col+.prose{grid-column:1/-1!important}}</style>
