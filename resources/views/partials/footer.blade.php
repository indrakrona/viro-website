@php $locale = app()->getLocale(); $social = (array) setting('social', []); @endphp
<footer class="site-footer">
    <div class="weave" data-weave data-mode="band" data-deg="0" data-stroke="#B98A58" data-w="12"></div>
    <div class="wrap footer__top">
        <div>
            <p class="footer__big">{!! $locale === 'id' ? 'Satu ekosistem.<br>Satu standar.<br><em class="acc">Satu Viro.</em>' : 'One ecosystem.<br>One standard.<br><em class="acc">One Viro.</em>' !!}</p>
            <div class="footer__news">
                <h2 class="h4" style="margin-bottom:.4rem">{{ __('site.newsletter_title') }}</h2>
                <p>{{ __('site.newsletter_text') }}</p>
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
                <h4>{{ __('site.brands') }}</h4>
                <ul>
                    @foreach ($navBrands->where('kind', '!=', 'master') as $b)
                        <li><a href="{{ $b->url() }}">{{ $b->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>{{ __('site.footer.company') }}</h4>
                <ul>
                    @forelse (\App\Models\Menu::at('footer') as $item)
                        <li><a href="{{ str_starts_with($item['url'] ?? '', 'http') ? $item['url'] : localized_url($item['url'] ?? '') }}">{{ tr($item['label'] ?? '') }}</a></li>
                    @empty
                        <li><a href="{{ localized_url('about') }}">About</a></li>
                        <li><a href="{{ localized_url('projects') }}">{{ __('site.projects') }}</a></li>
                        <li><a href="{{ localized_url('products') }}">{{ __('site.products') }}</a></li>
                        <li><a href="{{ localized_url('journal') }}">{{ __('site.journal') }}</a></li>
                        <li><a href="{{ localized_url('contact') }}">{{ __('site.contact') }}</a></li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h4>{{ __('site.footer.visit') }}</h4>
                <ul>
                    @if ($a = setting('address_street'))<li style="opacity:.82">{{ $a }}<br>{{ setting('address_city') }}{{ setting('address_country') ? ', '.setting('address_country_name', 'Indonesia') : '' }}</li>@endif
                    @if ($e = setting('contact_email'))<li><a href="mailto:{{ $e }}">{{ $e }}</a></li>@endif
                    @if ($p = setting('contact_phone'))<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $p) }}">{{ $p }}</a></li>@endif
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
        <a href="{{ localized_url('') }}" aria-label="Viro"><img class="master" src="{{ asset('brand/viro-logo-cream.svg') }}" alt="Viro" loading="lazy"></a>
        <div class="row">
            @foreach ($navBrands->where('kind', '!=', 'master') as $b)
                <a href="{{ $b->url() }}"><img src="{{ $b->img('logo_reversed', 'card') ?: asset('brand/'.($b->slug === 'experience' ? 'viro-experience-logo-cream' : $b->slug.'-logo-reversed').'.svg') }}" alt="{{ $b->name }}" loading="lazy"></a>
            @endforeach
        </div>
    </div>
    <div class="wrap footer__base">
        <span>© {{ date('Y') }} {{ setting('legal_name', 'Viro') }}. {{ __('site.footer.rights') }}</span>
        <nav>
            @foreach (\App\Models\Menu::at('footer_legal') as $item)
                <a href="{{ localized_url($item['url'] ?? '') }}">{{ tr($item['label'] ?? '') }}</a>
            @endforeach
            <a href="{{ url('sitemap.xml') }}">Sitemap</a>
        </nav>
    </div>
</footer>
