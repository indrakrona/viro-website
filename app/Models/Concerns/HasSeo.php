<?php

namespace App\Models\Concerns;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSeo
{
    public static function bootHasSeo(): void
    {
        static::deleting(fn ($model) => $model->seo()->delete());
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable')->withDefault();
    }

    /** Title used for <title> when no SEO title is set. */
    public function seoFallbackTitle(): string
    {
        $v = $this->title ?? $this->name ?? '';
        return str_replace('*', '', is_string($v) ? $v : (string) $v);
    }

    public function seoFallbackDescription(): ?string
    {
        foreach (['summary', 'excerpt', 'intro', 'tagline'] as $f) {
            if (isset($this->$f) && filled($this->$f)) {
                return \Illuminate\Support\Str::limit(str_replace('*', '', strip_tags((string) $this->$f)), 155);
            }
        }
        return null;
    }

    /** Main textual content analysed by the SEO/readability checks. */
    public function seoContent(): string
    {
        $parts = [];
        foreach (['intro', 'excerpt', 'body'] as $f) {
            if (isset($this->$f) && filled($this->$f)) {
                $parts[] = (string) $this->$f;
            }
        }
        if (! empty($this->blocks)) {
            $parts[] = \App\Support\Blocks::toHtml($this->blocks);
        }
        return implode("\n", $parts);
    }
}
