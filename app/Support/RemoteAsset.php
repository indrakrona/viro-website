<?php

namespace App\Support;

use App\Models\Asset;
use Illuminate\Support\Facades\Http;

/** Downloads an image into the Media Library (AVIF/WebP are converted to JPEG so every conversion works). */
class RemoteAsset
{
    public static function import(string $url, string $folder, string $title, array $alt = [], ?string $credit = null): ?Asset
    {
        if ($existing = Asset::where('folder', $folder)->whereJsonContains('tags', 'src:'.md5($url))->first()) {
            return $existing;
        }
        $res = Http::timeout(60)->withHeaders(['User-Agent' => 'Mozilla/5.0 (ViroSite importer)'])->get($url);
        if (! $res->ok()) {
            return null;
        }
        $bytes = $res->body();
        $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (in_array($ext, ['avif', 'webp'], true)) {
            $img = $ext === 'avif' && function_exists('imagecreatefromavif')
                ? @imagecreatefromavif('data://image/avif;base64,'.base64_encode($bytes))
                : @imagecreatefromstring($bytes);
            if (! $img && class_exists(\Imagick::class)) {
                try {
                    $im = new \Imagick;
                    $im->readImageBlob($bytes);
                    $im->setImageFormat('jpeg');
                    $bytes = $im->getImagesBlob();
                    $ext = 'jpg';
                } catch (\Throwable) {
                }
            } elseif ($img) {
                ob_start();
                imagejpeg($img, null, 90);
                $bytes = ob_get_clean();
                imagedestroy($img);
                $ext = 'jpg';
            }
        }
        $a = Asset::create([
            'title' => $title,
            'folder' => $folder,
            'alt' => $alt ?: ['en' => $title, 'id' => $title],
            'caption' => $alt ?: null,
            'credit' => $credit,
            'tags' => [$folder, 'src:'.md5($url)],
        ]);
        $name = substr(preg_replace('/[^a-z0-9]+/i', '-', pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME)), 0, 60).'.'.($ext ?: 'jpg');
        $a->addMediaFromString($bytes)->usingFileName($name)->toMediaCollection('file');
        return $a;
    }
}
