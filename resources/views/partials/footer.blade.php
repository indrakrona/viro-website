@php $locale = app()->getLocale(); $social = (array) setting('social', []); @endphp
<footer class="site-footer" style="background:var(--deeper)">
    <div class="weave" data-weave data-mode="band" data-deg="0" data-stroke="#7D9849" data-w="12"></div>
    <div class="wrap footer__top">
        <div>
            <p class="footer__big">{!! $locale === 'id' ? 'Dianyam tangan.<br>Dibuat untuk bertahan.<br><em class="acc" style="color:#C7D89A">Untuk rumah tropis.</em>' : 'Woven by hand.<br>Made to last.<br><em class="acc" style="color:#C7D89A">For tropical homes.</em>' !!}</p>
            <div class="footer__news">
                <h2 class="h4" style="margin-bottom:.4rem">{{ __('shop.newsletter_title') }}</h2>
                <p>{{ __('shop.newsletter_text') }}</p>
                <form action="{{ route('subscribe') }}" method="post" data-ajax data-ok="{{ __('site.subscribed') }}">
                    @csrf
                    <input type="hidden" name="locale" value="{{ $locale }}">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label class="sr-only" for="nl-email">{{ __('site.newsletter_placeholder') }}</label>
                    <input id="nl-email" type="email" name="email" required placeholder="{{ __('site.newsletter_placeholder') }}">
                    <button type="submit">{{ __('site.subscribe') }} →</button>
                </form>
            </div>
        </div>
        <div class="footer__cols">
            <div>
                <h4>{{ __('shop.shop') }}</h4>
                <ul>
                    <li><a href="{{ localized_url('shop') }}">{{ __('shop.shop_all') }}</a></li>
                    @foreach ($navCollections as $c)<li><a href="{{ $c->url() }}">{{ $c->name }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h4>ViroLiving</h4>
                <ul>
                    @forelse (\App\Models\Menu::at('footer') as $item)
                        <li><a href="{{ href($item['url'] ?? '') }}">{{ tr($item['label'] ?? '') }}</a></li>
                    @empty
                        <li><a href="{{ localized_url('our-craft') }}">{{ __('shop.our_craft') }}</a></li>
                        <li><a href="{{ localized_url('showroom') }}">{{ __('shop.showroom') }}</a></li>
                        <li><a href="{{ localized_url('journal') }}">{{ __('site.journal') }}</a></li>
                        <li><a href="{{ localized_url('shipping-returns') }}">{{ __('shop.shipping_returns') }}</a></li>
                        <li><a href="{{ localized_url('contact') }}">{{ __('site.contact') }}</a></li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h4>{{ __('site.footer.visit') }}</h4>
                <ul>
                    @if ($a = setting('address_street'))<li style="opacity:.82">{{ $a }}<br>{{ setting('address_city') }}</li>@endif
                    @if ($h = tsetting('opening_hours'))<li style="opacity:.82">{{ $h }}</li>@endif
                    @if ($w = setting('whatsapp'))<li><a href="https://wa.me/{{ preg_replace('/\D/', '', $w) }}" target="_blank" rel="noopener">WhatsApp {{ $w }}</a></li>@endif
                    @if ($e = setting('contact_email'))<li><a href="mailto:{{ $e }}">{{ $e }}</a></li>@endif
                </ul>
                <h4 style="margin-top:2rem">{{ __('site.footer.follow') }}</h4>
                <ul>
                    @foreach ($social as $s)
                        @if (! empty($s['url']))<li><a href="{{ $s['url'] }}" rel="noopener" target="_blank">{{ $s['label'] ?? parse_url($s['url'], PHP_URL_HOST) }}</a></li>@endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="wrap footer__brands">
        <a href="{{ localized_url('') }}" aria-label="ViroLiving"><img class="master" src="{{ asset('brand/viroliving-logo-reversed.svg') }}" alt="ViroLiving" loading="lazy" style="height:44px;width:auto"></a>
        <div class="row">
            <a href="{{ setting('viro_url', 'https://viroworld.com') }}" target="_blank" rel="noopener" class="endorse" style="opacity:.8;color:var(--viro-cream)">{{ __('shop.a_viro_brand') }} <img src="{{ asset('brand/viro-logo-cream.svg') }}" alt="Viro" loading="lazy" style="height:22px"></a>
        </div>
    </div>
    <div class="wrap footer__base">
        <span>© {{ date('Y') }} {{ setting('legal_name', 'PT Polymindo Permata') }}. {{ __('site.footer.rights') }}</span>
        <nav>
            @foreach (\App\Models\Menu::at('footer_legal') as $item)
                <a href="{{ href($item['url'] ?? '') }}">{{ tr($item['label'] ?? '') }}</a>
            @endforeach
            <a href="{{ url('sitemap.xml') }}">Sitemap</a>
        </nav>
    </div>
</footer>
