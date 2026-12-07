<?php
    $dot = ['good' => '#16a34a', 'ok' => '#f59e0b', 'bad' => '#dc2626', 'na' => '#9ca3af'];
    $rate = fn ($s) => \App\Support\Seo\SeoAnalyzer::rating($s);
    $order = ['bad' => 0, 'ok' => 1, 'good' => 2, 'na' => 3];
    $seoChecks = collect($res['seo'])->sortBy(fn ($c) => $order[$c['status']]);
    $readChecks = collect($res['readability'])->sortBy(fn ($c) => $order[$c['status']]);
?>
<div style="display:grid;gap:14px;font-size:13px;line-height:1.45">
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['SEO' => $res['seo_score'], 'Readability' => $res['readability_score']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="flex:1;min-width:130px;border:1px solid rgba(0,0,0,.08);border-radius:10px;padding:10px 12px;display:flex;align-items:center;gap:10px">
                <span style="width:34px;height:34px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:700;font-size:12px;background:<?php echo e($dot[$rate($score)]); ?>"><?php echo e($score); ?></span>
                <span><b><?php echo e($label); ?></b><br><span style="opacity:.6"><?php echo e(['good' => 'Good', 'ok' => 'OK', 'bad' => 'Needs work'][$rate($score)]); ?></span></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div style="opacity:.6;font-size:11px;text-transform:uppercase;letter-spacing:.08em">Analysing: <?php echo e($locale === 'id' ? 'Bahasa Indonesia' : 'English'); ?> (switch language at the top to analyse the other)</div>

    <div style="border:1px solid rgba(0,0,0,.08);border-radius:10px;padding:12px;background:#fff">
        <div style="font-size:11px;opacity:.55;margin-bottom:6px">Google preview</div>
        <div style="font-family:arial,sans-serif">
            <div style="font-size:12px;color:#202124;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo e(preg_replace('#^https?://#', '', $url)); ?></div>
            <div style="font-size:18px;color:#1a0dab;line-height:1.3;margin:2px 0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo e(\Illuminate\Support\Str::limit($title ?: 'Untitled', 62)); ?></div>
            <div style="font-size:13px;color:#4d5156"><?php echo e(\Illuminate\Support\Str::limit($desc, 158)); ?></div>
        </div>
    </div>

    <details open style="border:1px solid rgba(0,0,0,.08);border-radius:10px;padding:10px 12px">
        <summary style="cursor:pointer;font-weight:600">SEO analysis</summary>
        <ul style="list-style:none;padding:0;margin:8px 0 0;display:grid;gap:6px">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $seoChecks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li style="display:flex;gap:8px"><span style="flex:0 0 10px;height:10px;margin-top:4px;border-radius:50%;background:<?php echo e($dot[$c['status']]); ?>"></span><span><?php echo e($c['text']); ?></span></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </details>
    <details style="border:1px solid rgba(0,0,0,.08);border-radius:10px;padding:10px 12px">
        <summary style="cursor:pointer;font-weight:600">Readability analysis</summary>
        <ul style="list-style:none;padding:0;margin:8px 0 0;display:grid;gap:6px">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $readChecks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li style="display:flex;gap:8px"><span style="flex:0 0 10px;height:10px;margin-top:4px;border-radius:50%;background:<?php echo e($dot[$c['status']]); ?>"></span><span><?php echo e($c['text']); ?></span></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </details>
</div>
<?php /**PATH /home/claude/viroliving-website/resources/views/filament/seo-analysis.blade.php ENDPATH**/ ?>