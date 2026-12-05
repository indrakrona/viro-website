<?php

namespace App\Models\Concerns;

use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Image\Enums\Fit;

trait HasViroMedia
{
    use InteractsWithMedia;

    public function registerMediaConversions(?Media $media = null): void
    {
        if ($media && ! str_starts_with((string) $media->mime_type, 'image/')) {
            return;
        }
        $this->addMediaConversion('thumb')->fit(Fit::Crop, 480, 360)->format('webp')->nonQueued();
        $this->addMediaConversion('card')->fit(Fit::Max, 960, 960)->format('webp')->nonQueued();
        $this->addMediaConversion('hero')->fit(Fit::Max, 2400, 1600)->format('webp')->nonQueued();
    }

    public function img(string $collection = 'cover', string $conversion = 'card'): ?string
    {
        $m = $this->getFirstMedia($collection);
        if (! $m) {
            return null;
        }
        return $m->hasGeneratedConversion($conversion) ? $m->getUrl($conversion) : $m->getUrl();
    }

    public function imgAlt(string $collection = 'cover'): string
    {
        $m = $this->getFirstMedia($collection);
        $alt = $m?->getCustomProperty('alt');
        if (is_array($alt)) {
            $alt = $alt[app()->getLocale()] ?? $alt['en'] ?? null;
        }
        return $alt ?: (string) ($this->name ?? $this->title ?? '');
    }
}
