<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * Kept in PHP 7.4 syntax so the model works even without
     * Laravel 9+ HasFactory::newFactory() auto-resolution.
     *
     * @return \Database\Factories\UserFactory
     */
    protected static function newFactory()
    {
        return UserFactory::new();
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(ContentPurchase::class);
    }
}

