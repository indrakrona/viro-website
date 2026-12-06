<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Pulls product and banner photos from viroliving.com into the Media Library (folder "ViroLiving")
 * and uses them for the ViroLiving brand page and collection products.
 */
class ImportViroLiving extends Command
{
    protected $signature = 'viro:import-viroliving {--if-empty : Skip when ViroLiving images were already imported} {--limit=40}';
    protected $description = 'Import photos from viroliving.com into the media library';

    public function handle(): int
    {
        if ($this->option('if-empty') && Asset::where('folder', 'ViroLiving')->exists()) {
            $this->info('ViroLiving images already imported.');
            return self::SUCCESS;
        }
        $urls = [];
        foreach (['https://viroliving.com/', 'https://viroliving.com/collection-gallery', 'https://viroliving.com/about-us'] as $page) {
            try {
                $html = Http::timeout(20)->withHeaders(['User-Agent' => 'Mozilla/5.0 (ViroSite importer)'])->get($page)->body();
            } catch (\Throwable $e) {
                $this->warn("Could not load {$page}: {$e->getMessage()}");
                continue;
            }
            $html = str_replace(['\\/', '/', '&amp;'], ['/', '/', '&'], $html);
            preg_match_all('#(?:https?:)?//img1\.wsimg\.com/isteam/ip/[0-9a-f\-]+/[^"\'\s\)\\\\<>]+?\.(?:jpe?g|png|webp)#i', $html, $m);
            foreach ($m[0] as $u) {
                $u = 'https:'.preg_replace('#^https?:#', '', $u);
                $u = preg_replace('#/:/.*$#', '', $u);
                $urls[$u] = true;
            }
        }
        $urls = array_slice(array_keys($urls), 0, (int) $this->option('limit'));
        $this->info(count($urls).' image URLs found.');

        $ids = [];
        foreach ($urls as $i => $u) {
            try {
                $res = Http::timeout(40)->get($u);
                if (! $res->ok() || strlen($res->body()) < 25000) {
                    continue; // skip icons, logos and failed downloads
                }
                $size = @getimagesizefromstring($res->body());
                if (! $size || $size[0] < 500) {
                    continue;
                }
                $name = urldecode(pathinfo(parse_url($u, PHP_URL_PATH), PATHINFO_FILENAME));
                $a = Asset::create([
                    'title' => 'ViroLiving — '.trim(preg_replace('/[_\-]+/', ' ', $name)),
                    'folder' => 'ViroLiving',
                    'alt' => ['en' => 'ViroLiving handwoven product made from Viro synthetic fibre', 'id' => 'Produk anyaman tangan ViroLiving dari serat sintetis Viro'],
                    'caption' => ['en' => 'ViroLiving, handcrafted from Viro synthetic fibre', 'id' => 'ViroLiving, kriya dari serat sintetis Viro'],
                    'credit' => 'viroliving.com',
                    'tags' => ['ViroLiving', 'source:viroliving.com'],
                ]);
                $a->addMediaFromString($res->body())->usingFileName(substr(preg_replace('/[^a-z0-9]+/i', '-', $name), 0, 60).'.'.(image_type_to_extension($size[2], false) ?: 'jpg'))->toMediaCollection('file');
                $ids[] = ['asset' => $a, 'w' => $size[0], 'h' => $size[1]];
                $this->line("  + {$name} ({$size[0]}×{$size[1]})");
            } catch (\Throwable $e) {
                $this->warn("  ! {$u}: {$e->getMessage()}");
            }
        }
        if (! $ids) {
            $this->warn('No images imported.');
            return self::SUCCESS;
        }

        // Brand cover = widest landscape photo; gallery = the rest; collections get one each
        $brand = Brand::where('slug', 'viroliving')->first();
        $landscape = collect($ids)->sortByDesc(fn ($x) => $x['w'] / max(1, $x['h']) * min($x['w'], 2400))->values();
        if ($brand) {
            $cover = $landscape->first()['asset'];
            $brand->clearMediaCollection('cover');
            $brand->addMedia($cover->getFirstMedia('file')->getPath())->preservingOriginal()->toMediaCollection('cover');
            $brand->clearMediaCollection('gallery');
            foreach ($landscape->slice(1, 12) as $x) {
                $brand->addMedia($x['asset']->getFirstMedia('file')->getPath())->preservingOriginal()->toMediaCollection('gallery');
            }
        }
        $products = Product::whereIn('slug', ['viroliving-storage', 'viroliving-tableware', 'viroliving-fashion'])->orderBy('sort')->get();
        $pool = collect($ids)->reverse()->values();
        foreach ($products as $k => $p) {
            if ($x = $pool[$k] ?? null) {
                $p->clearMediaCollection('cover');
                $p->addMedia($x['asset']->getFirstMedia('file')->getPath())->preservingOriginal()->toMediaCollection('cover');
            }
        }
        $this->info(count($ids).' images imported into Media → Library → ViroLiving.');
        return self::SUCCESS;
    }
}
