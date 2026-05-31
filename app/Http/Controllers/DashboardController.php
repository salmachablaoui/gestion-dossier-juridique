<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dossier;
use App\Models\Honoraire;
use App\Models\Seance;
use App\Models\Document;
use App\Models\Stade;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Dashboard pour le juriste
        if ($user->role === 'juriste') {
            return $this->juristeDashboard();
        }
        
        // Dashboard pour le responsable scan
        if ($user->role === 'responsable_scan') {
            return $this->scanDashboard();
        }
        
        // Dashboard pour l'admin
        return $this->adminDashboard();
    }
    
    /**
     * Dashboard spécifique pour les juristes
     */
    private function juristeDashboard()
    {
        $user = Auth::user();
        
        // Récupérer les IDs des dossiers du juriste
        $dossierIds = Dossier::where('created_by', $user->id)->pluck('id');
        
        $stats = [
            'total_dossiers' => Dossier::where('created_by', $user->id)->count(),
            'dossiers_encours' => Dossier::where('created_by', $user->id)->where('statut', 'en_cours')->count(),
            'dossiers_clotures' => Dossier::where('created_by', $user->id)->where('statut', 'cloture')->count(),
            'documents_traites' => Document::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->where('statut_document', 'valide')->count(),
            'honoraires_restants' => Honoraire::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->sum('reste_a_payer')
        ];
        
        $derniersDossiers = Dossier::where('created_by', $user->id)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
        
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
        
        $honorairesEnAttente = Honoraire::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })
            ->where('statut', '!=', 'paye')
            ->orderBy('date_limite', 'asc')
            ->limit(5)
            ->get();
        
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
        
        // CORRECTION: Remplacer l'ancien champ 'stade' par la relation avec la table stades
        // Récupérer le dernier stade de chaque dossier et compter par type
        $premiereInstanceCount = 0;
        $appelCount = 0;
        $cassationCount = 0;
        
        foreach ($dossierIds as $dossierId) {
            $dernierStade = Stade::where('dossier_id', $dossierId)
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($dernierStade) {
                if ($dernierStade->type === 'premiere_instance') {
                    $premiereInstanceCount++;
                } elseif ($dernierStade->type === 'appel') {
                    $appelCount++;
                } elseif ($dernierStade->type === 'cassation') {
                    $cassationCount++;
                }
            } else {
                // Si aucun stade, considérer comme première instance
                $premiereInstanceCount++;
            }
        }
        
        $clotureCount = Dossier::where('created_by', $user->id)
            ->where('statut', 'cloture')
            ->count();
        
        $stadesRepartition = [
            $premiereInstanceCount,
            $appelCount,
            $cassationCount,
            $clotureCount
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
    
    /**
     * Dashboard spécifique pour le responsable scan
     */
    private function scanDashboard()
    {
        $stats = [
            'total_dossiers' => Dossier::count(),
            'dossiers_encours' => Dossier::where('statut', 'en_cours')->count(),
            'dossiers_termines' => Dossier::where('statut', 'cloture')->count(),
            'documents_traites' => Document::where('statut_document', 'valide')->count(),
            'documents_brouillon' => Document::where('statut_document', 'brouillon')->count(),
            'documents_soumis' => Document::where('statut_document', 'soumis')->count(),
            'documents_rejetes' => Document::where('statut_validation', 'rejete')->count(),
        ];
        
        $derniersDocuments = Document::with(['dossier', 'scanneur'])
            ->where('statut_document', '!=', 'brouillon')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $dossiersAttente = Dossier::whereHas('documents', function($q) {
            $q->where('statut_document', 'brouillon');
        })->withCount(['documents as en_attente_count' => function($q) {
            $q->where('statut_document', 'brouillon');
        }])->limit(5)->get();
        
        $documentsRejetes = Document::with(['dossier'])
            ->where('statut_validation', 'rejete')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
        
        $evolutionLabels = [];
        $evolutionDataBrouillon = [];
        $evolutionDataSoumis = [];
        $evolutionDataValides = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $mois = now()->subMonths($i);
            $evolutionLabels[] = $mois->format('M Y');
            
            $evolutionDataBrouillon[] = Document::where('statut_document', 'brouillon')
                ->whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
                
            $evolutionDataSoumis[] = Document::where('statut_document', 'soumis')
                ->whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
                
            $evolutionDataValides[] = Document::where('statut_document', 'valide')
                ->whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
        }
        
        $typesRepartition = [
            'Lettre designation' => Document::where('type_document', 'lettre_designation')->count(),
            'Mise en demeure' => Document::where('type_document', 'mise_en_demeure')->count(),
            'Requete' => Document::where('type_document', 'requete')->count(),
            'Jugement' => Document::where('type_document', 'jugement')->count(),
            'Detention PV' => Document::where('type_document', 'detention_pv')->count(),
            'Devis' => Document::where('type_document', 'devis')->count(),
            'Facture' => Document::where('type_document', 'facture')->count(),
            'Acte service' => Document::where('type_document', 'acte_service')->count(),
        ];
        
        return view('dashboard.scan', compact(
            'stats',
            'derniersDocuments',
            'dossiersAttente',
            'documentsRejetes',
            'evolutionLabels',
            'evolutionDataBrouillon',
            'evolutionDataSoumis',
            'evolutionDataValides',
            'typesRepartition'
        ));
    }

    /**
     * Dashboard spécifique pour l'administrateur
     */
    private function adminDashboard()
    {
        // Statistiques globales
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_dossiers' => \App\Models\Dossier::count(),
            'avocats_actifs' => \App\Models\Avocat::where('statut', 'actif')->count(),
            'total_honoraires' => \App\Models\Honoraire::sum('montant_total'),
        ];
        
        // Derniers utilisateurs inscrits
        $derniersUtilisateurs = \App\Models\User::orderBy('created_at', 'desc')->limit(5)->get();
        
        // Derniers dossiers créés
        $derniersDossiers = \App\Models\Dossier::with('createur')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Répartition des utilisateurs par rôle
        $usersRepartition = [
            \App\Models\User::where('role', 'admin')->count(),
            \App\Models\User::where('role', 'juriste')->count(),
            \App\Models\User::where('role', 'responsable_scan')->count(),
        ];
        
        // Évolution des dossiers (6 derniers mois)
        $evolutionLabels = [];
        $evolutionData = [];
        for ($i = 5; $i >= 0; $i--) {
            $mois = now()->subMonths($i);
            $evolutionLabels[] = $mois->format('M Y');
            $evolutionData[] = \App\Models\Dossier::whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
        }
        
        // Activités récentes (simulées - à adapter selon votre système de logs)
        $activitesRecentes = [
            [
                'action' => 'Nouvel utilisateur',
                'description' => 'Inscription de Jean Dupont (Juriste)',
                'date' => now()->subHours(2)->format('H:i')
            ],
            [
                'action' => 'Dossier cree',
                'description' => 'Dossier ANP-2024-045 cree',
                'date' => now()->subHours(5)->format('H:i')
            ],
            [
                'action' => 'Document scanne',
                'description' => 'Requete scannee pour dossier ANP-2024-042',
                'date' => now()->subDay()->format('d/m/Y H:i')
            ],
        ];
        
        return view('dashboard.admin', compact(
            'stats',
            'derniersUtilisateurs',
            'derniersDossiers',
            'usersRepartition',
            'evolutionLabels',
            'evolutionData',
            'activitesRecentes'
        ));
    }
}