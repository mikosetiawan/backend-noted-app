<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Noted extends Model
{
    //
    use HasApiTokens;

    protected $table ='noteds';
    protected $fillable = ['title', 'dated','content'];
}
