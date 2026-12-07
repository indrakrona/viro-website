<?php $__env->startSection('content'); ?>
<section class="page-intro">
    <div class="wrap">
        <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form action="<?php echo e(localized_url('search')); ?>" class="search-ov" style="display:block;position:static;background:none;backdrop-filter:none">
            <label class="sr-only" for="q"><?php echo e(__('site.search')); ?></label>
            <input id="q" name="q" type="search" value="<?php echo e($q); ?>" placeholder="<?php echo e(__('site.search_placeholder')); ?>" autofocus>
        </form>
    </div>
</section>
<section class="section" style="padding-top:0"><div class="wrap">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($q !== ''): ?>
        <p class="eyebrow" style="margin-bottom:2rem"><?php echo e(__('site.search_results', ['q' => $q])); ?> · <?php echo e($results->count()); ?></p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($results->isEmpty()): ?><p class="lead"><?php echo e(__('site.search_none', ['q' => $q])); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="search-ov__results"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="result" href="<?php echo e($r['url']); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($r['img']): ?><img src="<?php echo e($r['img']); ?>" alt=""><?php else: ?><span class="ph"></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><span><small><?php echo e($r['kind']); ?></small><b><?php echo e($r['title']); ?></b></span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/search.blade.php ENDPATH**/ ?>