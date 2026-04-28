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
        'nombre_tranches',
        'type_paiement',
        'statut',
        'date_limite',
        'notes'
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'reste_a_payer' => 'decimal:2',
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

    public function tranches()
    {
        return $this->hasMany(TranchePaiement::class);
    }

    public function getResteAActualiserAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }

    public function getPourcentagePayeAttribute()
    {
        if ($this->montant_total == 0) return 0;
        return round(($this->montant_paye / $this->montant_total) * 100);
    }
    
    public function getStatutLabelAttribute()
    {
        $labels = [
            'impaye' => 'Impayé',
            'partiel' => 'Paiement partiel',
            'paye' => 'Payé'
        ];
        return $labels[$this->statut] ?? 'Impayé';
    }
    
    public function recalculer()
    {
        // Calculer le montant payé à partir des tranches
        $this->montant_paye = $this->tranches->sum('montant_paye');
        $this->reste_a_payer = $this->montant_total - $this->montant_paye;
        
        // Mettre à jour le statut
        if ($this->reste_a_payer <= 0) {
            $this->statut = 'paye';
        } elseif ($this->montant_paye > 0) {
            $this->statut = 'partiel';
        } else {
            $this->statut = 'impaye';
        }
        
        // Sauvegarder sans déclencher d'événements
        $this->saveQuietly();
    }
}