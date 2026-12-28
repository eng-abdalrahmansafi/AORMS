<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Airline extends MasterModel
{
    protected $fillable = ['name', 'code'];

    public function aircraft(): HasMany
    {
        return $this->hasMany(Aircraft::class);
    }
}
