<?php $locale = app()->getLocale(); $social = (array) setting('social', []); ?>
<footer class="site-footer" style="background:var(--deeper)">
    <div class="weave" data-weave data-mode="band" data-deg="0" data-stroke="#7D9849" data-w="12"></div>
    <div class="wrap footer__top">
        <div>
            <p class="footer__big"><?php echo $locale === 'id' ? 'Dianyam tangan.<br>Dibuat untuk bertahan.<br><em class="acc" style="color:#C7D89A">Untuk rumah tropis.</em>' : 'Woven by hand.<br>Made to last.<br><em class="acc" style="color:#C7D89A">For tropical homes.</em>'; ?></p>
            <div class="footer__news">
                <h2 class="h4" style="margin-bottom:.4rem"><?php echo e(__('shop.newsletter_title')); ?></h2>
                <p><?php echo e(__('shop.newsletter_text')); ?></p>
                <form action="<?php echo e(route('subscribe')); ?>" method="post" data-ajax data-ok="<?php echo e(__('site.subscribed')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="locale" value="<?php echo e($locale); ?>">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label class="sr-only" for="nl-email"><?php echo e(__('site.newsletter_placeholder')); ?></label>
                    <input id="nl-email" type="email" name="email" required placeholder="<?php echo e(__('site.newsletter_placeholder')); ?>">
                    <button type="submit"><?php echo e(__('site.subscribe')); ?> →</button>
                </form>
            </div>
        </div>
        <div class="footer__cols">
            <div>
                <h4><?php echo e(__('shop.shop')); ?></h4>
                <ul>
                    <li><a href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.shop_all')); ?></a></li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navCollections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><a href="<?php echo e($c->url()); ?>"><?php echo e($c->name); ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
            <div>
                <h4>ViroLiving</h4>
                <ul>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = \App\Models\Menu::at('footer'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><a href="<?php echo e(href($item['url'] ?? '')); ?>"><?php echo e(tr($item['label'] ?? '')); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li><a href="<?php echo e(localized_url('our-craft')); ?>"><?php echo e(__('shop.our_craft')); ?></a></li>
                        <li><a href="<?php echo e(localized_url('showroom')); ?>"><?php echo e(__('shop.showroom')); ?></a></li>
                        <li><a href="<?php echo e(localized_url('journal')); ?>"><?php echo e(__('site.journal')); ?></a></li>
                        <li><a href="<?php echo e(localized_url('shipping-returns')); ?>"><?php echo e(__('shop.shipping_returns')); ?></a></li>
                        <li><a href="<?php echo e(localized_url('contact')); ?>"><?php echo e(__('site.contact')); ?></a></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
            <div>
                <h4><?php echo e(__('site.footer.visit')); ?></h4>
                <ul>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a = setting('address_street')): ?><li style="opacity:.82"><?php echo e($a); ?><br><?php echo e(setting('address_city')); ?></li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($h = tsetting('opening_hours')): ?><li style="opacity:.82"><?php echo e($h); ?></li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($w = setting('whatsapp')): ?><li><a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $w)); ?>" target="_blank" rel="noopener">WhatsApp <?php echo e($w); ?></a></li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($e = setting('contact_email')): ?><li><a href="mailto:<?php echo e($e); ?>"><?php echo e($e); ?></a></li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
                <h4 style="margin-top:2rem"><?php echo e(__('site.footer.follow')); ?></h4>
                <ul>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $social; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($s['url'])): ?><li><a href="<?php echo e($s['url']); ?>" rel="noopener" target="_blank"><?php echo e($s['label'] ?? parse_url($s['url'], PHP_URL_HOST)); ?></a></li><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="wrap footer__brands">
        <a href="<?php echo e(localized_url('')); ?>" aria-label="ViroLiving"><img class="master" src="<?php echo e(asset('brand/viroliving-logo-reversed.svg')); ?>" alt="ViroLiving" loading="lazy" style="height:44px;width:auto"></a>
        <div class="row">
            <a href="<?php echo e(setting('viro_url', 'https://viroworld.com')); ?>" target="_blank" rel="noopener" class="endorse" style="opacity:.8;color:var(--viro-cream)"><?php echo e(__('shop.a_viro_brand')); ?> <img src="<?php echo e(asset('brand/viro-logo-cream.svg')); ?>" alt="Viro" loading="lazy" style="height:22px"></a>
        </div>
    </div>
    <div class="wrap footer__base">
        <span>© <?php echo e(date('Y')); ?> <?php echo e(setting('legal_name', 'PT Polymindo Permata')); ?>. <?php echo e(__('site.footer.rights')); ?></span>
        <nav>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \App\Models\Menu::at('footer_legal'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(href($item['url'] ?? '')); ?>"><?php echo e(tr($item['label'] ?? '')); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(url('sitemap.xml')); ?>">Sitemap</a>
        </nav>
    </div>
</footer>
<?php /**PATH /home/claude/viroliving-website/resources/views/partials/footer.blade.php ENDPATH**/ ?>