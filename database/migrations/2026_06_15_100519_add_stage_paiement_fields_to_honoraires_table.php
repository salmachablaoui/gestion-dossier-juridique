<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Honoraire extends Model
{
    use HasFactory;

    protected $table = 'honoraires';

    protected $fillable = [
        'dossier_id',
        'avocat_id',
        'montant_total',
        'montant_paye',
        'reste_a_payer',
        'statut',
        'date_limite',
        'notes',
        // Nouveaux champs
        'pourcentage_premiere_instance',
        'pourcentage_appel',
        'pourcentage_cassation',
        'montant_premiere_instance',
        'montant_appel',
        'montant_cassation',
        'paye_premiere_instance',
        'paye_appel',
        'paye_cassation',
        'statut_paiement_premiere_instance',
        'statut_paiement_appel',
        'statut_paiement_cassation'
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'reste_a_payer' => 'decimal:2',
        'montant_premiere_instance' => 'decimal:2',
        'montant_appel' => 'decimal:2',
        'montant_cassation' => 'decimal:2',
        'paye_premiere_instance' => 'decimal:2',
        'paye_appel' => 'decimal:2',
        'paye_cassation' => 'decimal:2',
        'pourcentage_premiere_instance' => 'decimal:2',
        'pourcentage_appel' => 'decimal:2',
        'pourcentage_cassation' => 'decimal:2',
        'date_limite' => 'date'
    ];

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function avocat()
    {
        return $this->belongsTo(Avocat::class);
    }

    public function getPourcentagePayeAttribute()
    {
        if ($this->montant_total == 0) return 0;
        return round(($this->montant_paye / $this->montant_total) * 100);
    }
    
    /**
     * Calculer les montants par stade selon le stade atteint
     */
    public function calculerMontantsParStade($stadeAtteint)
    {
        // 50% pour la première instance
        $this->pourcentage_premiere_instance = 50;
        $this->montant_premiere_instance = $this->montant_total * 0.5;
        
        if ($stadeAtteint === 'premiere_instance') {
            $this->pourcentage_appel = 0;
            $this->pourcentage_cassation = 0;
            $this->montant_appel = 0;
            $this->montant_cassation = 0;
        } elseif ($stadeAtteint === 'appel') {
            // 25% pour l'appel (la moitié des 50% restants)
            $this->pourcentage_appel = 25;
            $this->pourcentage_cassation = 0;
            $this->montant_appel = $this->montant_total * 0.25;
            $this->montant_cassation = 0;
        } elseif ($stadeAtteint === 'cassation') {
            // 12.5% pour la cassation (la moitié des 25% restants)
            $this->pourcentage_appel = 25;
            $this->pourcentage_cassation = 12.5;
            $this->montant_appel = $this->montant_total * 0.25;
            $this->montant_cassation = $this->montant_total * 0.125;
        }
        
        $this->saveQuietly();
    }
    
    /**
     * Mettre à jour le statut de paiement d'un stade
     */
    public function updateStatutPaiementStade($stade)
    {
        $montantField = "montant_{$stade}";
        $payeField = "paye_{$stade}";
        $statutField = "statut_paiement_{$stade}";
        
        $montant = $this->$montantField;
        $paye = $this->$payeField;
        
        if ($paye >= $montant && $montant > 0) {
            $this->$statutField = 'paye';
        } elseif ($paye > 0) {
            $this->$statutField = 'partiel';
        } else {
            $this->$statutField = 'impaye';
        }
        
        $this->saveQuietly();
        $this->recalculer();
    }
    
    /**
     * Payer un stade spécifique
     */
    public function payerStade($stade, $montant)
    {
        $payeField = "paye_{$stade}";
        $montantField = "montant_{$stade}";
        
        $reste = $this->$montantField - $this->$payeField;
        $montantAPayer = min($montant, $reste);
        
        if ($montantAPayer <= 0) {
            return false;
        }
        
        $this->$payeField += $montantAPayer;
        $this->updateStatutPaiementStade($stade);
        
        return $montantAPayer;
    }
    
    /**
     * Recalculer les totaux
     */
    public function recalculer()
    {
        $this->montant_paye = $this->paye_premiere_instance + $this->paye_appel + $this->paye_cassation;
        $this->reste_a_payer = $this->montant_total - $this->montant_paye;
        
        if ($this->reste_a_payer <= 0) {
            $this->statut = 'paye';
            $this->montant_paye = $this->montant_total;
            $this->reste_a_payer = 0;
        } elseif ($this->montant_paye > 0) {
            $this->statut = 'partiel';
        } else {
            $this->statut = 'impaye';
        }
        
        $this->saveQuietly();
    }
    
    /**
     * Obtenir les détails de paiement pour l'affichage
     */
    public function getDetailsPaiementAttribute()
    {
        return [
            'premiere_instance' => [
                'montant' => $this->montant_premiere_instance,
                'paye' => $this->paye_premiere_instance,
                'reste' => $this->montant_premiere_instance - $this->paye_premiere_instance,
                'statut' => $this->statut_paiement_premiere_instance,
                'pourcentage' => $this->pourcentage_premiere_instance
            ],
            'appel' => [
                'montant' => $this->montant_appel,
                'paye' => $this->paye_appel,
                'reste' => $this->montant_appel - $this->paye_appel,
                'statut' => $this->statut_paiement_appel,
                'pourcentage' => $this->pourcentage_appel
            ],
            'cassation' => [
                'montant' => $this->montant_cassation,
                'paye' => $this->paye_cassation,
                'reste' => $this->montant_cassation - $this->paye_cassation,
                'statut' => $this->statut_paiement_cassation,
                'pourcentage' => $this->pourcentage_cassation
            ]
        ];
    }
}