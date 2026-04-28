<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stade extends Model
{
    use HasFactory;

    protected $fillable = [
        'dossier_id',
        'type',
        'statut',
        'date_debut',
        'date_fin',
        'observations'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date'
    ];

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'premiere_instance' => 'Première instance',
            'appel' => 'Appel',
            'cassation' => 'Cassation'
        ];
        return $labels[$this->type] ?? '';
    }
}