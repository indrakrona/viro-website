<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'shipped_at' => 'datetime'];
    }

    public const STATUSES = ['pending' => 'Awaiting payment', 'paid' => 'Paid', 'processing' => 'Packing', 'shipped' => 'Shipped', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
    public const PAYMENT = ['bank_transfer' => 'Bank transfer', 'whatsapp' => 'Confirm via WhatsApp', 'midtrans' => 'QRIS / e-wallet / card (Midtrans)'];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            $o->token ??= Str::random(40);
            $o->number ??= 'VL-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        });
    }

    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function url(): string { return localized_url('order/'.$this->token, $this->locale); }
}
