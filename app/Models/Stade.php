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
        'observations',
        'ordre'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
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
        return $labels[$this->type] ?? $this->type;
    }

    public function getStatutLabelAttribute()
    {
        $labels = [
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'termine' => 'Terminé'
        ];
        return $labels[$this->statut] ?? $this->statut;
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => '<span class="stade-badge stade-badge-en_attente">En attente</span>',
            'en_cours' => '<span class="stade-badge stade-badge-en_cours">En cours</span>',
            'termine' => '<span class="stade-badge stade-badge-termine">Terminé</span>'
        ];
        return $badges[$this->statut] ?? '';
    }

    public function getOrdreValueAttribute()
    {
        $order = [
            'premiere_instance' => 1,
            'appel' => 2,
            'cassation' => 3
        ];
        return $order[$this->type] ?? 0;
    }
}