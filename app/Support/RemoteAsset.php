<?php

namespace App\Support;

use App\Models\Asset;
use Illuminate\Support\Facades\Http;

/** Downloads an image into the Media Library (AVIF/WebP are converted to JPEG so every conversion works). */
class RemoteAsset
{
    public static function import(string $url, string $folder, string $title, array $alt = [], ?string $credit = null, ?string $fileName = null, int $maxSide = 0): ?Asset
    {
        if ($existing = Asset::where('folder', $folder)->whereJsonContains('tags', 'src:'.md5($url))->first()) {
            return $existing;
        }
        $res = Http::timeout(120)->withHeaders(['User-Agent' => 'Mozilla/5.0 (ViroSite importer)'])->get($url);
        if (! $res->ok()) {
            return null;
        }
        $bytes = $res->body();
        $ext = strtolower(pathinfo($fileName ?: parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (! @getimagesizefromstring($bytes)) {
            return null; // not an image (e.g. an HTML error page)
        }
        if ($maxSide > 0) {
            $bytes = self::shrink($bytes, $maxSide);
        }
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
        $name = substr(preg_replace('/[^a-z0-9]+/i', '-', pathinfo($fileName ?: parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME)), 0, 60).'.'.($ext ?: 'jpg');
        $a->addMediaFromString($bytes)->usingFileName($name)->toMediaCollection('file');
        return $a;
    }

    /** Downscales a large JPEG/PNG so its longest side is at most $max px (keeps camera originals out of storage). */
    public static function shrink(string $bytes, int $max): string
    {
        $size = @getimagesizefromstring($bytes);
        if (! $size || max($size[0], $size[1]) <= $max) {
            return $bytes;
        }
        @ini_set('memory_limit', '768M');
        $src = @imagecreatefromstring($bytes);
        if (! $src) {
            return $bytes;
        }
        // respect camera orientation
        if (($size[2] ?? null) === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($bytes));
            $rot = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
            if ($rot) {
                $src = imagerotate($src, $rot, 0);
            }
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $k = $max / max($w, $h);
        $dst = imagescale($src, (int) round($w * $k), (int) round($h * $k), IMG_BICUBIC);
        imagedestroy($src);
        ob_start();
        imagejpeg($dst, null, 86);
        imagedestroy($dst);
        return ob_get_clean();
    }
}
