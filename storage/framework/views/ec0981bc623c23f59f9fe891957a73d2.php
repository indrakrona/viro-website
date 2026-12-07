<?php $theme = $d['theme'] ?? 'paper'; $img = asset_url($d['image'] ?? null, 'hero') ?: ph_img('living'); ?>
<section class="section <?php echo e($theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '')); ?>">
    <div class="wrap split <?php echo e(! empty($d['reverse']) ? 'split--rev' : ''); ?>">
        <figure class="split__media reveal-img" style="margin:0"><img src="<?php echo e($img); ?>" alt="<?php echo e($d['image_alt'] ?? strip_tags($d['heading'] ?? '')); ?>" loading="lazy" data-parallax="10"></figure>
        <div class="split__body">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['heading'])): ?><h2 class="h2" data-split><?php echo acc($d['heading']); ?></h2><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="prose" data-reveal><?php echo $d['body'] ?? ''; ?></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['cta_label'])): ?><a class="btn <?php echo e($theme === 'dark' ? 'btn--light' : ''); ?>" href="<?php echo e(href($d['cta_url'] ?? '')); ?>" data-reveal><?php echo e($d['cta_label']); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/image_text.blade.php ENDPATH**/ ?>