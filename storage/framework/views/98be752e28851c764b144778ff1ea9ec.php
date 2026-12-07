<section class="section section--tight section--cream">
    <div class="wrap grid-12">
        <div style="grid-column:span 5">
            <p class="eyebrow"><?php echo e($d['eyebrow'] ?? __('site.at_a_glance')); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['heading'])): ?><h2 class="h3" style="margin-top:1rem;color:var(--deep)"><?php echo acc($d['heading']); ?></h2><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['summary'])): ?><p class="lead" style="margin-top:1.4rem"><?php echo e($d['summary']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <dl class="facts" style="grid-column:7/span 6;margin:0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $d['items'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><dt><?php echo e($it['label'] ?? ''); ?></dt><dd><?php echo e($it['value'] ?? ''); ?></dd></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </dl>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/facts.blade.php ENDPATH**/ ?>