<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Models\Concerns\HasSeo;

class Brand extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['tagline', 'role_line', 'intro', 'body', 'summary', 'audience', 'blocks', 'facts', 'pillars', 'cta_heading', 'cta_text', 'cta_label', 'cta2_label', 'products_heading'];

    protected function casts(): array
    {
        return ['social' => 'array', 'is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('logo_reversed')->singleFile();
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('video')->singleFile()->acceptsMimeTypes(['video/mp4', 'video/webm']);
    }

    public function products(): HasMany { return $this->hasMany(Product::class)->orderBy('sort'); }
    public function projects(): BelongsToMany { return $this->belongsToMany(Project::class); }
    public function venues(): HasMany { return $this->hasMany(Venue::class)->orderBy('sort'); }
    public function faqs(): HasMany { return $this->hasMany(Faq::class)->orderBy('sort'); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort'); }
    public function url(?string $locale = null): string { return localized_url($this->slug, $locale); }

    public function localBlocks(?string $locale = null): array
    {
        $b = $this->getTranslation('blocks', $locale ?? app()->getLocale(), true);
        return is_array($b) ? $b : [];
    }
}
