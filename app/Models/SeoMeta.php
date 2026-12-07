<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

class SeoMeta extends Model
{
    use HasTranslations;

    protected $table = 'seo_meta';
    protected $guarded = [];
    public array $translatable = ['title', 'description', 'focus_keyphrase', 'related_keyphrases', 'og_title', 'og_description', 'breadcrumb_title'];

    protected function casts(): array
    {
        return ['noindex' => 'boolean', 'nofollow' => 'boolean', 'is_cornerstone' => 'boolean', 'schema_override' => 'array', 'scores' => 'array'];
    }

    public function seoable(): MorphTo { return $this->morphTo(); }
}
