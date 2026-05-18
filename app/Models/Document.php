<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'dossier_id',
        'nom_fichier',
        'chemin_fichier',
        'type_document',
        'statut',
        'statut_document',
        'statut_validation',
        'commentaire_validation',
        'valide_par',
        'date_validation',
        'description',
        'scanne_par',
        'date_scan',
        'nombre_pages',
        'rejecteur_id',
        'date_rejet',
        'motif_rejet'
    ];

    protected $casts = [
        'date_scan' => 'datetime',
        'date_validation' => 'datetime',
        'date_rejet' => 'datetime'
    ];

    // Relations
    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function scanneur()
    {
        return $this->belongsTo(User::class, 'scanne_par');
    }

    public function valideur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function rejecteur()
    {
        return $this->belongsTo(User::class, 'rejecteur_id');
    }

    // Accesseurs
    public function getTypeLabelAttribute()
    {
        $labels = [
            'lettre_designation' => 'Lettre de désignation',
            'mise_en_demeure' => 'Mise en demeure',
            'requete' => 'Requête',
            'jugement' => 'Jugement',
            'detention_pv' => 'Détention PV',
            'devis' => 'Devis',
            'facture' => 'Facture',
            'acte_service' => 'Acte de service'
        ];
        return $labels[$this->type_document] ?? $this->type_document;
    }

    public function getStatutLabelAttribute()
    {
        $labels = [
            'brouillon' => 'Brouillon',
            'soumis' => 'Soumis',
            'valide' => 'Validé',
            'rejete' => 'Rejeté'  // ← ACCENT
        ];
        return $labels[$this->statut_document] ?? $this->statut_document;
    }

    public function getStatutBadgeClassAttribute()
    {
        switch ($this->statut_document) {
            case 'brouillon':
                return 'badge-secondary';
            case 'soumis':
                return 'badge-warning';
            case 'valide':
                return 'badge-success';
            case 'rejete':  // ← ACCENT
                return 'badge-danger';
            default:
                return 'badge-light';
        }
    }

    public function canBeValidated()
    {
        return $this->statut_document === 'soumis';
    }

    public function canBeRejected()
    {
        return $this->statut_document === 'soumis';
    }

    public function isDraft()
    {
        return $this->statut_document === 'brouillon';
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut_document', 'soumis');
    }

    public function scopeValides($query)
    {
        return $query->where('statut_document', 'valide');
    }

    public function scopeRejetes($query)
    {
        return $query->where('statut_document', 'rejete')  // ← ACCENT
                     ->orWhere('statut_validation', 'rejete');  // ← ACCENT
    }
}