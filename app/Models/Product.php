<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasViroMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['name', 'tagline', 'description', 'details', 'care', 'summary'];

    protected function casts(): array
    {
        return [
            'colours' => 'array', 'price' => 'integer', 'compare_at_price' => 'integer', 'stock' => 'integer',
            'track_stock' => 'boolean', 'is_featured' => 'boolean', 'is_active' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function collection(): BelongsTo { return $this->belongsTo(Collection::class); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }
    public function url(?string $locale = null): string { return localized_url('products/'.$this->slug, $locale); }

    public function inStock(int $qty = 1): bool { return ! $this->track_stock || $this->stock >= $qty; }
    public function onSale(): bool { return $this->compare_at_price && $this->compare_at_price > $this->price; }

    /** Every image of the product (cover first), as [url, thumb, alt]. */
    public function images(): array
    {
        $out = [];
        foreach (['cover', 'gallery'] as $c) {
            foreach ($this->getMedia($c) as $m) {
                $alt = $m->getCustomProperty('alt');
                $alt = is_array($alt) ? ($alt[app()->getLocale()] ?? $alt['en'] ?? null) : $alt;
                $out[] = [
                    'url' => $m->hasGeneratedConversion('hero') ? $m->getUrl('hero') : $m->getUrl(),
                    'card' => $m->hasGeneratedConversion('card') ? $m->getUrl('card') : $m->getUrl(),
                    'thumb' => $m->hasGeneratedConversion('thumb') ? $m->getUrl('thumb') : $m->getUrl(),
                    'alt' => $alt ?: $this->name,
                ];
            }
        }
        return $out;
    }

    /** Colour names for the current locale. */
    public function colourOptions(): array
    {
        $loc = app()->getLocale();
        return collect($this->colours ?? [])->map(fn ($c) => [
            'name' => is_array($c['name'] ?? null) ? ($c['name'][$loc] ?? $c['name']['en'] ?? '') : ($c['name'] ?? ''),
            'hex' => $c['hex'] ?? '#cccccc',
        ])->filter(fn ($c) => $c['name'] !== '')->values()->all();
    }
}
