<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organization extends Model
{
    protected $fillable = ['name', 'phones', 'building_id'];

    protected $casts = ['phones' => 'array'];

    public function building(): HasOne
    {
        return $this->hasOne(Building::class, 'id', 'building_id');
    }

    public function activities(): belongsToMany
    {
        return $this->belongsToMany(Activity::class, 'organization_activities', 'organization_id', 'activity_id');
    }
}
