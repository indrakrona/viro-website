<?php $__env->startSection('content'); ?>
<?php
    $locale = app()->getLocale();
    $imgs = $product->images() ?: [['url' => ph_img(), 'card' => ph_img(), 'thumb' => ph_img(), 'alt' => $product->name]];
    $colours = $product->colourOptions();
    $wa = preg_replace('/\D/', '', (string) setting('whatsapp', '628118127462'));
    $waText = urlencode(__('shop.wa_product', ['name' => $product->name, 'url' => $product->url()]));
    $details = $product->details ?: [];
    $low = $product->track_stock && $product->stock > 0 && $product->stock <= 5;
?>
<div class="wrap pdp">
    <div class="gallery" data-gallery>
        <div class="gallery__thumbs" role="tablist" aria-label="<?php echo e($product->name); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $imgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $im): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" data-src="<?php echo e($im['url']); ?>" data-alt="<?php echo e($im['alt']); ?>" aria-current="<?php echo e($k === 0 ? 'true' : 'false'); ?>" aria-label="<?php echo e($k + 1); ?> / <?php echo e(count($imgs)); ?>"><img src="<?php echo e($im['thumb']); ?>" alt="" loading="lazy"></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <figure class="gallery__main" data-lightbox style="margin:0">
            <img src="<?php echo e($imgs[0]['url']); ?>" alt="<?php echo e($imgs[0]['alt']); ?>" fetchpriority="high" width="900" height="900">
            <span class="gallery__hint">⤢ <?php echo e($locale === 'id' ? 'Perbesar anyaman' : 'Zoom into the weave'); ?></span>
        </figure>
    </div>

    <div class="buy">
        <?php echo $__env->make('partials.crumbs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->collection): ?><a class="eyebrow" href="<?php echo e($product->collection->url()); ?>"><?php echo e($product->collection->name); ?></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <h1 data-split><?php echo e($product->name); ?></h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->tagline): ?><p class="buy__tag"><?php echo e($product->tagline); ?></p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="buy__price" data-price><?php echo e(rupiah($product->price)); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->onSale()): ?><s><?php echo e(rupiah($product->compare_at_price)); ?></s><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
        <p class="buy__note"><?php echo e($locale === 'id' ? 'Harga sudah termasuk PPN · ongkir dihitung saat checkout' : 'Price includes VAT · delivery calculated at checkout'); ?></p>

        <form action="<?php echo e(route('cart.add')); ?>" method="post" data-add-form>
            <?php echo csrf_field(); ?>
            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($colours): ?>
                <div class="opt">
                    <div class="opt__label"><?php echo e(__('shop.colour')); ?>:<b data-colour-label><?php echo e($colours[0]['name']); ?></b></div>
                    <div class="swatch-radio">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $colours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="radio" name="colour" id="c<?php echo e($k); ?>" value="<?php echo e($c['name']); ?>" <?php if($k === 0): echo 'checked'; endif; ?>><label for="c<?php echo e($k); ?>" style="background:<?php echo e($c['hex']); ?>" title="<?php echo e($c['name']); ?>"><span class="sr-only"><?php echo e($c['name']); ?></span></label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="buy__row">
                <div class="qty" data-qty><button type="button" data-step="-1" aria-label="−">−</button><input type="number" name="qty" value="1" min="1" max="99" aria-label="<?php echo e(__('shop.quantity')); ?>"><button type="button" data-step="1" aria-label="+">+</button></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->inStock()): ?>
                    <button class="btn" type="submit"><?php echo e(__('shop.add')); ?> · <span data-line-total><?php echo e(rupiah($product->price)); ?></span></button>
                <?php else: ?>
                    <button class="btn" type="button" disabled style="opacity:.5"><?php echo e(__('shop.sold_out')); ?></button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </form>
        <a class="wa-btn" href="https://wa.me/<?php echo e($wa); ?>?text=<?php echo e($waText); ?>" target="_blank" rel="noopener"><?php echo $__env->make('partials.icon', ['name' => 'whatsapp'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e(__('shop.ask_wa')); ?></a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $product->inStock()): ?>
            <p class="stock stock--out"><?php echo e(__('shop.out_of_stock')); ?></p>
        <?php elseif($low): ?>
            <p class="stock"><?php echo e(__('shop.low_stock', ['n' => $product->stock])); ?> · <?php echo e(__('shop.perk_ship')); ?></p>
        <?php else: ?>
            <p class="stock"><?php echo e(__('shop.in_stock')); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="perks">
            <div><b><?php echo e(__('shop.perk_ship')); ?></b><?php echo e(__('shop.perk_ship_t')); ?></div>
            <div><b><?php echo e(__('shop.perk_world')); ?></b><?php echo e(__('shop.perk_world_t')); ?></div>
            <div><b><?php echo e(__('shop.perk_returns')); ?></b><?php echo e(__('shop.perk_returns_t')); ?></div>
            <div><b><?php echo e(__('shop.perk_store')); ?></b><?php echo e(__('shop.perk_store_t')); ?></div>
        </div>

        <div class="acc-list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
                <details open><summary><?php echo e(__('shop.details')); ?></summary><div class="prose"><?php echo $product->description; ?></div></details>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <details <?php if(! $product->description): ?> open <?php endif; ?>><summary><?php echo e(__('shop.made_by_hand')); ?></summary>
                <div class="prose"><p><?php echo e(__('shop.handmade_text')); ?></p><p><strong><?php echo e(__('shop.material')); ?>:</strong> <?php echo e(__('shop.material_text')); ?></p></div>
            </details>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details || $product->sku): ?>
                <details><summary><?php echo e($locale === 'id' ? 'Spesifikasi' : 'Specifications'); ?></summary>
                    <table class="spec-table">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($row['label'])): ?><tr><th><?php echo e($row['label']); ?></th><td><?php echo e($row['value'] ?? ''); ?></td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->sku): ?><tr><th>SKU</th><td><?php echo e($product->sku); ?></td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </table>
                </details>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <details><summary><?php echo e(__('shop.care')); ?></summary><div class="prose"><p><?php echo e($product->care ?: __('shop.care_default')); ?></p></div></details>
            <details><summary><?php echo e(__('shop.shipping_returns')); ?></summary><div class="prose"><p><?php echo e($locale === 'id'
                ? 'Pesanan dikemas dalam 1–2 hari kerja. Gratis ongkir di Indonesia untuk belanja di atas '.rupiah(\App\Support\Shop\Shipping::freeThreshold()).'. Pengiriman internasional tersedia; ongkos dihitung saat checkout. Retur dalam 14 hari untuk produk yang belum dipakai di Indonesia.'
                : 'Orders are packed within 1–2 working days. Free delivery in Indonesia over '.rupiah(\App\Support\Shop\Shipping::freeThreshold()).'. International delivery is available and calculated at checkout. Unused pieces can be returned within 14 days in Indonesia.'); ?></p></div></details>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->summary): ?>
            <div class="glance" style="margin-top:1.6rem;background:var(--olive-soft)"><h2><?php echo e(__('site.at_a_glance')); ?></h2><p><?php echo e($product->summary); ?></p></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<div class="buybar" data-buybar>
    <span class="buybar__p"><?php echo e(rupiah($product->price)); ?></span>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->inStock()): ?><button class="btn" type="button" data-buybar-add><?php echo e(__('shop.add')); ?></button><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($related->isNotEmpty()): ?>
<section class="section">
    <div class="wrap">
        <div class="grid-12" style="margin-bottom:clamp(32px,4vw,56px);align-items:end">
            <div style="grid-column:span 8">
                <p class="eyebrow"><?php echo e($product->collection ? __('shop.from_collection', ['name' => $product->collection->name]) : __('shop.related')); ?></p>
                <h2 class="h2" style="margin-top:1rem;color:var(--deeper)" data-split><?php echo acc(__('shop.related')); ?></h2>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->collection): ?><div style="grid-column:10/span 3;justify-self:end"><a class="link-arrow" href="<?php echo e($product->collection->url()); ?>"><?php echo e(__('shop.shop_all')); ?> <?php echo $__env->make('partials.icon', ['name' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="prod-grid" data-stagger><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.product-card', ['p' => $p], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php echo $__env->make('site.shop.partials.trust', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/product.blade.php ENDPATH**/ ?>