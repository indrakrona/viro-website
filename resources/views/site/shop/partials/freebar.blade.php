@php $free = \App\Support\Shop\Shipping::freeThreshold(); $left = max(0, $free - $subtotal); @endphp
<div class="free-bar">{{ $left > 0 ? __('shop.free_left', ['amount' => rupiah($left)]) : __('shop.free_ok') }}<i><b style="width:{{ min(100, round($subtotal / max(1, $free) * 100)) }}%"></b></i></div>
