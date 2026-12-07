<section class="section--tight" style="padding-top:0">
    <div class="wrap">
        <div class="trust">
            <div><b><?php echo e(__('shop.trust_hand')); ?></b><?php echo e(__('shop.trust_hand_t')); ?></div>
            <div><b><?php echo e(__('shop.trust_fibre')); ?></b><?php echo e(__('shop.trust_fibre_t')); ?></div>
            <div><b><?php echo e(__('shop.trust_ship')); ?></b><?php echo e(__('shop.trust_ship_t', ['amount' => rupiah(\App\Support\Shop\Shipping::freeThreshold())])); ?></div>
            <div><b><?php echo e(__('shop.trust_pay')); ?></b><?php echo e(__('shop.trust_pay_t')); ?></div>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/partials/trust.blade.php ENDPATH**/ ?>