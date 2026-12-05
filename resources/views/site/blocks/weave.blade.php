@php $style = $d['style'] ?? 'brown'; $stroke = $style === 'brown' ? '#B98A58' : '#D8C6AE'; @endphp
<div class="weave-band weave-band--{{ $style }}" style="{{ ! empty($d['height']) ? 'height:'.(int) $d['height'].'px' : '' }}" aria-hidden="true">
    <div class="weave" data-weave data-mode="{{ $d['mode'] ?? 'step' }}" data-stroke="{{ $stroke }}" data-w="{{ $d['unit'] ?? 13 }}"></div>
    @if (! empty($d['caption']))<span class="weave-band__cap">{{ $d['caption'] }}</span>@endif
</div>
