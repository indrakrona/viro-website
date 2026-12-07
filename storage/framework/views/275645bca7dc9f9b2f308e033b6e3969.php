<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lines->isEmpty()): ?>
    <div class="empty"><p><?php echo e(__('shop.empty_bag')); ?></p><a class="btn btn--sm" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.continue')); ?></a></div>
<?php else: ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('site.shop.partials.line', ['l' => $l], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<template data-foot>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lines->isNotEmpty()): ?>
    <?php echo $__env->make('site.shop.partials.freebar', ['subtotal' => $subtotal], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="sum"><div class="sum__total"><span><?php echo e(__('shop.subtotal')); ?></span><span><?php echo e(rupiah($subtotal)); ?></span></div></div>
    <a class="btn" href="<?php echo e(localized_url('checkout')); ?>"><?php echo e(__('shop.checkout')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    <a class="link-arrow" style="justify-self:center" href="<?php echo e(localized_url('cart')); ?>"><?php echo e(__('shop.view_bag')); ?></a>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</template>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/partials/drawer.blade.php ENDPATH**/ ?>