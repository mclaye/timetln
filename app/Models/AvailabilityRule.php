<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilityRule extends Model
{
    protected $fillable = [
        'resource_id',
        'start_time',
        'end_time',
        'weekdays',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    // Relations
    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
