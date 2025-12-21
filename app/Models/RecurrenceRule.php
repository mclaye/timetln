<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurrenceRule extends Model
{
    protected $fillable = [
        'type',
        'interval',
        'count',
        'until',
    ];

    protected $casts = [
        'interval' => 'integer',
        'count' => 'integer',
        'until' => 'date',
    ];

    // Relations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
