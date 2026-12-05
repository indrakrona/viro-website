<a class="card" href="{{ $p->url() }}" data-cursor="{{ __('site.view_project') }}" @isset($filterable) data-project data-sector="{{ $p->sector }}" data-brands="{{ $p->brands->pluck('slug')->implode(' ') }}" data-lat="{{ $p->lat }}" data-lng="{{ $p->lng }}" data-title="{{ $p->title }}" data-loc="{{ collect([$p->location, $p->country])->filter()->implode(', ') }}" data-img="{{ $p->img('cover', 'thumb') }}" @endisset style="--ar: {{ $ar ?? '4/3' }}">
    <div class="card__img">
        <img src="{{ $p->img('cover', 'card') ?: ph_img() }}" alt="{{ $p->imgAlt() }}" loading="lazy">
        @if ($p->sector)<span class="card__tag">{{ \App\Models\Project::sectors()[$p->sector] ?? $p->sector }}</span>@endif
    </div>
    <div class="card__body">
        <div class="card__meta"><span>{{ $p->country }}</span>@if($p->year)<span>{{ $p->year }}</span>@endif</div>
        <h3>{{ $p->title }}</h3>
        <p>{{ $p->location }}</p>
    </div>
</a>
