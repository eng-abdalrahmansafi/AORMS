<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aircraft extends MasterModel
{
    public const UNIQUE = 'registration_number';

    protected $fillable = ['airline_id', 'registration_number', 'model', 'capacity', 'status'];

    protected function casts(): array
    {
        return ['airline_id' => 'integer', 'capacity' => 'integer'];
    }

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }
}
