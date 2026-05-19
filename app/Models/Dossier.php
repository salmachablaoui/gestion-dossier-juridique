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
        // 'stade', // SUPPRIMÉ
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
        'enjeu_financier' => 'string', // Changé de decimal à string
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
    
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Accesseur pour formater l'enjeu financier (optionnel maintenant car texte)
    public function getEnjeuFormateAttribute()
    {
        // Si c'est un nombre, le formater, sinon retourner le texte
        if (is_numeric($this->enjeu_financier)) {
            return number_format($this->enjeu_financier, 2) . ' DH';
        }
        return $this->enjeu_financier;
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

    // MÉTHODE getStadeLabelAttribute SUPPRIMÉE car le champ n'existe plus
    // Le stade vient maintenant de la relation stades()
    
    // Nouvel accesseur pour récupérer le stade actuel depuis la relation
    public function getStadeActuelAttribute()
    {
        $stadeActuel = $this->stades()->where('est_actuel', true)->first();
        if ($stadeActuel) {
            return $stadeActuel->nom;
        }
        
        // Fallback: prendre le dernier stade créé
        $dernierStade = $this->stades()->latest()->first();
        return $dernierStade ? $dernierStade->nom : 'Non défini';
    }
}