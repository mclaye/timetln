<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'capacity',
        'location',
        'metadata',
        'price', // 👈 Ajoutez si vous voulez des prix
    ];

    protected $casts = [
        'metadata' => 'array',
        'capacity' => 'integer',
        'price' => 'decimal:2',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Règles de disponibilité de cette ressource
     */
    public function availabilityRules()
    {
        return $this->hasMany(AvailabilityRule::class);
    }

    /**
     * Réservations de cette ressource
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Équipements d'une salle (si type = 'room')
     */
    public function equipments()
    {
        return $this->hasMany(Resource::class, 'parent_id');
    }

    /**
     * Salle parente d'un équipement
     */
    public function parentRoom()
    {
        return $this->belongsTo(Resource::class, 'parent_id');
    }
}
