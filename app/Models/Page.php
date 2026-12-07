<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Models\Concerns\HasSeo;

class Page extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['title', 'intro', 'summary', 'blocks'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function parent(): BelongsTo { return $this->belongsTo(Page::class, 'parent_id'); }
    public function scopePublished($q) { return $q->where('is_published', true); }
    public function url(?string $locale = null): string { return localized_url($this->slug === 'home' ? '' : $this->slug, $locale); }

    /** Blocks for the current locale (falls back to English). */
    public function localBlocks(?string $locale = null): array
    {
        $b = $this->getTranslation('blocks', $locale ?? app()->getLocale(), true);
        return is_array($b) ? $b : [];
    }
}
