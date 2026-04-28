<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Stade;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuiviDossierController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $dossiers = Dossier::with(['avocat', 'stades'])->orderBy('created_at', 'desc')->paginate(10);
        } elseif ($user->role === 'juriste') {
            $dossiers = Dossier::where('created_by', $user->id)
                ->with(['avocat', 'stades'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $dossiers = Dossier::with(['avocat', 'stades'])->orderBy('created_at', 'desc')->paginate(10);
        }
        
        return view('suivi.index', compact('dossiers'));
    }

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'stades.seances'])->findOrFail($id);
        
        $this->initializeStades($dossier);
        $dossier->load(['avocat', 'stades.seances']);
        
        $stades = [
            'premiere_instance' => $dossier->stades->where('type', 'premiere_instance')->first(),
            'appel' => $dossier->stades->where('type', 'appel')->first(),
            'cassation' => $dossier->stades->where('type', 'cassation')->first()
        ];
        
        return view('suivi.show', compact('dossier', 'stades'));
    }
    
    private function initializeStades($dossier)
    {
        $stadesTypes = ['premiere_instance', 'appel', 'cassation'];
        $currentStade = $dossier->stade;
        
        foreach ($stadesTypes as $type) {
            $existingStade = $dossier->stades()->where('type', $type)->first();
            
            if (!$existingStade) {
                $statut = 'en_attente';
                $date_debut = null;
                
                if ($type === $currentStade) {
                    $statut = 'en_cours';
                    $date_debut = now();
                } elseif ($this->isStadePrecedent($type, $currentStade)) {
                    $statut = 'termine';
                    $date_debut = now()->subDays(30);
                }
                
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => $type,
                    'statut' => $statut,
                    'date_debut' => $date_debut,
                    'date_fin' => ($statut === 'termine') ? now() : null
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
        $seance = Seance::findOrFail($seanceId);
        return response()->json(['seance' => $seance]);
    }

    public function addSeance(Request $request, $stadeId)
    {
        $request->validate([
            'date_seance' => 'required|date',
            'description' => 'required|string',
            'decision' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);
        
        $stade = Stade::findOrFail($stadeId);
        
        if ($stade->statut !== 'en_cours') {
            return redirect()->back()->with('error', 'Ce stade n\'est pas en cours. Vous ne pouvez pas ajouter de séance.');
        }
        
        Seance::create([
            'stade_id' => $stadeId,
            'dossier_id' => $stade->dossier_id,
            'date_seance' => $request->date_seance,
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
            'statut' => 'required|in:programmee,realisee,reportee'
        ]);
        
        $seance->update([
            'date_seance' => $request->date_seance,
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
        
        return redirect()->back()->with('success', 'Séance supprimée avec succès');
    }
    
    public function completeStade($stadeId)
    {
        $stade = Stade::findOrFail($stadeId);
        $dossier = $stade->dossier;
        
        if ($dossier->stade !== $stade->type) {
            return response()->json(['success' => false, 'message' => 'Ce n\'est pas le stade actuel'], 400);
        }
        
        // Vérifier s'il y a des séances non terminées (optionnel)
        $hasPendingSeances = $stade->seances()->where('statut', '!=', 'realisee')->exists();
        
        $stade->update([
            'statut' => 'termine',
            'date_fin' => now()
        ]);
        
        $nextStade = $this->getNextStade($stade->type);
        if ($nextStade) {
            $nextStadeObj = $dossier->stades()->where('type', $nextStade)->first();
            if ($nextStadeObj) {
                $nextStadeObj->update([
                    'statut' => 'en_cours',
                    'date_debut' => now()
                ]);
                $dossier->update(['stade' => $nextStade]);
            }
        } else {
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


    public function cloturer(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $request->validate([
            'date_cloture' => 'required|date',
            'motif_cloture' => 'nullable|string',
            'decision_finale' => 'nullable|string'
        ]);
        
        // Mettre à jour le dossier
        $dossier->update([
            'statut' => 'cloture',
            'date_cloture' => $request->date_cloture,
            'motif_cloture' => $request->motif_cloture,
            'decision_finale' => $request->decision_finale
        ]);
        
        // Terminer le stade actuel s'il n'est pas déjà terminé
        $stadeActuel = $dossier->stades()->where('type', $dossier->stade)->first();
        if ($stadeActuel && $stadeActuel->statut !== 'termine') {
            $stadeActuel->update([
                'statut' => 'termine',
                'date_fin' => now()
            ]);
        }
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier clôturé avec succès');
    }
}