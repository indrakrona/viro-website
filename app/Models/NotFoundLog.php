<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotFoundLog extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['is_resolved' => 'boolean', 'last_seen_at' => 'datetime']; }
}
