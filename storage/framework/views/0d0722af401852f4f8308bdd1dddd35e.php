<section class="hscroll" style="background:var(--deep)">
    <div class="wrap hscroll__head">
        <div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h2 class="h2" style="margin-top:1rem;max-width:16ch" data-split><?php echo acc($d['heading'] ?? ''); ?></h2>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['text'])): ?><p class="lead" style="max-width:34ch"><?php echo e($d['text']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div class="hscroll__track">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $d['panels'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="hcard">
                <div class="hcard__img"><img src="<?php echo e(asset_url($p['image'] ?? null, 'hero') ?: ph_img()); ?>" alt="<?php echo e($p['title'] ?? ''); ?>" loading="lazy"></div>
                <div class="hcard__meta"><div><b><?php echo e($p['title'] ?? ''); ?></b><span><?php echo e($p['text'] ?? ''); ?></span></div><span class="hcard__idx"><?php echo e(str_pad($k + 1, 2, '0', STR_PAD_LEFT)); ?></span></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div class="hscroll__progress"><b></b></div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/horizontal.blade.php ENDPATH**/ ?>