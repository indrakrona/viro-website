<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;
use App\Models\Concerns\HasSeo;

class Post extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia, HasSeo;

    protected $guarded = [];

    public array $translatable = ['title', 'excerpt', 'body', 'summary'];

    protected function casts(): array
    {
        return ['tags' => 'array', 'published_at' => 'datetime'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function category(): BelongsTo { return $this->belongsTo(PostCategory::class, 'post_category_id'); }
    public function brand(): BelongsTo { return $this->belongsTo(Brand::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
    public function scopePublished($q) { return $q->where('status', 'published')->where('published_at', '<=', now())->orderByDesc('published_at'); }
    public function url(?string $locale = null): string { return localized_url('journal/'.$this->slug, $locale); }

    protected static function booted(): void
    {
        static::saving(function (Post $p) {
            $words = str_word_count(strip_tags((string) $p->getTranslation('body', 'en', false)));
            $p->reading_minutes = max(1, (int) ceil($words / 220));
        });
    }
}
