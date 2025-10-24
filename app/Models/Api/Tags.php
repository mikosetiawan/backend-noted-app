<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Tags extends Model
{
    //
    protected $table = 'tags';
    protected $fillable = ['name', 'slug'];
}
