<?php
    $imgs = $p->getMedia('cover')->merge($p->getMedia('gallery'));
    $main = $imgs->get(0); $alt2 = $imgs->get(1);
    $u = fn ($m) => $m ? ($m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl()) : null;
    $soldOut = ! $p->inStock();
    $badge = $p->onSale() ? 'sale' : $p->badge;
    $colours = $p->colourOptions();
?>
<article class="prod <?php echo e($soldOut ? 'prod--soldout' : ''); ?>">
    <a class="prod__img" href="<?php echo e($p->url()); ?>" data-soldout="<?php echo e(__('shop.sold_out')); ?>" data-cursor="<?php echo e(__('site.view_product')); ?>">
        <img src="<?php echo e($u($main) ?: ph_img()); ?>" alt="<?php echo e($p->imgAlt()); ?>" loading="lazy" width="900" height="900">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($alt2): ?><img class="alt" src="<?php echo e($u($alt2)); ?>" alt="" loading="lazy" width="900" height="900"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($badge && ! $soldOut): ?><span class="prod__badge <?php echo e($badge === 'sale' ? 'prod__badge--sale' : ''); ?>"><?php echo e(__('shop.'.$badge)); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($soldOut)): ?>
        <button class="prod__add" type="button" data-add="<?php echo e($p->id); ?>" <?php if($colours): ?> data-colour="<?php echo e($colours[0]['name']); ?>" <?php endif; ?> aria-label="<?php echo e(__('shop.quick_add', ['name' => $p->name])); ?>"><?php echo $__env->make('partials.icon', ['name' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="prod__body">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($showColl ?? false) && $p->collection): ?><span class="prod__coll"><?php echo e($p->collection->name); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <a class="prod__name" href="<?php echo e($p->url()); ?>"><?php echo e($p->name); ?></a>
        <div class="prod__row">
            <span class="price"><?php echo e(rupiah($p->price)); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p->onSale()): ?><s><?php echo e(rupiah($p->compare_at_price)); ?></s><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($colours) > 1): ?><span class="dots" aria-label="<?php echo e(count($colours)); ?> <?php echo e(__('shop.colour')); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($colours, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><i style="background:<?php echo e($c['hex']); ?>" title="<?php echo e($c['name']); ?>"></i><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</article>
<?php /**PATH /home/claude/viroliving-website/resources/views/partials/product-card.blade.php ENDPATH**/ ?>