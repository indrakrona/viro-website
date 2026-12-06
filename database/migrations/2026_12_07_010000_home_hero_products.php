<?php

use App\Models\Page;
use App\Support\RemoteAsset;
use Illuminate\Database\Migrations\Migration;

/**
 * Home hero: swap the resort aerial for a product-led shot (ViroSurface woven pavilions, from viroworld.com).
 * The viroworld.com slider photos are also added to Media → Library → "Viro World" as alternatives.
 */
return new class extends Migration
{
    public function up(): void
    {
        $home = Page::where('slug', 'home')->first();
        if (! $home) {
            return; // fresh install: the seeder runs next and this migration has no page to change
        }
        $slides = [
            2 => ['ViroSurface woven pavilions', 'Paviliun anyaman ViroSurface'],
            1 => ['ViroThatch overwater villas', 'Vila di atas air dengan ViroThatch'],
            8 => ['Woven ceilings and lighting, restaurant interior', 'Plafon dan lampu anyaman, interior restoran'],
            4 => ['ViroSurface woven column and canopy', 'Kolom dan kanopi anyaman ViroSurface'],
            3 => ['ViroSurface façade', 'Fasad ViroSurface'],
            5 => ['Woven columns, interior', 'Kolom anyaman, interior'],
            6 => ['Woven ceiling panels, ballroom', 'Panel plafon anyaman, ballroom'],
            7 => ['Woven dome façade', 'Fasad kubah anyaman'],
        ];
        $hero = null;
        foreach ($slides as $n => [$en, $id]) {
            try {
                $a = RemoteAsset::import("https://www.viroworld.com/wp-content/uploads/2026/04/slider-home-{$n}_converted.avif", 'Viro World', $en, ['en' => $en, 'id' => $id], 'viroworld.com');
                if ($n === 2) {
                    $hero = $a;
                }
            } catch (\Throwable $e) {
                logger()->warning("Hero import {$n} failed: ".$e->getMessage());
            }
        }
        if (! $hero) {
            return;
        }
        foreach (['en', 'id'] as $l) {
            $blocks = $home->getTranslation('blocks', $l, false) ?: [];
            foreach ($blocks as &$b) {
                if (($b['type'] ?? null) === 'hero') {
                    $b['data']['image'] = $hero->id;
                    $b['data']['image_alt'] = $l === 'id' ? 'Paviliun anyaman ViroSurface' : 'ViroSurface woven pavilions';
                    $b['data']['caption'] = $l === 'id' ? 'ViroSurface — paviliun anyaman' : 'ViroSurface — woven pavilions';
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
