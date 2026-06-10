<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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
        'statut',
        'jugement',
        'pieces_jointes',
        'date_report',
        'motif_report',
        'motif_report_detail',  // ✅ AJOUT
        'reporte_par',
        'date_realisation'
    ];

    protected $casts = [
        'date_seance'      => 'date',
        'date_report'      => 'datetime',
        'date_realisation' => 'datetime',
        'pieces_jointes'   => 'array'
    ];

    protected $appends = ['date_formatee', 'heure_formatee'];

    // ── Relations ──────────────────────────────────────────────────────

    public function stade()
    {
        return $this->belongsTo(Stade::class);
    }

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function reportePar()
    {
        return $this->belongsTo(User::class, 'reporte_par');
    }

    // ── Accesseurs ─────────────────────────────────────────────────────

    public function getDateFormateeAttribute()
    {
        return $this->date_seance
            ? $this->date_seance->format('d/m/Y')
            : '-';
    }

    public function getHeureFormateeAttribute()
    {
        return $this->heure
            ? date('H:i', strtotime($this->heure))
            : '-';
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'programmee' => '<span class="statut-badge statut-programmee">
                                <i class="fas fa-clock"></i> Programmée
                             </span>',
            'realisee'   => '<span class="statut-badge statut-realisee">
                                <i class="fas fa-check-circle"></i> Tenue
                             </span>',
            'reportee'   => '<span class="statut-badge statut-reportee">
                                <i class="fas fa-calendar-times"></i> Reportée
                             </span>',
        ];

        return $badges[$this->statut] ?? $badges['programmee'];
    }

    public function getPiecesJointesUrlsAttribute()
    {
        if (!$this->pieces_jointes) return [];

        return array_map(function ($piece) {
            return [
                'url'  => Storage::url($piece),
                'name' => basename($piece),
            ];
        }, $this->pieces_jointes);
    }
}