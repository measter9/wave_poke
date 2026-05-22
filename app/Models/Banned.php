<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banned extends Model
{
    protected $fillable = [
        'name',
        'pokeapi_id'
    ];
}
