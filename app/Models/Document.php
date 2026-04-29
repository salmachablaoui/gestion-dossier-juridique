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
        'nombre_pages'
    ];

    protected $casts = [
        'date_scan' => 'datetime',
        'date_validation' => 'datetime'
    ];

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
}