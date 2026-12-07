<?php $__env->startSection('content'); ?>
<?php
    $locale = app()->getLocale();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
    $waText = urlencode(__('shop.wa_order', ['n' => $order->number, 'total' => rupiah($order->total)]));
    $flow = ['pending', 'paid', 'processing', 'shipped', 'completed'];
    $reached = array_search($order->status, $flow, true);
?>
<div class="wrap shop-page">
    <div class="co">
        <div>
            <p class="eyebrow"><?php echo e(__('shop.order_no', ['n' => $order->number])); ?></p>
            <h1 style="margin-top:1rem" data-split><?php echo acc(__('shop.thanks', ['name' => '*'.explode(' ', $order->customer_name)[0].'*'])); ?></h1>
            <p class="lead"><?php echo e(__('shop.order_received', ['email' => $order->customer_email])); ?></p>
            <div class="order-status">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->status === 'cancelled'): ?>
                    <span class="on"><?php echo e(__('shop.status.cancelled')); ?></span>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $flow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="<?php echo e($reached !== false && $k <= $reached ? 'on' : ''); ?>"><?php echo e(__('shop.status.'.$s)); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->tracking_number): ?><p><strong><?php echo e(__('shop.tracking')); ?>:</strong> <?php echo e($order->courier); ?> <?php echo e($order->tracking_number); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_status !== 'paid' && $order->status !== 'cancelled'): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_method === 'midtrans' && $midtrans && $order->payment_reference): ?>
                    <div class="paybox">
                        <p style="margin:0 0 1rem"><?php echo e(__('shop.pay_midtrans')); ?></p>
                        <button class="btn" type="button" data-snap="<?php echo e($order->payment_reference); ?>"><?php echo e(__('shop.pay_now')); ?> · <?php echo e(rupiah($order->total)); ?></button>
                        <script src="<?php echo e(\App\Support\Shop\Midtrans::snapUrl()); ?>" data-client-key="<?php echo e(config('viro.midtrans.client_key')); ?>" defer></script>
                    </div>
                <?php elseif($order->payment_method === 'whatsapp'): ?>
                    <div class="paybox"><p style="margin:0 0 1rem"><?php echo e(__('shop.pay_wa_t')); ?></p><a class="btn" href="https://wa.me/<?php echo e($wa); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener"><?php echo $__env->make('partials.icon', ['name' => 'whatsapp'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> WhatsApp</a></div>
                <?php else: ?>
                    <div class="paybox">
                        <p style="margin:0"><?php echo e(__('shop.pay_instructions')); ?></p>
                        <dl>
                            <dt><?php echo e(__('shop.bank')); ?></dt><dd><?php echo e(setting('bank_name', 'BCA')); ?></dd>
                            <dt><?php echo e(__('shop.account_name')); ?></dt><dd><?php echo e(setting('bank_account_name', 'PT Polymindo Permata')); ?></dd>
                            <dt><?php echo e(__('shop.account_no')); ?></dt><dd><?php echo e(setting('bank_account_number', '— (set in CMS → Site settings → Shop)')); ?></dd>
                            <dt><?php echo e(__('shop.amount')); ?></dt><dd><?php echo e(rupiah($order->total)); ?></dd>
                        </dl>
                        <p style="margin:1.2rem 0 0"><a class="btn btn--sm" href="https://wa.me/<?php echo e($wa); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener"><?php echo $__env->make('partials.icon', ['name' => 'whatsapp'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e(__('shop.send_receipt')); ?></a></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <p style="margin-top:2rem"><a class="link-arrow" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.continue')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p>
        </div>
        <aside class="co__box">
            <h2><?php echo e(__('shop.order_summary')); ?></h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="line" style="grid-template-columns:60px 1fr auto">
                    <span class="line__img"><img src="<?php echo e($i->product?->img('cover', 'thumb') ?: ph_img()); ?>" alt="" loading="lazy"></span>
                    <div><span class="line__name"><?php echo e($i->product?->name ?: $i->name); ?></span><div class="line__meta"><?php echo e($i->colour ? $i->colour.' · ' : ''); ?>× <?php echo e($i->quantity); ?></div></div>
                    <span class="line__total"><?php echo e(rupiah($i->total)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="sum" style="margin-top:1rem">
                <div><span><?php echo e(__('shop.subtotal')); ?></span><span><?php echo e(rupiah($order->subtotal)); ?></span></div>
                <div><span><?php echo e(__('shop.shipping')); ?></span><span class="<?php echo e($order->shipping ? '' : 'free'); ?>"><?php echo e($order->shipping ? rupiah($order->shipping) : __('shop.free')); ?></span></div>
                <div class="sum__total"><span><?php echo e(__('shop.total')); ?></span><span><?php echo e(rupiah($order->total)); ?></span></div>
            </div>
            <p class="small muted" style="margin-top:1.2rem"><?php echo e($order->customer_name); ?><br><?php echo e($order->address); ?>, <?php echo e($order->city); ?> <?php echo e($order->postal_code); ?><br><?php echo e($order->country); ?> · <?php echo e($order->customer_phone); ?></p>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/order.blade.php ENDPATH**/ ?>