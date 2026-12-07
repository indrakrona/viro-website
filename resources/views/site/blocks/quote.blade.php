<section class="section {{ ($d['theme'] ?? '') === 'dark' ? 'section--dark' : 'section--cream' }}">
    <div class="wrap">
        <blockquote class="quote" style="margin:0" data-statement>“{{ $d['quote'] ?? '' }}”</blockquote>
        @if (! empty($d['author']))<p class="quote-by">{{ $d['author'] }}@if(! empty($d['role'])) · {{ $d['role'] }}@endif</p>@endif
    </div>
</section>
