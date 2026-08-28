<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Honoraire;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HonoraireController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    // ─── Index ───────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Honoraire::with(['dossier', 'avocat']);

        // ── Filtres ──────────────────────────────────────────────────────────
        // Filtre par recherche (numéro dossier ou affaire)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('dossier', function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%");
            });
        }

        // Filtre par avocat
        if ($request->filled('avocat_id')) {
            $query->where('avocat_id', $request->avocat_id);
        }

        // Filtre par statut de paiement
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // ── Rôle ─────────────────────────────────────────────────────────────
        if ($user->role === 'admin') {
            $honoraires = $query->orderBy('created_at', 'desc')->paginate(10);
        } elseif ($user->role === 'juriste') {
            $query->whereHas('dossier', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
            $honoraires = $query->orderBy('created_at', 'desc')->paginate(10);
        } else {
            $honoraires = $query->orderBy('created_at', 'desc')->paginate(10);
        }

        // ── Statistiques ─────────────────────────────────────────────────────
        $stats = [
            'total_honoraires' => Honoraire::sum('montant_total'),
            'total_paye'       => Honoraire::sum('montant_paye'),
            'total_impaye'     => Honoraire::sum('montant_total') - Honoraire::sum('montant_paye'),
            'encours_paiement' => Honoraire::where('statut', 'partiel')->count(),
        ];

        // ── Liste des avocats pour le filtre ────────────────────────────────
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();

        return view('honoraires.index', compact('honoraires', 'stats', 'avocats'));
    }

    // ─── Create ──────────────────────────────────────────────────────────────

    public function create($dossierId = null)
    {
        $tousDossiers = Dossier::with(['avocat', 'honoraire'])
            ->orderBy('created_at', 'desc')
            ->get();

        $dossiersLibres        = $tousDossiers->whereNull('honoraire');
        $dossiersAvecHonoraire = $tousDossiers->whereNotNull('honoraire');

        $avocats         = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $selectedDossier = $dossierId ? Dossier::with('avocat')->find($dossierId) : null;

        if ($selectedDossier && $selectedDossier->honoraire) {
            return redirect()
                ->route('honoraires.edit', $selectedDossier->honoraire->id)
                ->with('info', 'Ce dossier a déjà un honoraire. Vous pouvez le modifier ici.');
        }

        return view('honoraires.create', compact(
            'dossiersLibres',
            'dossiersAvecHonoraire',
            'avocats',
            'selectedDossier'
        ));
    }

    // ─── Store ───────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'dossier_id'    => 'required|exists:dossiers,id',
            'avocat_id'     => 'nullable|exists:avocats,id',
            'montant_total' => 'required|numeric|min:0',
            'date_limite'   => 'nullable|date',
            'notes'         => 'nullable|string',
        ]);

        $existant = Honoraire::where('dossier_id', $request->dossier_id)->first();
        if ($existant) {
            return redirect()
                ->route('honoraires.edit', $existant->id)
                ->with('info', 'Un honoraire existe déjà pour ce dossier. Vous pouvez le modifier ici.');
        }

        $montantTotal = (float) $request->montant_total;

        $honoraire = Honoraire::create([
            'dossier_id'                => $request->dossier_id,
            'avocat_id'                 => $request->avocat_id,
            'montant_total'             => $montantTotal,
            'montant_paye'              => 0,
            'reste_a_payer'             => $montantTotal,
            'statut'                    => 'impaye',
            'date_limite'               => $request->date_limite,
            'notes'                     => $request->notes,
            // PI actif par défaut, Appel et Cassation inactifs
            'statut_premiere_instance'  => 'impaye',
            'statut_appel'              => 'inactif',
            'statut_cassation'          => 'inactif',
            'paye_premiere_instance_t1' => 0,
            'paye_premiere_instance_t2' => 0,
            'paye_appel_t1'             => 0,
            'paye_appel_t2'             => 0,
            'paye_cassation_t1'         => 0,
            'paye_cassation_t2'         => 0,
        ]);

        // montant_premiere_instance = montant_total (T1=50%, T2=50%)
        $honoraire->calculerMontantsParStade();

        // ============================================================
        // NOTIFICATION : Nouvel honoraire créé
        // ============================================================
        $this->notificationService->notifyHonoraireCreated($honoraire);

        $t1PI = number_format($honoraire->getMontantTranche('premiere_instance'), 2);

        return redirect()
            ->route('honoraires.edit', $honoraire->id)
            ->with('success', "Honoraire créé avec succès. Première tranche à payer : {$t1PI} DH (T1 — Première instance)");
    }

    // ─── Show ────────────────────────────────────────────────────────────────

    public function show($id)
    {
        $honoraire = Honoraire::with(['dossier', 'avocat'])->findOrFail($id);
        return view('honoraires.show', compact('honoraire'));
    }

    // ─── Edit ────────────────────────────────────────────────────────────────

    public function edit($id)
    {
        $honoraire = Honoraire::with(['dossier', 'avocat'])->findOrFail($id);
        $dossiers  = Dossier::with('avocat')->orderBy('created_at', 'desc')->get();
        $avocats   = Avocat::where('statut', 'actif')->orderBy('nom')->get();

        return view('honoraires.edit', compact('honoraire', 'dossiers', 'avocats'));
    }

    // ─── Update ──────────────────────────────────────────────────────────────

    public function update(Request $request, $id)
    {
        $honoraire = Honoraire::findOrFail($id);

        $request->validate([
            'dossier_id'    => 'required|exists:dossiers,id',
            'avocat_id'     => 'nullable|exists:avocats,id',
            'montant_total' => 'required|numeric|min:0',
            'date_limite'   => 'nullable|date',
            'notes'         => 'nullable|string',
        ]);

        $honoraire->update([
            'dossier_id'    => $request->dossier_id,
            'avocat_id'     => $request->avocat_id,
            'montant_total' => $request->montant_total,
            'date_limite'   => $request->date_limite,
            'notes'         => $request->notes,
        ]);

        // Recalcule les montants par stade selon le nouveau total
        $honoraire->calculerMontantsParStade();
        $honoraire->recalculerTotal();

        return redirect()->route('honoraires.index')
            ->with('success', 'Honoraire mis à jour avec succès');
    }

    // ─── Destroy ─────────────────────────────────────────────────────────────

    public function destroy($id)
    {
        Honoraire::findOrFail($id)->delete();
        return redirect()->route('honoraires.index')
            ->with('success', 'Honoraire supprimé avec succès');
    }

    // ─── Activer stade suivant ───────────────────────────────────────────────

    /**
     * Activé quand le dossier passe à un stade supérieur.
     * La T2 du stade précédent devient non-payable automatiquement.
     *
     * Route : POST /honoraires/{id}/activer-stade/{stade}
     */
    public function activerStade(Request $request, $id, $stade)
    {
        $stadesValides = ['appel', 'cassation'];

        if (!in_array($stade, $stadesValides)) {
            return response()->json(['success' => false, 'message' => 'Stade invalide'], 400);
        }

        $honoraire = Honoraire::findOrFail($id);

        // Vérifier que le stade précédent est bien actif
        $precedents      = ['appel' => 'premiere_instance', 'cassation' => 'appel'];
        $precedent       = $precedents[$stade];
        $statutPrecedent = "statut_{$precedent}";

        if ($honoraire->$statutPrecedent === 'inactif') {
            return response()->json([
                'success' => false,
                'message' => 'Le stade précédent n\'est pas encore actif',
            ], 400);
        }

        $resultat = $honoraire->activerStadeSuivant($stade);

        if (!$resultat) {
            return response()->json([
                'success' => false,
                'message' => 'Ce stade est déjà actif ou ne peut pas être activé',
            ], 400);
        }

        $labelsStades = [
            'appel'     => 'Appel',
            'cassation' => 'Cassation',
        ];

        $montantT1 = $honoraire->getMontantTranche($stade);

        // Recharger le modèle pour avoir les valeurs à jour
        $honoraire->refresh();

        return response()->json([
            'success'       => true,
            'message'       => 'Stade ' . $labelsStades[$stade] . ' activé. La T2 du stade précédent est annulée. Première tranche à payer : ' . number_format($montantT1, 2) . ' DH',
            'montant_paye'  => $honoraire->montant_paye,
            'reste_a_payer' => $honoraire->reste_a_payer,
            'statut'        => $honoraire->statut,
        ]);
    }

    // ─── Payer T1 d'un stade ─────────────────────────────────────────────────

    /**
     * Route : POST /honoraires/{id}/payer-t1/{stade}
     */
    public function payerT1(Request $request, $id, $stade)
    {
        $request->validate([
            'date_paiement' => 'required|date',
            'mode_paiement' => 'nullable|string',
            'reference'     => 'nullable|string',
        ]);

        $stadesValides = ['premiere_instance', 'appel', 'cassation'];
        if (!in_array($stade, $stadesValides)) {
            return response()->json(['success' => false, 'message' => 'Stade invalide'], 400);
        }

        $honoraire   = Honoraire::findOrFail($id);
        $montantPaye = $honoraire->payerT1($stade);

        if ($montantPaye === false) {
            return response()->json([
                'success' => false,
                'message' => 'La 1ère tranche est déjà payée ou le stade n\'est pas actif',
            ], 400);
        }

        $labelsStades = [
            'premiere_instance' => 'Première instance',
            'appel'             => 'Appel',
            'cassation'         => 'Cassation',
        ];

        $honoraire->refresh();

        // ============================================================
        // NOTIFICATION : Honoraire payé (T1)
        // ============================================================
        $this->notificationService->notifyHonorairePaid($honoraire, $montantPaye, Auth::user());

        return response()->json([
            'success'       => true,
            'message'       => 'Paiement de ' . number_format($montantPaye, 2) . ' DH enregistré (T1 - ' . $labelsStades[$stade] . ')',
            'montant_paye'  => $honoraire->montant_paye,
            'reste_a_payer' => $honoraire->reste_a_payer,
            'statut'        => $honoraire->statut,
        ]);
    }

    // ─── Payer T2 d'un stade ─────────────────────────────────────────────────

    /**
     * Route : POST /honoraires/{id}/payer-t2/{stade}
     *
     * La T2 ne peut être payée que si :
     * 1. Le stade est le stade ACTUEL (aucun stade suivant activé).
     * 2. La T1 du même stade est payée.
     */
    public function payerT2(Request $request, $id, $stade)
    {
        $request->validate([
            'date_paiement' => 'required|date',
            'mode_paiement' => 'nullable|string',
            'reference'     => 'nullable|string',
        ]);

        $stadesValides = ['premiere_instance', 'appel', 'cassation'];
        if (!in_array($stade, $stadesValides)) {
            return response()->json(['success' => false, 'message' => 'Stade invalide'], 400);
        }

        $honoraire   = Honoraire::findOrFail($id);
        $montantPaye = $honoraire->payerT2($stade);

        if ($montantPaye === false) {
            // Distinguer les cas d'erreur pour un message plus précis
            $stadeActuel = $honoraire->getStadeActuelAttribute();
            if ($stadeActuel !== $stade) {
                $message = 'La T2 de ce stade est annulée car le dossier est passé au stade suivant';
            } else {
                $message = 'La 1ère tranche doit être payée avant la 2ème, ou la 2ème est déjà payée';
            }

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 400);
        }

        $labelsStades = [
            'premiere_instance' => 'Première instance',
            'appel'             => 'Appel',
            'cassation'         => 'Cassation',
        ];

        $honoraire->refresh();

        // ============================================================
        // NOTIFICATION : Honoraire payé (T2)
        // ============================================================
        $this->notificationService->notifyHonorairePaid($honoraire, $montantPaye, Auth::user());

        return response()->json([
            'success'       => true,
            'message'       => 'Paiement de ' . number_format($montantPaye, 2) . ' DH enregistré (T2 - ' . $labelsStades[$stade] . ')',
            'montant_paye'  => $honoraire->montant_paye,
            'reste_a_payer' => $honoraire->reste_a_payer,
            'statut'        => $honoraire->statut,
        ]);
    }

    // ─── Suivi ───────────────────────────────────────────────────────────────

    public function suivi()
    {
        $honoraires = Honoraire::with(['dossier', 'avocat'])
            ->whereIn('statut', ['impaye', 'partiel'])
            ->orderBy('date_limite', 'asc')
            ->paginate(10);

        $stats = [
            'total_impaye'      => Honoraire::where('statut', 'impaye')->sum('reste_a_payer'),
            'total_partiel'     => Honoraire::where('statut', 'partiel')->sum('reste_a_payer'),
            'echeances_proches' => Honoraire::where('date_limite', '<=', now()->addDays(30))
                ->where('statut', '!=', 'paye')->count(),
        ];

        return view('honoraires.suivi', compact('honoraires', 'stats'));
    }
}