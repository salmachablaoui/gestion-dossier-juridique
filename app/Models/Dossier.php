<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_dossier',
        'affaire',
        'objet_litige',
        'enjeu_financier',
        'stade',
        'statut',
        'avocat_id',
        'created_by',
        'date_creation',
        'date_cloture',
        'motif_cloture',
        'decision_finale',
        'notes'
    ];

    protected $casts = [
        'enjeu_financier' => 'decimal:2',
        'date_creation' => 'date',
        'date_cloture' => 'date'
    ];

    public function avocat()
    {
        return $this->belongsTo(Avocat::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stades()
    {
        return $this->hasMany(Stade::class);
    }

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
    
    public function honoraires()
    {
        return $this->hasMany(Honoraire::class);
    }
    
    // RELATION POUR LES DOCUMENTS - AJOUTER CETTE MÉTHODE
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function getEnjeuFormateAttribute()
    {
        return number_format($this->enjeu_financier, 2) . ' DH';
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_cours' => '<span class="statut-badge statut-encours">En cours</span>',
            'suspendu' => '<span class="statut-badge statut-suspendu">Suspendu</span>',
            'cloture' => '<span class="statut-badge statut-cloture">Clôturé</span>'
        ];
        return $badges[$this->statut] ?? '';
    }

    public function getStadeLabelAttribute()
    {
        $labels = [
            'premiere_instance' => 'Première instance',
            'appel' => 'Appel',
            'cassation' => 'Cassation'
        ];
        return $labels[$this->stade] ?? '';
    }
}