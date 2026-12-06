<?php

use App\Models\Page;
use App\Support\RemoteAsset;
use Illuminate\Database\Migrations\Migration;

/**
 * Home hero: the woven column and canopy (viroworld.com slider-home-4), chosen by the client from three options.
 */
return new class extends Migration
{
    public function up(): void
    {
        $home = Page::where('slug', 'home')->first();
        if (! $home) {
            return;
        }
        try {
            $en = 'ViroSurface woven column and canopy';
            $id = 'Kolom dan kanopi anyaman ViroSurface';
            // Already imported by the previous migration; import() dedupes by source URL.
            $hero = RemoteAsset::import('https://www.viroworld.com/wp-content/uploads/2026/04/slider-home-4_converted.avif', 'Viro World', $en, ['en' => $en, 'id' => $id], 'viroworld.com');
        } catch (\Throwable $e) {
            logger()->warning('Hero import failed: '.$e->getMessage());

            return;
        }
        if (! $hero) {
            return;
        }
        foreach (['en', 'id'] as $l) {
            $blocks = $home->getTranslation('blocks', $l, false) ?: [];
            foreach ($blocks as &$b) {
                if (($b['type'] ?? null) === 'hero') {
                    $b['data']['image'] = $hero->id;
                    $b['data']['image_alt'] = $l === 'id' ? $id : $en;
                    $b['data']['caption'] = $l === 'id' ? 'ViroSurface — kolom & kanopi anyaman' : 'ViroSurface — woven column & canopy';
                    break;
                }
            }
            unset($b);
            $home->setTranslation('blocks', $l, $blocks);
        }
        $home->save();
    }

    public function down(): void {}
};
