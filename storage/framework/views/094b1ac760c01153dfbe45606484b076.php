<?php $__env->startSection('content'); ?>
<div class="wrap shop-page">
    <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <h1 data-split><?php echo acc(app()->getLocale() === 'id' ? 'Keranjang *Anda.*' : 'Your *bag.*'); ?></h1>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('cart')): ?><div class="alert"><?php echo e($errors->first('cart')); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lines->isEmpty()): ?>
        <p class="lead"><?php echo e(__('shop.empty_bag')); ?></p>
        <p style="margin-top:2rem"><a class="btn" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.continue')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p>
    <?php else: ?>
        <div class="co" data-cart-page>
            <div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('site.shop.partials.line', ['l' => $l], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
            <aside class="co__box">
                <h2><?php echo e(__('shop.order_summary')); ?></h2>
                <?php echo $__env->make('site.shop.partials.freebar', ['subtotal' => $subtotal], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="sum" style="margin-top:1.2rem">
                    <div><span><?php echo e(__('shop.subtotal')); ?></span><span><?php echo e(rupiah($subtotal)); ?></span></div>
                    <div><span><?php echo e(__('shop.shipping')); ?></span><span><?php echo e(__('shop.calc_at_checkout')); ?></span></div>
                    <div class="sum__total"><span><?php echo e(__('shop.total')); ?></span><span><?php echo e(rupiah($subtotal)); ?></span></div>
                </div>
                <p style="margin-top:1.4rem"><a class="btn" style="width:100%;justify-content:center" href="<?php echo e(localized_url('checkout')); ?>"><?php echo e(__('shop.checkout')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p>
                <p class="small muted" style="text-align:center;margin-top:1rem"><a class="link-arrow" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.continue')); ?></a></p>
            </aside>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/cart.blade.php ENDPATH**/ ?>