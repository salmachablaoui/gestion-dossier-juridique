<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendrierController extends Controller
{
    /**
     * Afficher le calendrier des séances
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les séances pour le juriste (ses dossiers)
        $seances = Seance::whereHas('dossier', function($q) use ($user) {
            $q->where('created_by', $user->id);
        })->with(['dossier', 'stade'])
          ->orderBy('date_seance', 'asc')
          ->get();
        
        // Préparer les données pour le calendrier (format JSON)
        $events = [];
        foreach ($seances as $seance) {
            $statusColor = match($seance->statut) {
                'programmee' => '#f59e0b',  // Orange
                'realisee' => '#10b981',     // Vert
                'reportee' => '#ef4444',     // Rouge
                default => '#3b82f6'         // Bleu
            };
            
            $events[] = [
                'id' => $seance->id,
                'title' => $seance->description,
                'start' => $seance->date_seance,
                'end' => $seance->date_seance,
                'color' => $statusColor,
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'dossier' => $seance->dossier->numero_dossier,
                    'dossier_affaire' => $seance->dossier->affaire,
                    'stade' => $seance->stade->type ?? 'Non défini',
                    'statut' => $seance->statut,
                    'lieu' => $seance->lieu ?? 'Non défini',
                    'decision' => $seance->decision ?? 'Aucune',
                    'notes' => $seance->notes ?? 'Aucune'
                ]
            ];
        }
        
        // Statistiques
        $stats = [
            'total' => $seances->count(),
            'programmees' => $seances->where('statut', 'programmee')->count(),
            'realisees' => $seances->where('statut', 'realisee')->count(),
            'reportees' => $seances->where('statut', 'reportee')->count(),
            'a_venir' => $seances->where('date_seance', '>=', now())->count()
        ];
        
        return view('calendrier.index', compact('events', 'stats'));
    }
    
    /**
     * Récupérer les détails d'une séance (AJAX)
     */
    public function getSeanceDetails($id)
    {
        $seance = Seance::with(['dossier', 'stade'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'seance' => [
                'id' => $seance->id,
                'date_seance' => $seance->date_seance->format('d/m/Y H:i'),
                'description' => $seance->description,
                'decision' => $seance->decision ?? 'Aucune décision enregistrée',
                'notes' => $seance->notes ?? 'Aucune note',
                'lieu' => $seance->lieu ?? 'Non spécifié',
                'statut' => $seance->statut,
                'statut_label' => $seance->statut === 'programmee' ? 'Programmée' : ($seance->statut === 'realisee' ? 'Réalisée' : 'Reportée'),
                'dossier' => [
                    'numero' => $seance->dossier->numero_dossier,
                    'affaire' => $seance->dossier->affaire
                ],
                'stade' => [
                    'type' => $seance->stade->type ?? 'Non défini'
                ]
            ]
        ]);
    }
}