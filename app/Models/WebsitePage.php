<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsitePage extends Model
{
    protected $fillable = [
        'page_key', 'title', 'body', 'extra_value', 'email', 'phone', 'address', 'hours',
    ];
}
