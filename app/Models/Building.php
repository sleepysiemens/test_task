<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    public $timestamps = false;

    protected $fillable = ['address', 'longitude', 'latitude'];

    protected $casts = [
        'address'     => 'array',
    ];
}
