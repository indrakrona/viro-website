<a class="venue-card" href="{{ $v->url() }}" data-cursor="{{ __('site.explore') }}">
    <img src="{{ $v->img('cover', 'card') ?: ph_img('pavilion-opening-stone') }}" alt="{{ $v->imgAlt() }}" loading="lazy">
    @if ($v->status !== 'open')<span class="venue-card__status">{{ $v->status === 'coming_soon' ? __('site.coming_soon') : ucfirst($v->status) }}</span>@endif
    <div class="venue-card__in"><b>{{ $v->name }} <em>by Viro</em></b><span class="small" style="opacity:.8">{{ $v->city }}</span></div>
</a>
