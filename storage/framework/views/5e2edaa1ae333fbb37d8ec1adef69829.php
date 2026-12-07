<?php $__env->startSection('content'); ?>
<?php $locale = app()->getLocale(); $f = fn ($k) => __('site.form.'.$k); ?>
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D8C6AE"></div>
    <div class="wrap">
        <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <h1 class="h1" data-split><?php echo acc($page?->getTranslation('title', $locale) ?: ($locale === 'id' ? 'Mari *bicara.*' : 'Let’s *talk.*')); ?></h1>
        <p class="lead" data-hero-fade><?php echo e($page?->intro ?: ($locale === 'id' ? 'Pertanyaan pesanan, hampers korporat, pembelian grosir atau pesanan khusus — kami siap membantu.' : 'Order questions, corporate gifts, wholesale or a custom piece — we are happy to help.')); ?></p>
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap detail" style="grid-template-columns:7fr 4fr">
        <div>
            <form class="form" action="<?php echo e(route('inquiries.store')); ?>" method="post" data-ajax data-utm data-done="#form-done" data-error="<?php echo e($f('error')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="locale" value="<?php echo e($locale); ?>">
                <input type="hidden" name="source_url" value="<?php echo e(url()->full()); ?>">
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <fieldset class="field" style="border:0;padding:0;margin:0">
                    <legend style="font-size:var(--fs-xs);letter-spacing:.14em;text-transform:uppercase;font-weight:600;color:var(--ink-soft);margin-bottom:.8rem"><?php echo e($f('type')); ?></legend>
                    <div class="type-chips">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('site.form.types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="radio" name="type" id="t-<?php echo e($k); ?>" value="<?php echo e($k); ?>" <?php if($type === $k): echo 'checked'; endif; ?>><label for="t-<?php echo e($k); ?>"><?php echo e($label); ?></label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </fieldset>
                <div class="form-row">
                    <div class="field"><label for="f-name"><?php echo e($f('name')); ?></label><input id="f-name" name="name" required autocomplete="name"></div>
                    <div class="field"><label for="f-email"><?php echo e($f('email')); ?></label><input id="f-email" name="email" type="email" required autocomplete="email"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="f-phone"><?php echo e($f('phone')); ?> <small>(<?php echo e($f('optional')); ?>)</small></label><input id="f-phone" name="phone" autocomplete="tel"></div>
                    <div class="field"><label for="f-company"><?php echo e($f('company')); ?> <small>(<?php echo e($f('optional')); ?>)</small></label><input id="f-company" name="company" autocomplete="organization"></div>
                </div>
                <div class="form-row">
                    <div class="field"><label for="f-country"><?php echo e($f('country')); ?></label><input id="f-country" name="country" autocomplete="country-name"></div>
                    <div class="field"><label for="f-order"><?php echo e(__('shop.order_no', ['n' => ''])); ?> <small>(<?php echo e($f('optional')); ?>)</small></label><input id="f-order" name="timeline" placeholder="VL-…"></div>
                </div>
                <div class="field"><span style="font-size:var(--fs-xs);letter-spacing:.14em;text-transform:uppercase;font-weight:600;color:var(--ink-soft)"><?php echo e($f('products')); ?></span>
                    <div class="multi"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input type="checkbox" id="p-<?php echo e($p->id); ?>" name="products[]" value="<?php echo e($p->name); ?>"><label for="p-<?php echo e($p->id); ?>"><?php echo e($p->name); ?></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                </div>
                                <div class="field"><label for="f-msg"><?php echo e($f('message')); ?></label><textarea id="f-msg" name="message" rows="5"></textarea></div>
                <label class="check"><input type="checkbox" name="consent" value="1" required> <?php echo e($f('consent')); ?></label>
                <p><button class="btn" type="submit" data-sending="<?php echo e($f('sending')); ?>"><?php echo e($f('send')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></p>
            </form>
            <div id="form-done" class="form-done" hidden>
                <p class="eyebrow">✓</p>
                <h2 class="h2" style="margin:1rem 0"><?php echo str_replace(':name', '<span data-name></span>', e(__('site.form.thanks_title'))); ?></h2>
                <p class="lead"><?php echo e($f('thanks_text')); ?></p>
            </div>
        </div>
        <aside class="detail__aside">
            <div class="contact-cards">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($e = setting('contact_email')): ?><div><small>Email</small><a href="mailto:<?php echo e($e); ?>"><?php echo e($e); ?></a></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p = setting('contact_phone')): ?><div><small><?php echo e($locale === 'id' ? 'Telepon' : 'Phone'); ?></small><a href="tel:<?php echo e(preg_replace('/[^\d+]/', '', $p)); ?>"><?php echo e($p); ?></a></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($w = setting('whatsapp')): ?><div><small>WhatsApp</small><a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $w)); ?>" target="_blank" rel="noopener"><?php echo e($w); ?></a></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a = setting('address_street')): ?><div><small><?php echo e($locale === 'id' ? 'Kantor' : 'Office'); ?></small><p><?php echo e($a); ?>, <?php echo e(setting('address_city')); ?></p></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </aside>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/contact.blade.php ENDPATH**/ ?>