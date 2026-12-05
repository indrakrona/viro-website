<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Menu extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('viro.menus'));
    }

    public static function at(string $location): array
    {
        $menus = Cache::rememberForever('viro.menus', fn () => static::all()->keyBy('location')->map->items->all());
        return $menus[$location] ?? [];
    }
}
