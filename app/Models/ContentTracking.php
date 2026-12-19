<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentTracking extends Model
{
    protected $table = 'content_tracking';

    protected $fillable = ['user_id', 'content_id', 'event', 'ip_address', 'user_agent'];

    public function content(): BelongsTo { return $this->belongsTo(Content::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
