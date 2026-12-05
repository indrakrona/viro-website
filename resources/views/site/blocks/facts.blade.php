<section class="section section--tight section--cream">
    <div class="wrap grid-12">
        <div style="grid-column:span 5">
            <p class="eyebrow">{{ $d['eyebrow'] ?? __('site.at_a_glance') }}</p>
            @if (! empty($d['heading']))<h2 class="h3" style="margin-top:1rem;color:var(--deep)">{!! acc($d['heading']) !!}</h2>@endif
            @if (! empty($d['summary']))<p class="lead" style="margin-top:1.4rem">{{ $d['summary'] }}</p>@endif
        </div>
        <dl class="facts" style="grid-column:7/span 6;margin:0">
            @foreach ($d['items'] ?? [] as $it)
                <div><dt>{{ $it['label'] ?? '' }}</dt><dd>{{ $it['value'] ?? '' }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>
