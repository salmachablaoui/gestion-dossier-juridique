<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranchePaiement extends Model
{
    use HasFactory;

    protected $table = 'tranches_paiement';

    protected $fillable = [
        'honoraire_id',
        'numero_tranche',
        'montant',
        'date_echeance',
        'montant_paye',
        'statut',
        'date_paiement',
        'mode_paiement',
        'reference',
        'commentaire'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'date_echeance' => 'date',
        'date_paiement' => 'date'
    ];

    public function honoraire()
    {
        return $this->belongsTo(Honoraire::class);
    }

    public function getResteAActualiserAttribute()
    {
        return $this->montant - $this->montant_paye;
    }

    public function getStatutLabelAttribute()
    {
        $labels = [
            'impaye' => 'Impayé',
            'partiel' => 'Partiel',
            'paye' => 'Payé'
        ];
        return $labels[$this->statut] ?? 'Impayé';
    }
}