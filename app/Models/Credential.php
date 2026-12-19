<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credential extends Model
{
    public $timestamps = false;

    protected $fillable = ['title', 'public', 'private', 'api', 'desc', 'status'];
}
