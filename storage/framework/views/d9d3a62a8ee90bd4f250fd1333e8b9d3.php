<section class="section <?php echo e(($d['theme'] ?? '') === 'dark' ? 'section--dark' : 'section--cream'); ?>">
    <div class="wrap">
        <blockquote class="quote" style="margin:0" data-statement>“<?php echo e($d['quote'] ?? ''); ?>”</blockquote>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['author'])): ?><p class="quote-by"><?php echo e($d['author']); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['role'])): ?> · <?php echo e($d['role']); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/quote.blade.php ENDPATH**/ ?>