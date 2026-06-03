<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'stade_id',
        'dossier_id',
        'date_seance',
        'heure',
        'lieu',
        'description',
        'decision',
        'notes',
        'statut'
    ];

    protected $casts = [
        'date_seance' => 'date'
    ];

    public function stade()
    {
        return $this->belongsTo(Stade::class);
    }

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }
    
    public function getDateFormateeAttribute()
    {
        return $this->date_seance ? $this->date_seance->format('d/m/Y') : '-';
    }
    
    public function getHeureFormateeAttribute()
    {
        return $this->heure ? \Carbon\Carbon::parse($this->heure)->format('H:i') : '-';
    }
    
    public function getStatutLabelAttribute()
    {
        $labels = [
            'programmee' => 'Programmée',
            'realisee' => 'Réalisée',
            'reportee' => 'Reportée'
        ];
        return $labels[$this->statut] ?? 'Programmée';
    }
    
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'programmee' => '<span class="badge badge-warning">Programmée</span>',
            'realisee' => '<span class="badge badge-success">Réalisée</span>',
            'reportee' => '<span class="badge badge-danger">Reportée</span>'
        ];
        return $badges[$this->statut] ?? '<span class="badge badge-secondary">Inconnu</span>';
    }
}