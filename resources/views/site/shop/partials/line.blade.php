<div class="line" data-line="{{ $l->key }}">
    <a class="line__img" href="{{ $l->product->url() }}"><img src="{{ $l->product->img('cover', 'thumb') ?: ph_img() }}" alt="" loading="lazy"></a>
    <div>
        <a class="line__name" href="{{ $l->product->url() }}">{{ $l->product->name }}</a>
        <div class="line__meta">{{ $l->colour ? $l->colour.' · ' : '' }}{{ rupiah($l->price) }}</div>
        <div class="line__ctl">
            <div class="qty qty--sm"><button type="button" data-line-step="-1" aria-label="−">−</button><input type="number" value="{{ $l->qty }}" min="0" max="99" data-line-qty aria-label="{{ __('shop.quantity') }}"><button type="button" data-line-step="1" aria-label="+">+</button></div>
            <button type="button" class="line__rm" data-line-remove>{{ __('shop.remove') }}</button>
        </div>
    </div>
    <span class="line__total">{{ rupiah($l->total) }}</span>
</div>
