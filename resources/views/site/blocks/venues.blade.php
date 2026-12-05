@php $venues = \App\Models\Venue::active()->with('media')->get(); @endphp
<section class="section" style="background:#ECEAE6">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:2rem;flex-wrap:wrap;margin-bottom:clamp(40px,5vw,72px)">
            <div>
                @if (! empty($d['eyebrow']))<p class="eyebrow" style="color:#1A1A1A">{{ $d['eyebrow'] }}</p>@endif
                <h2 class="h2" style="margin-top:1rem;color:#1A1A1A" data-split>{!! acc($d['heading'] ?? __('site.venues')) !!}</h2>
            </div>
            @if (! empty($d['text']))<p class="lead" style="max-width:36ch">{{ $d['text'] }}</p>@endif
        </div>
        <div class="cards" style="--cols: {{ min(4, max(1, $venues->count())) }}" data-stagger>
            @foreach ($venues as $v)@include('partials.venue-card', ['v' => $v])@endforeach
        </div>
    </div>
</section>
