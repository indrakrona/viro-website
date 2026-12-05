<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Models\Concerns\HasSeo;

class Product extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['tagline', 'excerpt', 'body', 'summary', 'applications', 'specs', 'features'];

    protected function casts(): array
    {
        return ['finishes' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('datasheet')->singleFile()->acceptsMimeTypes(['application/pdf']);
    }

    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function category(): BelongsTo { return $this->belongsTo(ProductCategory::class, 'product_category_id'); }
    public function projects(): BelongsToMany { return $this->belongsToMany(Project::class); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }
    public function url(?string $locale = null): string { return localized_url('products/'.$this->slug, $locale); }
}
