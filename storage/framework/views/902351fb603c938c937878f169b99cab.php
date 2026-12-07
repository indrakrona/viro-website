<?php
    $ids = array_map('intval', (array) ($d['products'] ?? []));
    $source = $d['source'] ?? 'featured';
    $limit = (int) ($d['limit'] ?? 8) ?: 8;
    $q = \App\Models\Product::query()->where('is_active', true)->with(['media', 'collection']);
    $list = match ($source) {
        'selected' => $q->whereIn('id', $ids)->get()->sortBy(fn ($p) => array_search($p->id, $ids))->values(),
        'collection' => $q->where('collection_id', (int) ($d['collection'] ?? 0))->orderBy('sort')->take($limit)->get(),
        'new' => $q->latest('id')->take($limit)->get(),
        default => $q->orderByDesc('is_featured')->orderBy('sort')->take($limit)->get(),
    };
    $rail = ($d['layout'] ?? 'grid') === 'rail';
?>
<section class="section <?php echo e(($d['theme'] ?? '') === 'cream' ? 'section--cream' : ''); ?>">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(36px,4.5vw,64px);align-items:end">
            <div style="grid-column:span 8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split><?php echo acc($d['heading'] ?? __('shop.shop')); ?></h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['text'])): ?><p class="lead" style="margin-top:1.2rem"><?php echo e($d['text']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div style="grid-column:10/span 3;justify-self:end"><a class="link-arrow" href="<?php echo e(href($d['cta_url'] ?? 'shop')); ?>"><?php echo e($d['cta_label'] ?? __('shop.shop_all')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rail): ?>
            <div class="rail" data-stagger><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.product-card', ['p' => $p, 'showColl' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <?php else: ?>
            <div class="prod-grid" data-stagger><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.product-card', ['p' => $p, 'showColl' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/products.blade.php ENDPATH**/ ?>