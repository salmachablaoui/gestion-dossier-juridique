<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Stade;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuiviDossierController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Dossier::with(['avocat', 'stades']);
        
        if ($user->role === 'juriste') {
            $query->where('created_by', $user->id);
        }
        
        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%");
            });
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('suivi.index', compact('dossiers'));
    }

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'stades.seances'])->findOrFail($id);
        
        // Initialiser ou mettre à jour les stades
        $this->initializeOrUpdateStades($dossier);
        $dossier->load(['avocat', 'stades.seances']);
        
        // Organiser les stades par type
        $stades = [
            'premiere_instance' => $dossier->stades->where('type', 'premiere_instance')->first(),
            'appel' => $dossier->stades->where('type', 'appel')->first(),
            'cassation' => $dossier->stades->where('type', 'cassation')->first()
        ];
        
        // Déterminer le stade actuel (le premier non terminé)
        $stadeActuel = $dossier->stades->where('statut', 'en_cours')->first();
        if (!$stadeActuel && $dossier->statut !== 'cloture') {
            $stadeActuel = $dossier->stades->where('statut', 'en_attente')->first();
        }
        
        return view('suivi.show', compact('dossier', 'stades', 'stadeActuel'));
    }
    
    private function initializeOrUpdateStades($dossier)
    {
        $stadesTypes = [
            'premiere_instance' => ['ordre' => 1, 'label' => 'Première instance'],
            'appel' => ['ordre' => 2, 'label' => 'Appel'],
            'cassation' => ['ordre' => 3, 'label' => 'Cassation']
        ];
        
        $existingStades = $dossier->stades()->get()->keyBy('type');
        
        // Déterminer le stade à activer
        $stadeActif = null;
        foreach ($stadesTypes as $type => $info) {
            $stade = $existingStades->get($type);
            if ($stade && $stade->statut === 'en_cours') {
                $stadeActif = $type;
                break;
            }
            if (!$stade && !$stadeActif) {
                $stadeActif = $type;
                break;
            }
            if ($stade && $stade->statut !== 'termine' && !$stadeActif) {
                $stadeActif = $type;
                break;
            }
        }
        
        // Créer ou mettre à jour les stades
        foreach ($stadesTypes as $type => $info) {
            $existing = $existingStades->get($type);
            
            if (!$existing) {
                // Créer le stade
                $statut = 'en_attente';
                $date_debut = null;
                
                if ($type === $stadeActif) {
                    $statut = 'en_cours';
                    $date_debut = now();
                } elseif ($this->isStadePrecedent($type, $stadeActif)) {
                    $statut = 'termine';
                    $date_debut = $dossier->date_creation;
                    $date_fin = now();
                }
                
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => $type,
                    'statut' => $statut,
                    'date_debut' => $date_debut,
                    'date_fin' => ($statut === 'termine') ? now() : null,
                    'observations' => $statut === 'en_cours' ? "Stade {$info['label']} démarré" : null,
                    'ordre' => $info['ordre']
                ]);
            }
        }
    }
    
    private function isStadePrecedent($type, $currentStade)
    {
        $order = [
            'premiere_instance' => 1,
            'appel' => 2,
            'cassation' => 3
        ];
        
        return isset($order[$type]) && isset($order[$currentStade]) && $order[$type] < $order[$currentStade];
    }

    public function getSeanceData($seanceId)
    {
        $seance = Seance::with('stade')->findOrFail($seanceId);
        return response()->json(['seance' => $seance]);
    }

    public function addSeance(Request $request, $stadeId)
    {
        $request->validate([
            'date_seance' => 'required|date',
            'description' => 'required|string',
            'decision' => 'nullable|string',
            'notes' => 'nullable|string',
            'lieu' => 'nullable|string',
            'heure' => 'nullable|string'
        ]);
        
        $stade = Stade::findOrFail($stadeId);
        
        if ($stade->statut !== 'en_cours') {
            return redirect()->back()->with('error', 'Ce stade n\'est pas en cours.');
        }
        
        Seance::create([
            'stade_id' => $stadeId,
            'dossier_id' => $stade->dossier_id,
            'date_seance' => $request->date_seance,
            'heure' => $request->heure,
            'lieu' => $request->lieu,
            'description' => $request->description,
            'decision' => $request->decision,
            'notes' => $request->notes,
            'statut' => 'programmee'
        ]);
        
        return redirect()->back()->with('success', 'Séance ajoutée avec succès');
    }

    public function updateSeance(Request $request, $seanceId)
    {
        $seance = Seance::findOrFail($seanceId);
        
        $request->validate([
            'date_seance' => 'required|date',
            'description' => 'required|string',
            'decision' => 'nullable|string',
            'notes' => 'nullable|string',
            'lieu' => 'nullable|string',
            'heure' => 'nullable|string',
            'statut' => 'required|in:programmee,realisee,reportee'
        ]);
        
        $seance->update([
            'date_seance' => $request->date_seance,
            'heure' => $request->heure,
            'lieu' => $request->lieu,
            'description' => $request->description,
            'decision' => $request->decision,
            'notes' => $request->notes,
            'statut' => $request->statut
        ]);
        
        return redirect()->back()->with('success', 'Séance mise à jour avec succès');
    }
    
    public function deleteSeance($seanceId)
    {
        $seance = Seance::findOrFail($seanceId);
        $seance->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function completeStade($stadeId)
    {
        $stade = Stade::findOrFail($stadeId);
        $dossier = $stade->dossier;
        
        if ($stade->statut !== 'en_cours') {
            return response()->json(['success' => false, 'message' => 'Ce stade n\'est pas en cours']);
        }
        
        // Terminer le stade actuel
        $stade->update([
            'statut' => 'termine',
            'date_fin' => now()
        ]);
        
        // Passer au stade suivant
        $nextStade = $this->getNextStade($stade->type);
        if ($nextStade) {
            $nextStadeObj = $dossier->stades()->where('type', $nextStade)->first();
            if ($nextStadeObj && $nextStadeObj->statut === 'en_attente') {
                $nextStadeObj->update([
                    'statut' => 'en_cours',
                    'date_debut' => now()
                ]);
            }
        } else {
            // Si c'était le dernier stade, clôturer le dossier
            $dossier->update([
                'statut' => 'cloture',
                'date_cloture' => now()
            ]);
        }
        
        return response()->json(['success' => true]);
    }
    
    private function getNextStade($currentStade)
    {
        $order = [
            'premiere_instance' => 'appel',
            'appel' => 'cassation',
            'cassation' => null
        ];
        return $order[$currentStade] ?? null;
    }

    public function suspendreDossier(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $request->validate([
            'motif_suspension' => 'required|string'
        ]);
        
        $dossier->update([
            'statut' => 'suspendu',
            'notes' => ($dossier->notes ? $dossier->notes . "\n\n" : '') . 
                       "[SUSPENSION] " . now()->format('d/m/Y H:i') . " - Motif: " . $request->motif_suspension
        ]);
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier suspendu avec succès');
    }
    
    public function reprendreDossier($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $dossier->update([
            'statut' => 'en_cours'
        ]);
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier repris avec succès');
    }

    public function cloturer(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $request->validate([
            'date_cloture' => 'required|date',
            'motif_cloture' => 'nullable|string',
            'decision_finale' => 'nullable|string'
        ]);
        
        $dossier->update([
            'statut' => 'cloture',
            'date_cloture' => $request->date_cloture,
            'motif_cloture' => $request->motif_cloture,
            'decision_finale' => $request->decision_finale
        ]);
        
        // Terminer le stade actuel s'il existe
        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();
        if ($stadeActuel) {
            $stadeActuel->update([
                'statut' => 'termine',
                'date_fin' => now()
            ]);
        }
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier clôturé avec succès');
    }
    
    public function reouvrir($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $dossier->update([
            'statut' => 'en_cours',
            'date_cloture' => null,
            'motif_cloture' => null
        ]);
        
        // Réactiver le dernier stade non terminé
        $dernierStadeNonTermine = $dossier->stades()
            ->where('statut', '!=', 'termine')
            ->orderBy('ordre', 'desc')
            ->first();
            
        if ($dernierStadeNonTermine) {
            $dernierStadeNonTermine->update([
                'statut' => 'en_cours',
                'date_fin' => null
            ]);
        }
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier réouvert avec succès');
    }
}