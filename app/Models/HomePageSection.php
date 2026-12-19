<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSection extends Model
{
    protected $fillable = ['home_page_id', 'section_key', 'title', 'html_content', 'is_visible', 'sort_order'];

    protected $casts = ['is_visible' => 'boolean', 'sort_order' => 'integer'];
}
