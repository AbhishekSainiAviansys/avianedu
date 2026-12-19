<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPurchase extends Model
{
    protected $fillable = [
        'user_id', 'content_id', 'provider_order_id', 'provider_payment_id', 'amount', 'status',
    ];

    protected $casts = ['amount' => 'decimal:2'];

    public function content(): BelongsTo { return $this->belongsTo(Content::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
