<?php $theme = $d['theme'] ?? 'paper'; ?>
<section class="section <?php echo e($theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '')); ?>">
    <div class="wrap statement-wrap">
        <div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <div>
            <p class="statement" data-statement><?php echo acc($d['text'] ?? ''); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['cta_label'])): ?><p style="margin-top:3rem"><a class="link-arrow" href="<?php echo e(href($d['cta_url'] ?? '')); ?>"><?php echo e($d['cta_label']); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/statement.blade.php ENDPATH**/ ?>