<?php $assets = \App\Models\Asset::with('media')->whereIn('id', (array) ($d['images'] ?? []))->get()->sortBy(fn ($a) => array_search($a->id, (array) $d['images'])); $g = 'g'.$i; ?>
<section class="section section--tight">
    <div class="wrap">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['heading'])): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($d['eyebrow'])): ?><p class="eyebrow"><?php echo e($d['eyebrow']); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <h2 class="h2" style="margin:1rem 0 clamp(32px,4vw,64px);color:var(--deep)" data-split><?php echo acc($d['heading']); ?></h2>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="masonry">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <figure data-reveal><a href="<?php echo e($a->url('hero')); ?>" data-lightbox="<?php echo e($g); ?>" data-caption="<?php echo e($a->caption); ?>" data-cursor="+"><img src="<?php echo e($a->url('card')); ?>" alt="<?php echo e($a->alt ?: $a->title); ?>" loading="lazy"></a><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->caption): ?><figcaption><?php echo e($a->caption); ?></figcaption><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/blocks/gallery.blade.php ENDPATH**/ ?>