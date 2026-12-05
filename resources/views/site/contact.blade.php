@extends('layouts.site')

@section('content')
@php $locale = app()->getLocale(); $f = fn ($k) => __('site.form.'.$k); @endphp
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
    <div class="wrap">
        @include('partials.crumbs')
        <h1 class="h1" data-split>{!! acc($page?->getTranslation('title', $locale) ?: ($locale === 'id' ? 'Mari *bicara.*' : 'Let’s *talk.*')) !!}</h1>
        <p class="lead" data-hero-fade>{{ $page?->intro ?: ($locale === 'id' ? 'Proyek, sampel, kemitraan, atau kunjungan — ceritakan kepada kami.' : 'Projects, samples, partnerships or a visit — tell us what you have in mind.') }}</p>
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap detail" style="grid-template-columns:7fr 4fr">
        <div>
            <form class="form" action="{{ route('inquiries.store') }}" method="post" data-ajax data-utm data-done="#form-done" data-error="{{ $f('error') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <input type="hidden" name="source_url" value="{{ url()->full() }}">
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <fieldset class="field" style="border:0;padding:0;margin:0">
                    <legend style="font-size:var(--fs-xs);letter-spacing:.14em;text-transform:uppercase;font-weight:600;color:var(--ink-soft);margin-bottom:.8rem">{{ $f('type') }}</legend>
                    <div class="type-chips">
                        @foreach (__('site.form.types') as $k => $label)
                            <input type="radio" name="type" id="t-{{ $k }}" value="{{ $k }}" @checked($type === $k)><label for="t-{{ $k }}">{{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="form-row">
                    <div class="field"><label for="f-name">{{ $f('name') }}</label><input id="f-name" name="name" required autocomplete="name"></div>
                    <div class="field"><label for="f-email">{{ $f('email') }}</label><input id="f-email" name="email" type="email" required autocomplete="email"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="f-phone">{{ $f('phone') }} <small>({{ $f('optional') }})</small></label><input id="f-phone" name="phone" autocomplete="tel"></div>
                    <div class="field"><label for="f-company">{{ $f('company') }} <small>({{ $f('optional') }})</small></label><input id="f-company" name="company" autocomplete="organization"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="f-role">{{ $f('role') }} <small>({{ $f('optional') }})</small></label><input id="f-role" name="role" autocomplete="organization-title"></div>
                    <div class="field"><label for="f-country">{{ $f('country') }}</label><input id="f-country" name="country" autocomplete="country-name"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="f-brand">{{ $f('brand') }}</label>
                        <select id="f-brand" name="brand_interest"><option value="">—</option>@foreach ($brands->where('kind', '!=', 'master') as $b)<option value="{{ $b->slug }}">{{ $b->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="f-stage">{{ $f('stage') }}</label>
                        <select id="f-stage" name="project_stage"><option value="">—</option>@foreach (__('site.form.stages') as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                </div>
                <div class="field"><span style="font-size:var(--fs-xs);letter-spacing:.14em;text-transform:uppercase;font-weight:600;color:var(--ink-soft)">{{ $f('products') }}</span>
                    <div class="multi">@foreach ($products as $p)<input type="checkbox" id="p-{{ $p->id }}" name="products[]" value="{{ $p->name }}"><label for="p-{{ $p->id }}">{{ $p->name }}</label>@endforeach</div>
                </div>
                <div class="field"><label for="f-address">{{ $f('address') }} <small>({{ $f('optional') }})</small></label><textarea id="f-address" name="address" rows="2" style="min-height:70px"></textarea></div>
                <div class="field"><label for="f-msg">{{ $f('message') }}</label><textarea id="f-msg" name="message" rows="5"></textarea></div>
                <label class="check"><input type="checkbox" name="consent" value="1" required> {{ $f('consent') }}</label>
                <p><button class="btn" type="submit" data-sending="{{ $f('sending') }}">{{ $f('send') }} @include('partials.icon', ['name' => 'arrow'])</button></p>
            </form>
            <div id="form-done" class="form-done" hidden>
                <p class="eyebrow">✓</p>
                <h2 class="h2" style="margin:1rem 0">{!! str_replace(':name', '<span data-name></span>', e(__('site.form.thanks_title'))) !!}</h2>
                <p class="lead">{{ $f('thanks_text') }}</p>
            </div>
        </div>
        <aside class="detail__aside">
            <div class="contact-cards">
                @if ($e = setting('contact_email'))<div><small>Email</small><a href="mailto:{{ $e }}">{{ $e }}</a></div>@endif
                @if ($p = setting('contact_phone'))<div><small>{{ $locale === 'id' ? 'Telepon' : 'Phone' }}</small><a href="tel:{{ preg_replace('/[^\d+]/', '', $p) }}">{{ $p }}</a></div>@endif
                @if ($w = setting('whatsapp'))<div><small>WhatsApp</small><a href="https://wa.me/{{ preg_replace('/\D/', '', $w) }}" target="_blank" rel="noopener">{{ $w }}</a></div>@endif
                @if ($a = setting('address_street'))<div><small>{{ $locale === 'id' ? 'Kantor' : 'Office' }}</small><p>{{ $a }}, {{ setting('address_city') }}</p></div>@endif
            </div>
        </aside>
    </div>
</section>
@endsection
