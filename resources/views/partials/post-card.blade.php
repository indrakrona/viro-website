<a class="card" href="{{ $p->url() }}" style="--ar: 3/2">
    <div class="card__img"><img src="{{ $p->img('cover', 'card') ?: ph_img('salone-2026-team') }}" alt="{{ $p->imgAlt() }}" loading="lazy">@if($p->category)<span class="card__tag">{{ $p->category->name }}</span>@endif</div>
    <div class="card__body">
        <div class="card__meta"><time datetime="{{ $p->published_at?->toDateString() }}">{{ $p->published_at?->translatedFormat('j M Y') }}</time><span>{{ __('site.reading_time', ['n' => $p->reading_minutes ?: 1]) }}</span></div>
        <h3>{{ $p->title }}</h3>
        <p>{{ \Illuminate\Support\Str::limit((string) $p->excerpt, 120) }}</p>
    </div>
</a>
