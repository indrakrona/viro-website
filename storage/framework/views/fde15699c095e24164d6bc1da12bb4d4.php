<?php $items = $d['items'] ?? []; $n = count($items) % 3 === 0 ? 3 : min(4, max(1, count($items))); ?>
<section class="section <?php echo e(($d['theme'] ?? '') === 'cream' ? 'section--cream' : ''); ?>">
    <div class="wrap">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['heading'])): ?><h2 class="h2" style="margin:1rem 0 clamp(40px,5vw,72px);color:var(--deep);max-width:18ch" data-split><?php echo acc($d['heading']); ?></h2><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="pillars pillars--grid" style="--n: <?php echo e($n); ?>" data-stagger>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="pillar"><span class="pillar__n"><?php echo e(['i', 'ii', 'iii', 'iv', 'v', 'vi', 'vii', 'viii', 'ix'][$k] ?? $k + 1); ?></span><h3><?php echo e($pl['title'] ?? ''); ?></h3><p><?php echo e($pl['text'] ?? ''); ?></p></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/pillars.blade.php ENDPATH**/ ?>