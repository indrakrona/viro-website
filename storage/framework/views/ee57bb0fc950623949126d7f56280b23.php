<div class="line" data-line="<?php echo e($l->key); ?>">
    <a class="line__img" href="<?php echo e($l->product->url()); ?>"><img src="<?php echo e($l->product->img('cover', 'thumb') ?: ph_img()); ?>" alt="" loading="lazy"></a>
    <div>
        <a class="line__name" href="<?php echo e($l->product->url()); ?>"><?php echo e($l->product->name); ?></a>
        <div class="line__meta"><?php echo e($l->colour ? $l->colour.' · ' : ''); ?><?php echo e(rupiah($l->price)); ?></div>
        <div class="line__ctl">
            <div class="qty qty--sm"><button type="button" data-line-step="-1" aria-label="−">−</button><input type="number" value="<?php echo e($l->qty); ?>" min="0" max="99" data-line-qty aria-label="<?php echo e(__('shop.quantity')); ?>"><button type="button" data-line-step="1" aria-label="+">+</button></div>
            <button type="button" class="line__rm" data-line-remove><?php echo e(__('shop.remove')); ?></button>
        </div>
    </div>
    <span class="line__total"><?php echo e(rupiah($l->total)); ?></span>
</div>
<?php /**PATH /home/claude/viroliving-website/resources/views/site/shop/partials/line.blade.php ENDPATH**/ ?>