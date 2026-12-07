<?php
    $locale = app()->getLocale();
    $basePath = preg_replace('#^id(/|$)#', '', trim(request()->path(), '/'));
    $headerMenu = \App\Models\Menu::at('header');
    $cartCount = app(\App\Support\Shop\Cart::class)->count();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
?>
<!DOCTYPE html>
<html lang="<?php echo e($locale); ?>" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<meta name="theme-color" content="#2f4232">
<?php echo $__env->make('partials.seo-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<link rel="icon" href="<?php echo e(asset('favicon.svg')); ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
<link rel="alternate" type="text/plain" title="LLMs" href="<?php echo e(url('llms.txt')); ?>">
<?php echo app('Illuminate\Foundation\Vite')(['resources/css/site.css', 'resources/css/shop.css', 'resources/js/site.js', 'resources/js/shop.js']); ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ga = setting('ga4_id')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($ga); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?php echo e($ga); ?>');</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php echo setting('head_scripts'); ?>

</head>
<body class="theme-viroliving" data-hero="<?php echo e(($hero ?? false) ? 1 : 0); ?>" data-cart-url="<?php echo e(localized_url('cart')); ?>" data-locale="<?php echo e($locale); ?>">
<a class="skip" href="#main"><?php echo e(__('site.skip')); ?></a>

<div class="preloader" aria-hidden="true">
    <div class="preloader__weave"></div>
    <img class="preloader__mark" src="<?php echo e(asset('brand/viroliving-logo-reversed.svg')); ?>" alt="">
</div>

<div class="announce" role="note">
    <span><?php echo __('shop.announce_free', ['amount' => rupiah(\App\Support\Shop\Shipping::freeThreshold())]); ?></span>
    <span><?php echo __('shop.announce_world'); ?></span>
    <span><?php echo e(__('shop.announce_pay')); ?></span>
</div>

<header class="site-header <?php echo e(($hero ?? false) ? 'is-hero' : ''); ?>">
    <div class="wrap">
        <a href="<?php echo e(localized_url('')); ?>" class="logo" aria-label="ViroLiving — <?php echo e(__('site.home')); ?>"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
        <nav class="nav-main" aria-label="Main">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $headerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $href = href($item['url'] ?? ''); ?>
                <a href="<?php echo e($href); ?>" <?php if(url()->current() === $href): ?> aria-current="page" <?php endif; ?>><?php echo e(tr($item['label'] ?? '')); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <a class="is-shop" href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.shop_all')); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navCollections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($c->url()); ?>" <?php if(url()->current() === $c->url()): ?> aria-current="page" <?php endif; ?>><?php echo e($c->name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(localized_url('our-craft')); ?>"><?php echo e(__('shop.our_craft')); ?></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>
        <div class="header-tools">
            <nav class="lang-switch" aria-label="<?php echo e(__('site.language')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('viro.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(localized_url($basePath, $l)); ?>" hreflang="<?php echo e($l); ?>" lang="<?php echo e($l); ?>" aria-current="<?php echo e($l === $locale ? 'true' : 'false'); ?>" title="<?php echo e($c['native']); ?>"><?php echo e(strtoupper($l)); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>
            <button class="icon-btn" data-search-open aria-label="<?php echo e(__('site.search')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
            <a class="icon-btn cart-btn" href="<?php echo e(localized_url('cart')); ?>" data-cart-open aria-label="<?php echo e(__('shop.bag')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'bag'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span class="cart-btn__n" data-cart-count data-n="<?php echo e($cartCount); ?>"><?php echo e($cartCount ?: ''); ?></span></a>
            <button class="burger" data-menu-toggle aria-expanded="false" aria-controls="site-menu"><span class="burger__lines"></span><span class="burger__label"><?php echo e(__('site.menu')); ?></span></button>
        </div>
    </div>
</header>

<div class="menu" id="site-menu" aria-hidden="true">
    <div class="wrap menu__grid">
        <ul class="menu__primary">
            <li><a href="<?php echo e(localized_url('shop')); ?>"><?php echo e(__('shop.shop_all')); ?> <small>01</small></a></li>
            <li><a href="<?php echo e(localized_url('our-craft')); ?>"><?php echo e(__('shop.our_craft')); ?> <small>02</small></a></li>
            <li><a href="<?php echo e(localized_url('journal')); ?>"><?php echo e(__('site.journal')); ?> <small>03</small></a></li>
            <li><a href="<?php echo e(localized_url('showroom')); ?>"><?php echo e(__('shop.showroom')); ?> <small>04</small></a></li>
            <li><a href="<?php echo e(localized_url('contact')); ?>"><?php echo e(__('site.contact')); ?> <small>05</small></a></li>
        </ul>
        <div>
            <p class="eyebrow" style="color:#C7D89A;margin-bottom:1.2rem"><?php echo e(__('shop.collections')); ?></p>
            <div class="menu__brands">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navCollections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="menu-coll" href="<?php echo e($c->url()); ?>"><img src="<?php echo e($c->img('cover', 'card') ?: ph_img()); ?>" alt="" loading="lazy"><span><?php echo e($c->name); ?></span></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="wrap menu__foot">
        <span><?php echo e(tsetting('tagline', 'Handcrafted for tropical homes.')); ?></span>
        <nav class="lang-switch" aria-label="<?php echo e(__('site.language')); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('viro.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(localized_url($basePath, $l)); ?>" hreflang="<?php echo e($l); ?>" aria-current="<?php echo e($l === $locale ? 'true' : 'false'); ?>"><?php echo e($c['native']); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></nav>
        <span><a href="https://wa.me/<?php echo e($wa); ?>" target="_blank" rel="noopener">WhatsApp +<?php echo e($wa); ?></a></span>
    </div>
</div>

<div class="search-ov" role="dialog" aria-modal="true" aria-label="<?php echo e(__('site.search')); ?>" data-endpoint="<?php echo e(localized_url('search')); ?>" data-none="<?php echo e(__('site.search_none')); ?>">
    <div class="search-ov__panel">
        <form action="<?php echo e(localized_url('search')); ?>" class="wrap" style="padding:0">
            <label class="sr-only" for="q-ov"><?php echo e(__('site.search')); ?></label>
            <input id="q-ov" name="q" type="search" placeholder="<?php echo e(__('shop.search_placeholder')); ?>" autocomplete="off">
        </form>
        <div class="search-ov__results"></div>
    </div>
</div>

<main id="main">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<aside class="drawer" id="cart-drawer" aria-hidden="true" aria-label="<?php echo e(__('shop.bag')); ?>">
    <div class="drawer__shade" data-cart-close></div>
    <div class="drawer__panel" role="dialog" aria-modal="true">
        <div class="drawer__head"><h2><?php echo e(__('shop.your_bag')); ?></h2><button class="icon-btn" data-cart-close aria-label="<?php echo e(__('site.close')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'close'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></div>
        <div class="drawer__body" data-cart-body></div>
        <div class="drawer__foot" data-cart-foot></div>
    </div>
</aside>
<div class="toast" role="status" aria-live="polite"></div>

<div class="cursor" aria-hidden="true"></div>
<div class="lightbox" role="dialog" aria-modal="true" aria-label="Gallery">
    <img src="" alt="">
    <p class="lightbox__cap"></p>
    <button class="lb-close" aria-label="<?php echo e(__('site.close')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'close'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    <button class="lb-prev" aria-label="<?php echo e(__('site.prev')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'left'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    <button class="lb-next" aria-label="<?php echo e(__('site.next')); ?>"><?php echo $__env->make('partials.icon', ['name' => 'right'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
</div>
<?php echo setting('body_scripts'); ?>

</body>
</html>
<?php /**PATH /home/claude/viroliving-website/resources/views/layouts/site.blade.php ENDPATH**/ ?>