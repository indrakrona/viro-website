<?php $__env->startSection('content'); ?>
<?php $locale = app()->getLocale(); $base = $collection ? $collection->url() : localized_url('shop'); ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($collection): ?>
<section class="coll-banner">
    <div class="coll-banner__media" data-parallax="14"><img src="<?php echo e($collection->img('cover', 'hero') ?: ph_img()); ?>" alt="<?php echo e($collection->imgAlt()); ?>" fetchpriority="high"></div>
    <div class="wrap">
        <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <h1 class="h1" data-split><?php echo acc($collection->tagline ?: $collection->name); ?></h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($collection->description): ?><p class="lead" data-hero-fade><?php echo e(strip_tags($collection->description)); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php else: ?>
<section class="page-intro">
    <div class="page-intro__weave weave" data-weave data-mode="right" data-stroke="#D9DEC4"></div>
    <div class="wrap shop-head">
        <div>
            <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <h1 class="h1" data-split><?php echo acc($locale === 'id' ? 'Semua *koleksi.*' : 'The whole *collection.*'); ?></h1>
        </div>
        <p class="lead" data-hero-fade><?php echo e($locale === 'id' ? 'Keranjang, tas, dan peralatan saji yang dianyam tangan dari serat Viro — tahan lama, tahan cuaca, dan dapat didaur ulang.' : 'Baskets, bags and tableware handwoven from Viro fibre — made to last, weatherproof and recyclable.'); ?></p>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<section class="section" style="padding-top:<?php echo e($collection ? 'clamp(32px,4vw,56px)' : '0'); ?>">
    <div class="wrap">
        <div class="toolbar">
            <div class="chips" role="navigation" aria-label="<?php echo e(__('shop.collections')); ?>">
                <a class="chip <?php echo e($collection ? '' : 'is-active'); ?>" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.all')); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navCollections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="chip <?php echo e($collection?->id === $c->id ? 'is-active' : ''); ?>" href="<?php echo e($c->url()); ?>"><?php echo e($c->name); ?><sup><?php echo e($c->products_count); ?></sup></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <form method="get" action="<?php echo e($base); ?>" class="small" style="display:flex;gap:.6rem;align-items:center">
                <span class="muted"><?php echo e(__('shop.showing', ['n' => $products->count()])); ?> ·</span>
                <label for="sort" class="muted"><?php echo e(__('shop.sort')); ?></label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['featured' => 'sort_featured', 'new' => 'sort_new', 'price-asc' => 'sort_low', 'price-desc' => 'sort_high']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($v); ?>" <?php if($sort === $v): echo 'selected'; endif; ?>><?php echo e(__('shop.'.$k)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </form>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isEmpty()): ?>
            <p class="empty"><?php echo e(__('shop.nothing')); ?></p>
        <?php else: ?>
            <div class="prod-grid" data-stagger>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.product-card', ['p' => $p, 'showColl' => ! $collection], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php echo $__env->make('site.shop.partials.trust', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', ['hero' => (bool) $collection], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/index.blade.php ENDPATH**/ ?>