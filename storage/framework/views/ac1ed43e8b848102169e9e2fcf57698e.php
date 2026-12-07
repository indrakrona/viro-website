<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($seo->breadcrumbs)): ?>
<nav aria-label="Breadcrumb"><ol class="crumbs">
    <li><a href="<?php echo e(localized_url('')); ?>"><?php echo e(__('site.home')); ?></a></li>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $seo->breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $loop->last): ?><a href="<?php echo e($url); ?>"><?php echo e(plain($name)); ?></a><?php else: ?><span aria-current="page"><?php echo e(plain($name)); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</ol></nav>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /home/claude/viroliving-website/resources/views/partials/crumbs.blade.php ENDPATH**/ ?>