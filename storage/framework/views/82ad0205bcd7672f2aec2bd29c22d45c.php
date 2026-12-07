<?php $theme = $d['theme'] ?? 'paper'; ?>
<section class="section section--tight <?php echo e($theme === 'dark' ? 'section--dark' : ($theme === 'cream' ? 'section--cream' : '')); ?>">
    <div class="wrap grid-12">
        <div style="grid-column: span 4" class="detail-aside-col">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['heading'])): ?><h2 class="h3" style="margin-top:1rem;color:var(--deep)" data-split><?php echo acc($d['heading']); ?></h2><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="prose" style="grid-column: 6 / span 7" data-reveal><?php echo $d['body'] ?? ''; ?></div>
    </div>
</section>
<style>@media (max-width:860px){.detail-aside-col,.detail-aside-col+.prose{grid-column:1/-1!important}}</style>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/text.blade.php ENDPATH**/ ?>