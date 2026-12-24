<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'about_text', 'badge_text', 'company_links', 'product_links', 'email', 'phone',
        'address', 'hours', 'linkedin_url', 'youtube_url', 'facebook_url', 'instagram_url',
        'terms_url', 'privacy_url', 'returns_url', 'copyright_text',
    ];
}
