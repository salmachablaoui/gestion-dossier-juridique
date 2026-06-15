<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seance;
use App\Models\Dossier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendrierController extends Controller
{
    /**
     * Afficher le calendrier des séances pour l'admin
     * MÊME AFFICHAGE QUE LE JURISTE
     */
    public function index()
    {
        // Récupérer TOUTES les séances (pas de filtre par juriste)
        $seances = Seance::with([
            'stade.dossier', 
            'stade.dossier.avocat', 
            'stade.dossier.createur',
            'stade.dossier.partieAdverse'
        ])
        ->whereHas('stade.dossier', function($query) {
            $query->whereNotNull('id');
        })
        ->orderBy('date_seance', 'asc')
        ->get();
        
        $events = [];
        foreach ($seances as $seance) {
            $dossier = $seance->stade->dossier;
            if (!$dossier) continue;
            
            // Couleur selon statut (comme juriste)
            $bgColor = match($seance->statut) {
                'programmee' => '#F59E0B',
                'realisee'   => '#10B981',
                'reportee'   => '#EF4444',
                default      => '#6B7280'
            };
            
            $events[] = [
                'id'         => $seance->id,
                'title'      => $dossier->numero_dossier . ' - ' . $dossier->affaire,
                'start'      => $seance->date_seance instanceof Carbon 
                    ? $seance->date_seance->toISOString() 
                    : Carbon::parse($seance->date_seance)->toISOString(),
                'allDay'     => false,
                'color'      => $bgColor,
                'backgroundColor' => $bgColor,
                'borderColor'     => $bgColor,
                'textColor'       => '#ffffff',
                'extendedProps'   => [
                    'dossier_id' => $dossier->id
                ]
            ];
        }
        
        // Statistiques (comme juriste)
        $now = Carbon::now();
        $stats = [
            'total'       => $seances->count(),
            'a_venir'     => $seances->where('date_seance', '>=', $now)->count(),
            'programmees' => $seances->where('statut', 'programmee')->count(),
            'realisees'   => $seances->where('statut', 'realisee')->count(),
            'reportees'   => $seances->where('statut', 'reportee')->count(),
        ];
        
        return view('admin.calendrier.index', [
            'events' => $events,
            'stats'  => $stats
        ]);
    }
    
    /**
     * Récupérer les détails d'une séance
     * MÊME FORMAT QUE LE JURISTE
     */
    public function getSeanceDetails($id)
    {
        $seance = Seance::with([
            'stade.dossier', 
            'stade.dossier.avocat', 
            'stade.dossier.createur',
            'stade.dossier.partieAdverse'
        ])->findOrFail($id);
        
        $dossier = $seance->stade->dossier;
        
        // Format exactement comme le juriste
        return response()->json([
            'success' => true,
            'seance' => [
                'id' => $seance->id,
                'statut' => $seance->statut,
                'date_seance' => $seance->date_seance instanceof Carbon 
                    ? $seance->date_seance->format('d/m/Y') 
                    : Carbon::parse($seance->date_seance)->format('d/m/Y'),
                'heure_seance' => $seance->heure_seance ? Carbon::parse($seance->heure_seance)->format('H:i') : null,
                'lieu' => $seance->lieu,
                'type_seance' => $seance->type_seance,
                'description' => $seance->description,
                'decision' => $seance->decision,
                'jugement' => $seance->jugement ?? null,
                'motif_report' => $seance->motif_report ?? null,
                'notes' => $seance->observations ?? null,
                'partie_adverse' => $dossier->partie_adverse_label ?? null,
                'dossier' => [
                    'id' => $dossier->id,
                    'numero' => $dossier->numero_dossier,
                    'affaire' => $dossier->affaire,
                ],
                'stade' => [
                    'type' => $seance->stade->type ?? null
                ]
            ]
        ]);
    }
}