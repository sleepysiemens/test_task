<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'tree'];

    protected $casts = ['tree' => 'array'];

    public function parent(): belongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
