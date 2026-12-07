<?php
    $faqs = \App\Models\Faq::active()->when(! empty($d['group']), fn ($q) => $q->where('group', $d['group']))->get();
    $seo->addFaqs($faqs);
?>
<section class="section <?php echo e(($d['theme'] ?? '') === 'dark' ? 'section--dark' : ''); ?>">
    <div class="wrap grid-12">
        <div style="grid-column:span 4">
            <p class="eyebrow"><?php echo e($d['eyebrow'] ?? 'FAQ'); ?></p>
            <h2 class="h2" style="margin-top:1rem;color:inherit" data-split><?php echo acc($d['heading'] ?? __('site.faq')); ?></h2>
        </div>
        <div class="faq" style="grid-column:6/span 7">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <details <?php if($loop->first): ?> open <?php endif; ?>><summary><?php echo e($f->question); ?><i></i></summary><div class="faq__a prose"><?php echo $f->answer; ?></div></details>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/faq.blade.php ENDPATH**/ ?>