<?php
    $locale = app()->getLocale();
    $path = trim(request()->path(), '/');
    $basePath = preg_replace('#^id(/|$)#', '', $path);
    $alternates = $seo->alternates ?: collect(config('viro.locales'))->mapWithKeys(fn ($c, $l) => [$l => localized_url($basePath, $l)])->all();
    $title = $seo->resolvedTitle();
    $desc = $seo->resolvedDescription();
    $img = $seo->resolvedImage();
    $canonical = $seo->resolvedCanonical();
    $ogTitle = $seo->model?->seo?->og_title ?: $title;
    $ogDesc = $seo->model?->seo?->og_description ?: $desc;
?>
<title><?php echo e($title); ?></title>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($desc): ?><meta name="description" content="<?php echo e($desc); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta name="robots" content="<?php echo e($seo->robots()); ?>">
<link rel="canonical" href="<?php echo e($canonical); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $alternates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $href): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<link rel="alternate" hreflang="<?php echo e(config("viro.locales.$l.hreflang", $l)); ?>" href="<?php echo e($href); ?>">
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<link rel="alternate" hreflang="x-default" href="<?php echo e($alternates['en'] ?? url('/')); ?>">
<meta property="og:site_name" content="<?php echo e($seo->siteName()); ?>">
<meta property="og:type" content="<?php echo e(in_array($seo->type, ['article']) ? 'article' : 'website'); ?>">
<meta property="og:title" content="<?php echo e($ogTitle); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ogDesc): ?><meta property="og:description" content="<?php echo e($ogDesc); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:locale" content="<?php echo e(config("viro.locales.$locale.og")); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('viro.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l !== $locale): ?><meta property="og:locale:alternate" content="<?php echo e($c['og']); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($img): ?><meta property="og:image" content="<?php echo e($img); ?>"><meta property="og:image:alt" content="<?php echo e($ogTitle); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seo->model instanceof \App\Models\Post && $seo->model->published_at): ?><meta property="article:published_time" content="<?php echo e($seo->model->published_at->toIso8601String()); ?>"><meta property="article:modified_time" content="<?php echo e($seo->model->updated_at->toIso8601String()); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($ogTitle); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ogDesc): ?><meta name="twitter:description" content="<?php echo e($ogDesc); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($img): ?><meta name="twitter:image" content="<?php echo e($img); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tw = setting('twitter_handle')): ?><meta name="twitter:site" content="<?php echo e($tw); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($v = setting('google_site_verification')): ?><meta name="google-site-verification" content="<?php echo e($v); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($v = setting('bing_site_verification')): ?><meta name="msvalidate.01" content="<?php echo e($v); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<script type="application/ld+json"><?php echo json_encode($seo->graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
<?php /**PATH /home/claude/viroliving-website/resources/views/partials/seo-head.blade.php ENDPATH**/ ?>