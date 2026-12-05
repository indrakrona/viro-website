<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['products' => 'array', 'utm' => 'array', 'read_at' => 'datetime'];
    }

    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }

    public static function types(): array
    {
        return ['contact' => 'General enquiry', 'sample' => 'Sample request', 'project' => 'Project enquiry', 'partnership' => 'Partnership / distribution', 'venue' => 'Venue visit'];
    }

    public static function statuses(): array
    {
        return ['new' => 'New', 'in_progress' => 'In progress', 'won' => 'Won', 'closed' => 'Closed', 'spam' => 'Spam'];
    }
}
