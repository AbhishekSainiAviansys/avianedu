<?php

namespace App\Models;

use Database\Factories\ContentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Content extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'content_id',
        'type',
        'class_name',
        'subject_name',
        'title',
        'description',
        'buy_status',
        'preview_page_html',
        'complete_html',
        'price',
        'downloads',
        'rating',
        'status',
        'added_by',
        'update_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'downloads' => 'integer',
        'rating' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Database\Factories\ContentFactory
     */
    protected static function newFactory()
    {
        return ContentFactory::new();
    }

    /**
     * Get the user who created this content.
     */
    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Get the user who last updated this content.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'update_by');
    }

    /**
     * Get the details for this content.
     */
    public function details(): HasMany
    {
        return $this->hasMany(ContentDetail::class, 'content_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Get the images for this content.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ContentImage::class, 'content_id')->orderBy('sort_order', 'asc');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(ContentPurchase::class);
    }

    public function tracking(): HasMany
    {
        return $this->hasMany(ContentTracking::class);
    }
}
