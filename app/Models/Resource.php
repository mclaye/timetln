<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    /**
     * Les colonnes pouvant être assignées en masse
     */
    protected $fillable = [
        'name',
        'type',
        'capacity',
        'location',
        'metadata',
    ];

    /**
     * Convertir le champ 'metadata' en tableau automatiquement
     */
    protected $casts = [
        'metadata' => 'array',
        'capacity' => 'integer',
    ];

    /**
     * Relation optionnelle : équipements d'une salle
     * (si type = 'room', cela peut contenir plusieurs équipements)
     */
    public function equipments()
    {
        return $this->hasMany(Resource::class, 'parent_id');
    }

    /**
     * Relation optionnelle : salle parente d’un équipement
     */
    public function parentRoom()
    {
        return $this->belongsTo(Resource::class, 'parent_id');
    }
}
