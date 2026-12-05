<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function all_cached(): array
    {
        return Cache::rememberForever('viro.settings', fn () => static::query()->pluck('value', 'key')->map(fn ($v) => is_array($v) && array_key_exists('_', $v) ? $v['_'] : $v)->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $v = data_get(static::all_cached(), $key);
        return $v ?? $default;
    }

    public static function put(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['group' => $group, 'value' => ['_' => $value]]);
        Cache::forget('viro.settings');
    }

    /** Translatable setting: stored as {en:..., id:...}. */
    public static function t(string $key, ?string $default = null): ?string
    {
        $v = static::get($key);
        if (is_array($v)) {
            return $v[app()->getLocale()] ?? $v['en'] ?? $default;
        }
        return $v ?? $default;
    }
}
