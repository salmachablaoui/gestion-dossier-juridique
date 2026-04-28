<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dossier;
use App\Models\Honoraire;
use App\Models\Seance;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Si c'est un juriste, afficher le dashboard juriste
        if ($user->role === 'juriste') {
            return $this->juristeDashboard();
        }
        
        // Dashboard par défaut pour admin et responsable_scan
        return view('dashboard.index');
    }
    
    /**
     * Dashboard spécifique pour les juristes
     */
    private function juristeDashboard()
    {
        $user = Auth::user();
        
        // Statistiques des dossiers
        $stats = [
            'total_dossiers' => Dossier::where('created_by', $user->id)->count(),
            'dossiers_encours' => Dossier::where('created_by', $user->id)->where('statut', 'en_cours')->count(),
            'dossiers_clotures' => Dossier::where('created_by', $user->id)->where('statut', 'cloture')->count(),
            'honoraires_restants' => Honoraire::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->sum('reste_a_payer')
        ];
        
        // Derniers dossiers
        $derniersDossiers = Dossier::where('created_by', $user->id)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
        
        // Échéances (séances à venir)
        $echeances = Seance::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })
            ->where('date_seance', '>=', now())
            ->where('statut', 'programmee')
            ->orderBy('date_seance', 'asc')
            ->limit(5)
            ->get()
            ->map(function($seance) {
                return [
                    'dossier' => $seance->dossier->numero_dossier,
                    'description' => $seance->description,
                    'date' => $seance->date_seance->format('d/m/Y H:i')
                ];
            });
        
        // Honoraires en attente
        $honorairesEnAttente = Honoraire::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })
            ->where('statut', '!=', 'paye')
            ->orderBy('date_limite', 'asc')
            ->limit(5)
            ->get();
        
        // Données pour les graphiques
        // Évolution mensuelle (6 derniers mois)
        $evolutionLabels = [];
        $evolutionData = [];
        for ($i = 5; $i >= 0; $i--) {
            $mois = now()->subMonths($i);
            $evolutionLabels[] = $mois->format('M');
            $evolutionData[] = Dossier::where('created_by', $user->id)
                ->whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
        }
        
        // Répartition par stade
        $stadesRepartition = [
            Dossier::where('created_by', $user->id)->where('stade', 'premiere_instance')->count(),
            Dossier::where('created_by', $user->id)->where('stade', 'appel')->count(),
            Dossier::where('created_by', $user->id)->where('stade', 'cassation')->count(),
            Dossier::where('created_by', $user->id)->where('statut', 'cloture')->count()
        ];
        
        return view('dashboard.jurist', compact(
            'stats',
            'derniersDossiers',
            'echeances',
            'honorairesEnAttente',
            'evolutionLabels',
            'evolutionData',
            'stadesRepartition'
        ));
    }
}