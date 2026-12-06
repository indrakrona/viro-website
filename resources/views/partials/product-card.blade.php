<a class="pcard" href="{{ $p->url() }}" data-cursor="{{ __('site.view_product') }}">
    <div class="pcard__img"><img src="{{ $p->img('cover', 'card') ?: ph_img($p->shop_url ? 'noema-play-weave' : 'waldorf-thatch-detail') }}" alt="{{ $p->imgAlt() }}" loading="lazy"></div>
    <div class="pcard__body">
        <h3>{{ $p->name }}</h3>
        <p>{{ $p->tagline }}</p>
        @if ($p->shop_url)<span class="small muted" style="margin:-.6rem 0 .2rem">{{ __('site.available_at') }} viroliving.com</span>@endif
        <span class="link-arrow">{{ __('site.view_product') }} @include('partials.icon', ['name' => 'arrow'])</span>
    </div>
</a>
