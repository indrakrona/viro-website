<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Redirect extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_regex' => 'boolean', 'last_hit_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $r) {
            if (! $r->is_regex) {
                $r->from_path = '/'.ltrim(parse_url($r->from_path, PHP_URL_PATH) ?: $r->from_path, '/');
            }
        });
        static::saved(fn () => Cache::forget('viro.redirects'));
        static::deleted(fn () => Cache::forget('viro.redirects'));
    }

    public static function active()
    {
        return Cache::rememberForever('viro.redirects', fn () => static::where('is_active', true)->get(['id', 'from_path', 'to_url', 'status_code', 'is_regex']));
    }
}
