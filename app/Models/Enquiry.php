<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key',
        'name',
        'email',
        'phone',
        'organization',
        'interest',
        'subject',
        'message',
        'status',
        'response_subject',
        'response_message',
        'responded_at',
        'closed_at',
    ];
}
