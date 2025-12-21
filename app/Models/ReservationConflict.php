<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationConflict extends Model
{
    protected $fillable = [
        'reservation_id',
        'conflicting_reservation_id',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // Relations
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function conflictingReservation()
    {
        return $this->belongsTo(Reservation::class, 'conflicting_reservation_id');
    }

    // Scopes
    public function scopeUnresolved($query)
    {
        return $query->whereNull('resolved_at');
    }
}
