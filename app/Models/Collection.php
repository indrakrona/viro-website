<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasViroMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

/** A shop collection: Storage & Organizing, Tableware & Serveware, Fashion & Accessories, Home Accents. */
class Collection extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['name', 'tagline', 'description', 'summary'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }
    public function url(?string $locale = null): string { return localized_url('shop/'.$this->slug, $locale); }
}
