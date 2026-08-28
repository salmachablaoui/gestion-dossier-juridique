<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Stade;
use App\Models\Seance;
use App\Models\Avocat;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuiviDossierController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Dossier::with(['avocat', 'stades']);
        
        // Restriction pour les juristes
        if ($user->role === 'juriste') {
            $query->where('created_by', $user->id);
        }
        
        // Filtre par avocat
        if ($request->filled('avocat_id')) {
            $query->where('avocat_id', $request->avocat_id);
        }
        
        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        // Filtre par recherche (numéro dossier ou affaire)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%");
            });
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Conserver les paramètres de filtre dans la pagination
        $dossiers->appends($request->all());
        
        // Récupérer la liste des avocats pour le filtre
        $avocats = Avocat::orderBy('nom')->get();
        
        return view('suivi.index', compact('dossiers', 'avocats'));
    }

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'stades.seances'])->findOrFail($id);
        
        $this->initializeOrUpdateStades($dossier);
        $dossier->load(['avocat', 'stades.seances']);
        
        $stades = [
            'premiere_instance' => $dossier->stades->where('type', 'premiere_instance')->first(),
            'appel' => $dossier->stades->where('type', 'appel')->first(),
            'cassation' => $dossier->stades->where('type', 'cassation')->first()
        ];
        
        $stadeActuel = $dossier->stades->where('statut', 'en_cours')->first();
        if (!$stadeActuel && $dossier->statut !== 'cloture') {
            $stadeActuel = $dossier->stades->where('statut', 'en_attente')->first();
        }
        
        return view('suivi.show', compact('dossier', 'stades', 'stadeActuel'));
    }

    public function createSeance($stadeId)
    {
        $stade = Stade::with('dossier')->findOrFail($stadeId);
        
        if ($stade->statut !== 'en_cours') {
            return redirect()->back()->with('error', 'Ce stade n\'est pas en cours.');
        }
        
        return view('suivi.seances.create', compact('stade'));
    }

    public function editSeance($seanceId)
    {
        $seance = Seance::with(['stade.dossier'])->findOrFail($seanceId);
        return view('suivi.seances.edit', compact('seance'));
    }

    private function initializeOrUpdateStades($dossier)
    {
        $stadesTypes = [
            'premiere_instance' => ['ordre' => 1, 'label' => 'Première instance'],
            'appel' => ['ordre' => 2, 'label' => 'Appel'],
            'cassation' => ['ordre' => 3, 'label' => 'Cassation']
        ];
        
        $existingStades = $dossier->stades()->get()->keyBy('type');
        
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
        
        foreach ($stadesTypes as $type => $info) {
            $existing = $existingStades->get($type);
            
            if (!$existing) {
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
            return redirect()->route('suivi.show', $stade->dossier_id)
                ->with('error', 'Ce stade n\'est pas en cours.');
        }
        
        $seance = Seance::create([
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

        // ============================================================
        // NOTIFICATION : Nouvelle séance créée
        // ============================================================
        $this->notificationService->notifySeanceCreated($seance);
        
        return redirect()->route('suivi.show', $stade->dossier_id)
            ->with('success', 'Séance ajoutée avec succès');
    }

    public function updateSeance(Request $request, $seanceId)
    {
        // Charger la séance avec sa relation stade pour récupérer dossier_id
        $seance = Seance::with('stade')->findOrFail($seanceId);

        // Validation selon le statut
        $rules = [
            'date_seance' => 'required|date',
            'description' => 'required|string',
            'statut'      => 'required|in:programmee,realisee,reportee',
        ];

        if ($request->statut === 'realisee') {
            $rules['jugement']         = 'required|string|min:10';
            $rules['pieces_jointes.*'] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';

        } elseif ($request->statut === 'reportee') {
            $rules['nouvelle_date'] = 'required|date|after:today';
            $rules['motif_report']  = 'required|string|min:3';

        } else {
            // programmee
            $rules['lieu']     = 'nullable|string|max:255';
            $rules['heure']    = 'nullable|string';
            $rules['decision'] = 'nullable|string';
            $rules['notes']    = 'nullable|string';
        }

        $request->validate($rules);

        // Récupérer dossier_id de façon sûre
        $dossierId = $seance->dossier_id
            ?? optional($seance->stade)->dossier_id;

        if (!$dossierId) {
            return redirect()->route('suivi.index')
                ->with('error', 'Impossible de retrouver le dossier associé.');
        }

        try {
            $updateData = [
                'description' => $request->description,
                'statut'      => $request->statut,
            ];

            // Statut : REALISEE
            if ($request->statut === 'realisee') {

                $updateData['jugement']         = $request->jugement;
                $updateData['date_realisation'] = now();
                $updateData['date_seance']      = $request->date_seance;

                // Conserver les anciennes pièces + ajouter les nouvelles
                if ($request->hasFile('pieces_jointes')) {
                    $piecesJointes = $seance->pieces_jointes ?? [];
                    foreach ($request->file('pieces_jointes') as $file) {
                        $path = $file->store(
                            'pieces_jointes/seances/' . $seanceId,
                            'public'
                        );
                        if ($path) {
                            $piecesJointes[] = $path;
                        }
                    }
                    $updateData['pieces_jointes'] = $piecesJointes;
                }

            // Statut : REPORTEE
            } elseif ($request->statut === 'reportee') {

                $updateData['date_seance']         = $request->nouvelle_date;
                $updateData['motif_report']        = $request->motif_report;
                $updateData['motif_report_detail'] = $request->motif_report_detail ?? null;
                $updateData['date_report']         = now();
                $updateData['reporte_par']         = Auth::id();

            // Statut : PROGRAMMEE
            } else {

                $updateData['date_seance'] = $request->date_seance;
                $updateData['lieu']        = $request->lieu;
                $updateData['heure']       = $request->heure;
                $updateData['decision']    = $request->decision;
                $updateData['notes']       = $request->notes;
            }

            $seance->update($updateData);

            // ============================================================
            // NOTIFICATION : Séance modifiée
            // ============================================================
            $this->notificationService->notifySeanceUpdated($seance, Auth::user());

            return redirect()->route('suivi.show', $dossierId)
                ->with('success', 'Séance mise à jour avec succès.');

        } catch (\Exception $e) {
            \Log::error('Erreur updateSeance [ID=' . $seanceId . ']: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function deleteSeance($seanceId)
    {
        $seance = Seance::findOrFail($seanceId);
        $dossierId = $seance->dossier_id;
        $seance->delete();
        
        return redirect()->route('suivi.show', $dossierId)
            ->with('success', 'Séance supprimée avec succès');
    }
    
    public function completeStade($stadeId)
    {
        $stade = Stade::findOrFail($stadeId);
        $dossier = $stade->dossier;
        
        if ($stade->statut !== 'en_cours') {
            return response()->json(['success' => false, 'message' => 'Ce stade n\'est pas en cours']);
        }
        
        $stade->update([
            'statut' => 'termine',
            'date_fin' => now()
        ]);
        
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
            'motif_suspension' => $request->motif_suspension,
            'date_suspension' => now()
        ]);
        
        return redirect()->route('suivi.show', $dossier->id)
            ->with('success', 'Dossier suspendu avec succès');
    }
    
    public function reprendreDossier($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        $dossier->update([
            'statut' => 'en_cours',
            'motif_suspension' => null,
            'date_suspension' => null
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
        
        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();
        if ($stadeActuel) {
            $stadeActuel->update([
                'statut' => 'termine',
                'date_fin' => now()
            ]);
        }

        // ============================================================
        // NOTIFICATION : Dossier clôturé
        // ============================================================
        $this->notificationService->notifyDossierClosed($dossier, Auth::user());
        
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
        
        $dernierStadeNonTermine = $dossier->stades()
            ->where('statut', '!=', 'termine')
            ->orderBy('created_at', 'desc')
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

    public function deletePieceJointe($seanceId, $index)
    {
        $seance = Seance::findOrFail($seanceId);
        $pieces = $seance->pieces_jointes ?? [];
        
        if (isset($pieces[$index])) {
            // Supprimer le fichier physique
            if (Storage::disk('public')->exists($pieces[$index])) {
                Storage::disk('public')->delete($pieces[$index]);
            }
            
            // Supprimer de la liste
            unset($pieces[$index]);
            $seance->pieces_jointes = array_values($pieces);
            $seance->save();
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false, 'message' => 'Pièce jointe non trouvée'], 404);
    }
}