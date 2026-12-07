<?php
    $ids = array_map('intval', (array) ($d['collections'] ?? []));
    $list = \App\Models\Collection::active()->with('media')->withCount(['products' => fn ($q) => $q->where('is_active', true)])
        ->when($ids, fn ($q) => $q->whereIn('id', $ids))->get();
?>
<section class="section <?php echo e(($d['theme'] ?? '') === 'cream' ? 'section--cream' : ''); ?>">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(40px,5vw,72px);align-items:end">
            <div style="grid-column:span 7">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split><?php echo acc($d['heading'] ?? __('shop.collections')); ?></h2>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['text'])): ?><p class="lead" style="grid-column:9/span 4"><?php echo e($d['text']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="colls" style="--n: <?php echo e(min(4, max(1, $list->count()))); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="coll" href="<?php echo e($c->url()); ?>" data-cursor="<?php echo e(__('shop.shop')); ?>">
                    <img src="<?php echo e($c->img('cover', 'hero') ?: ph_img()); ?>" alt="<?php echo e($c->imgAlt()); ?>" loading="lazy" data-parallax="8">
                    <span class="coll__in"><b><?php echo e($c->name); ?></b><span><?php echo e($c->tagline ? plain($c->tagline) : ''); ?><em style="font-style:normal;white-space:nowrap"><?php echo e(__('shop.products_count', ['n' => $c->products_count])); ?> →</em></span></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/collections.blade.php ENDPATH**/ ?>