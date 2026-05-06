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
        'montant_tranche_1',
        'montant_tranche_2',
        'paye_tranche_1',
        'paye_tranche_2',
        'statut',
        'date_limite',
        'notes'
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'reste_a_payer' => 'decimal:2',
        'montant_tranche_1' => 'decimal:2',
        'montant_tranche_2' => 'decimal:2',
        'paye_tranche_1' => 'decimal:2',
        'paye_tranche_2' => 'decimal:2',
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

    public function getResteAActualiserAttribute()
    {
        return $this->reste_a_payer;
    }

    public function getPourcentagePayeAttribute()
    {
        if ($this->montant_total == 0) return 0;
        return round(($this->montant_paye / $this->montant_total) * 100);
    }
    
    public function getStatutTranche1Attribute()
    {
        if ($this->paye_tranche_1 >= $this->montant_tranche_1) return 'paye';
        if ($this->paye_tranche_1 > 0) return 'partiel';
        return 'impaye';
    }
    
    public function getStatutTranche2Attribute()
    {
        if ($this->paye_tranche_2 >= $this->montant_tranche_2) return 'paye';
        if ($this->paye_tranche_2 > 0) return 'partiel';
        return 'impaye';
    }
    
    public function recalculer()
    {
        $this->montant_paye = $this->paye_tranche_1 + $this->paye_tranche_2;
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
}