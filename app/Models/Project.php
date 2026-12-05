<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Models\Concerns\HasSeo;

class Project extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['title', 'excerpt', 'body', 'summary', 'facts'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime', 'lat' => 'float', 'lng' => 'float'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('video')->singleFile()->acceptsMimeTypes(['video/mp4', 'video/webm']);
    }

    public function brands(): BelongsToMany { return $this->belongsToMany(Brand::class); }
    public function products(): BelongsToMany { return $this->belongsToMany(Product::class); }
    public function scopePublished($q) { return $q->where('is_published', true)->orderBy('sort')->orderByDesc('year'); }
    public function url(?string $locale = null): string { return localized_url('projects/'.$this->slug, $locale); }

    public static function sectors(): array
    {
        return [
            'hospitality' => __('site.sectors.hospitality'),
            'theme-park' => __('site.sectors.theme-park'),
            'exhibition' => __('site.sectors.exhibition'),
            'retail' => __('site.sectors.retail'),
            'public' => __('site.sectors.public'),
            'residential' => __('site.sectors.residential'),
            'community' => __('site.sectors.community'),
        ];
    }
}
