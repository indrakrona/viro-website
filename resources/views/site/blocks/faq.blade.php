@php
    $faqs = \App\Models\Faq::active()->when(! empty($d['group']), fn ($q) => $q->where('group', $d['group']))->get();
    $seo->addFaqs($faqs);
@endphp
<section class="section {{ ($d['theme'] ?? '') === 'dark' ? 'section--dark' : '' }}">
    <div class="wrap grid-12">
        <div style="grid-column:span 4">
            <p class="eyebrow">{{ $d['eyebrow'] ?? 'FAQ' }}</p>
            <h2 class="h2" style="margin-top:1rem;color:inherit" data-split>{!! acc($d['heading'] ?? __('site.faq')) !!}</h2>
        </div>
        <div class="faq" style="grid-column:6/span 7">
            @foreach ($faqs as $f)
                <details @if($loop->first) open @endif><summary>{{ $f->question }}<i></i></summary><div class="faq__a prose">{!! $f->answer !!}</div></details>
            @endforeach
        </div>
    </div>
</section>
