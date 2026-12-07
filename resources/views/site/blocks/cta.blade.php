<section class="cta section">
    <div class="weave" data-weave data-mode="corner" data-stroke="#B98A58"></div>
    <div class="wrap cta__in">
        <div>
            @if (! empty($d['eyebrow']))<p class="eyebrow">{{ $d['eyebrow'] }}</p>@endif
            <h2 class="h1" style="margin-top:1.2rem" data-split>{!! acc($d['heading'] ?? '') !!}</h2>
        </div>
        <div>
            @if (! empty($d['text']))<p class="lead">{{ $d['text'] }}</p>@endif
            <div class="cta__actions" style="margin-top:2rem">
                @if (! empty($d['primary_label']))<a class="btn btn--light" href="{{ href($d['primary_url'] ?? 'contact') }}" @if(str_starts_with((string) ($d['primary_url'] ?? ''), 'http')) target="_blank" rel="noopener" @endif>{{ $d['primary_label'] }} @include('partials.icon', ['name' => 'arrow'])</a>@endif
                @if (! empty($d['secondary_label']))<a class="btn btn--ghost" href="{{ href($d['secondary_url'] ?? '') }}">{{ $d['secondary_label'] }}</a>@endif
            </div>
        </div>
    </div>
</section>
