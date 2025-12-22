<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'numero_reservation',
        'resource_id',
        'start_at',
        'end_at',
        'status',
        'recurrence_rule_id',
        'price',
        'payment_status',
        'google_event_id',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function recurrenceRule()
    {
        return $this->belongsTo(RecurrenceRule::class);
    }

    public function conflicts()
    {
        return $this->hasMany(ReservationConflict::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Scopes pour optimisation
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeOverlapping($query, $startAt, $endAt, $resourceId)
    {
        return $query->where('resource_id', $resourceId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($startAt, $endAt) {
                $q->whereBetween('start_at', [$startAt, $endAt])
                  ->orWhereBetween('end_at', [$startAt, $endAt])
                  ->orWhere(function ($q2) use ($startAt, $endAt) {
                      $q2->where('start_at', '<=', $startAt)
                         ->where('end_at', '>=', $endAt);
                  });
            });
    }
}
