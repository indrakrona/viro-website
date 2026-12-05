<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Models\Concerns\HasViroMedia;
use Spatie\MediaLibrary\HasMedia;

class Asset extends Model implements HasMedia
{
    use HasTranslations, HasViroMedia;

    protected $guarded = [];

    public array $translatable = ['alt', 'caption'];

    protected function casts(): array
    {
        return ['tags' => 'array'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('file')->singleFile();
    }

    public function url(string $conversion = 'card'): ?string { return $this->img('file', $conversion); }
}
