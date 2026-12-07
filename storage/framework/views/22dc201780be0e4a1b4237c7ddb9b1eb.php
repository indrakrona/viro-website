<?php $__env->startSection('content'); ?>
<?php $locale = app()->getLocale(); $countries = ['ID' => 'Indonesia', 'SG' => 'Singapore', 'MY' => 'Malaysia', 'AU' => 'Australia', 'US' => 'United States', 'GB' => 'United Kingdom', 'NL' => 'Netherlands', 'DE' => 'Germany', 'FR' => 'France', 'JP' => 'Japan', 'AE' => 'United Arab Emirates', 'QA' => 'Qatar', 'MV' => 'Maldives']; ?>
<div class="wrap shop-page">
    <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <h1 data-split><?php echo acc($locale === 'id' ? '*Checkout*' : '*Checkout*'); ?></h1>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?><div class="alert"><?php echo e($errors->first()); ?></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <form class="co" method="post" action="<?php echo e(route('checkout.store')); ?>" data-checkout data-free="<?php echo e(\App\Support\Shop\Shipping::freeThreshold()); ?>" data-subtotal="<?php echo e($subtotal); ?>">
        <?php echo csrf_field(); ?>
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div>
            <fieldset><legend><i>01</i> <?php echo e(__('shop.contact')); ?></legend>
                <div class="form">
                    <div class="field"><label for="c-name"><?php echo e(__('shop.name')); ?></label><input id="c-name" name="customer_name" value="<?php echo e(old('customer_name')); ?>" required autocomplete="name"></div>
                    <div class="form-row">
                        <div class="field"><label for="c-email"><?php echo e(__('shop.email')); ?></label><input id="c-email" type="email" name="customer_email" value="<?php echo e(old('customer_email')); ?>" required autocomplete="email"></div>
                        <div class="field"><label for="c-phone"><?php echo e(__('shop.phone')); ?></label><input id="c-phone" type="tel" name="customer_phone" value="<?php echo e(old('customer_phone')); ?>" required autocomplete="tel" placeholder="+62"></div>
                    </div>
                </div>
            </fieldset>
            <fieldset><legend><i>02</i> <?php echo e(__('shop.delivery')); ?></legend>
                <div class="form">
                    <div class="field"><label for="c-country"><?php echo e(__('shop.country')); ?></label><select id="c-country" name="country" data-country><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('country', 'ID') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></select></div>
                    <div class="field"><label for="c-address"><?php echo e(__('shop.address')); ?></label><input id="c-address" name="address" value="<?php echo e(old('address')); ?>" required autocomplete="street-address"></div>
                    <div class="form-row">
                        <div class="field"><label for="c-city"><?php echo e(__('shop.city')); ?></label><input id="c-city" name="city" value="<?php echo e(old('city')); ?>" required autocomplete="address-level2"></div>
                        <div class="field"><label for="c-prov"><?php echo e(__('shop.province')); ?></label><input id="c-prov" name="province" value="<?php echo e(old('province')); ?>" autocomplete="address-level1"></div>
                    </div>
                    <div class="field" style="max-width:220px"><label for="c-postal"><?php echo e(__('shop.postal')); ?></label><input id="c-postal" name="postal_code" value="<?php echo e(old('postal_code')); ?>" autocomplete="postal-code"></div>
                    <div><span class="opt__label" style="display:block"><?php echo e(__('shop.zone')); ?></span>
                        <div class="pick">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $z): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label><input type="radio" name="shipping_zone" value="<?php echo e($k); ?>" data-rate="<?php echo e($z['rate']); ?>" data-intl="<?php echo e($k === 'international' ? 1 : 0); ?>" <?php if(old('shipping_zone', 'jabodetabek') === $k): echo 'checked'; endif; ?>><span><?php echo e($z[$locale] ?? $z['en']); ?></span><b><?php echo e(rupiah($z['rate'])); ?></b></label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div class="field"><label for="c-notes"><?php echo e(__('shop.notes')); ?></label><textarea id="c-notes" name="notes" rows="2" style="min-height:80px"><?php echo e(old('notes')); ?></textarea></div>
                </div>
            </fieldset>
            <fieldset><legend><i>03</i> <?php echo e(__('shop.payment')); ?></legend>
                <div class="pick">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($midtrans): ?>
                        <label><input type="radio" name="payment_method" value="midtrans" <?php if(old('payment_method', 'midtrans') === 'midtrans'): echo 'checked'; endif; ?>><span><?php echo e(__('shop.pay_midtrans')); ?><small><?php echo e(__('shop.pay_midtrans_t')); ?></small></span></label>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <label><input type="radio" name="payment_method" value="bank_transfer" <?php if(old('payment_method', $midtrans ? 'midtrans' : 'bank_transfer') === 'bank_transfer'): echo 'checked'; endif; ?>><span><?php echo e(__('shop.pay_bank')); ?><small><?php echo e(__('shop.pay_bank_t')); ?></small></span></label>
                    <label><input type="radio" name="payment_method" value="whatsapp" <?php if(old('payment_method') === 'whatsapp'): echo 'checked'; endif; ?>><span><?php echo e(__('shop.pay_wa')); ?><small><?php echo e(__('shop.pay_wa_t')); ?></small></span></label>
                </div>
            </fieldset>
        </div>
        <aside class="co__box">
            <h2><?php echo e(__('shop.order_summary')); ?></h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="line" style="grid-template-columns:60px 1fr auto">
                    <span class="line__img"><img src="<?php echo e($l->product->img('cover', 'thumb') ?: ph_img()); ?>" alt="" loading="lazy"></span>
                    <div><span class="line__name"><?php echo e($l->product->name); ?></span><div class="line__meta"><?php echo e($l->colour ? $l->colour.' · ' : ''); ?>× <?php echo e($l->qty); ?></div></div>
                    <span class="line__total"><?php echo e(rupiah($l->total)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="sum" style="margin-top:1rem">
                <div><span><?php echo e(__('shop.subtotal')); ?></span><span><?php echo e(rupiah($subtotal)); ?></span></div>
                <div><span><?php echo e(__('shop.shipping')); ?></span><span data-ship-out data-free-label="<?php echo e(__('shop.free')); ?>">—</span></div>
                <div class="sum__total"><span><?php echo e(__('shop.total')); ?></span><span data-total-out><?php echo e(rupiah($subtotal)); ?></span></div>
            </div>
            <button class="btn" type="submit" style="width:100%;justify-content:center;margin-top:1.4rem"><?php echo e(__('shop.place_order')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
            <p class="small muted" style="margin-top:1rem;text-align:center">🔒 <?php echo e(__('shop.secure')); ?> · <?php echo e(__('shop.agree')); ?></p>
        </aside>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/checkout.blade.php ENDPATH**/ ?>