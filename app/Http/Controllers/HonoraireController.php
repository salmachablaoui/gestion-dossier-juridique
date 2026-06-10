<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Honoraire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HonoraireController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $honoraires = Honoraire::with(['dossier', 'avocat'])->orderBy('created_at', 'desc')->paginate(10);
        } elseif ($user->role === 'juriste') {
            $honoraires = Honoraire::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->with(['dossier', 'avocat'])->orderBy('created_at', 'desc')->paginate(10);
        } else {
            $honoraires = Honoraire::with(['dossier', 'avocat'])->orderBy('created_at', 'desc')->paginate(10);
        }
        
        $stats = [
            'total_honoraires' => Honoraire::sum('montant_total'),
            'total_paye' => Honoraire::sum('montant_paye'),
            'total_impaye' => Honoraire::sum('montant_total') - Honoraire::sum('montant_paye'),
            'encours_paiement' => Honoraire::where('statut', 'partiel')->count(),
        ];
        
        return view('honoraires.index', compact('honoraires', 'stats'));
    }

    public function create($dossierId = null)
{
    // Charger les dossiers avec leur relation avocat
    $dossiers = Dossier::with('avocat')->orderBy('created_at', 'desc')->get();
    $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
    $selectedDossier = $dossierId ? Dossier::with('avocat')->find($dossierId) : null;
    
    return view('honoraires.create', compact('dossiers', 'avocats', 'selectedDossier'));
}

    public function store(Request $request)
    {
        $request->validate([
            'dossier_id' => 'required|exists:dossiers,id',
            'avocat_id' => 'nullable|exists:avocats,id',
            'montant_total' => 'required|numeric|min:0',
            'date_limite' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);
        
        // Calcul automatique en 2 tranches égales
        $montantParTranche = $request->montant_total / 2;
        
        $honoraire = Honoraire::create([
            'dossier_id' => $request->dossier_id,
            'avocat_id' => $request->avocat_id,
            'montant_total' => $request->montant_total,
            'montant_paye' => 0,
            'reste_a_payer' => $request->montant_total,
            'montant_tranche_1' => $montantParTranche,
            'montant_tranche_2' => $montantParTranche,
            'paye_tranche_1' => 0,
            'paye_tranche_2' => 0,
            'statut' => 'impaye',
            'date_limite' => $request->date_limite,
            'notes' => $request->notes
        ]);
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire créé avec succès (2 tranches de ' . number_format($montantParTranche, 2) . ' DH)');
    }

    public function show($id)
    {
        $honoraire = Honoraire::with(['dossier', 'avocat'])->findOrFail($id);
        return view('honoraires.show', compact('honoraire'));
    }

    public function edit($id)
    {
        $honoraire = Honoraire::findOrFail($id);
        $dossiers = Dossier::orderBy('created_at', 'desc')->get();
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        
        return view('honoraires.edit', compact('honoraire', 'dossiers', 'avocats'));
    }

    public function update(Request $request, $id)
    {
        $honoraire = Honoraire::findOrFail($id);
        
        $request->validate([
            'dossier_id' => 'required|exists:dossiers,id',
            'avocat_id' => 'nullable|exists:avocats,id',
            'montant_total' => 'required|numeric|min:0',
            'date_limite' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);
        
        // Recalculer les tranches si le montant total change
        $montantParTranche = $request->montant_total / 2;
        
        $honoraire->update([
            'dossier_id' => $request->dossier_id,
            'avocat_id' => $request->avocat_id,
            'montant_total' => $request->montant_total,
            'montant_tranche_1' => $montantParTranche,
            'montant_tranche_2' => $montantParTranche,
            'date_limite' => $request->date_limite,
            'notes' => $request->notes
        ]);
        
        // Recalculer le reste à payer
        $honoraire->recalculer();
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire mis à jour avec succès');
    }

    public function destroy($id)
    {
        $honoraire = Honoraire::findOrFail($id);
        $honoraire->delete();
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire supprimé avec succès');
    }
    
    public function payerTranche1(Request $request, $id)
{
    $request->validate([
        'montant' => 'required|numeric|min:0',
        'date_paiement' => 'required|date',
        'mode_paiement' => 'nullable|string',
        'reference' => 'nullable|string'
    ]);
    
    $honoraire = Honoraire::findOrFail($id);
    $resteTranche1 = $honoraire->montant_tranche_1 - $honoraire->paye_tranche_1;
    $montantAPayer = min($request->montant, $resteTranche1);
    
    if ($montantAPayer <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Cette tranche est déjà entièrement payée'
        ], 400);
    }
    
    $honoraire->paye_tranche_1 += $montantAPayer;
    $honoraire->recalculer();
    
    // Enregistrer le paiement (optionnel - créer une table paiements si besoin)
    
    return response()->json([
        'success' => true,
        'message' => 'Paiement de ' . number_format($montantAPayer, 2) . ' DH enregistré pour la 1ère tranche'
    ]);
}

public function payerTranche2(Request $request, $id)
{
    $request->validate([
        'montant' => 'required|numeric|min:0',
        'date_paiement' => 'required|date',
        'mode_paiement' => 'nullable|string',
        'reference' => 'nullable|string'
    ]);
    
    $honoraire = Honoraire::findOrFail($id);
    $resteTranche2 = $honoraire->montant_tranche_2 - $honoraire->paye_tranche_2;
    $montantAPayer = min($request->montant, $resteTranche2);
    
    if ($montantAPayer <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Cette tranche est déjà entièrement payée'
        ], 400);
    }
    
    $honoraire->paye_tranche_2 += $montantAPayer;
    $honoraire->recalculer();
    
    return response()->json([
        'success' => true,
        'message' => 'Paiement de ' . number_format($montantAPayer, 2) . ' DH enregistré pour la 2ème tranche'
    ]);
}
    
    public function suivi()
    {
        $honoraires = Honoraire::with(['dossier', 'avocat'])
            ->whereIn('statut', ['impaye', 'partiel'])
            ->orderBy('date_limite', 'asc')
            ->paginate(10);
        
        $stats = [
            'total_impaye' => Honoraire::where('statut', 'impaye')->sum('reste_a_payer'),
            'total_partiel' => Honoraire::where('statut', 'partiel')->sum('reste_a_payer'),
            'echeances_proches' => Honoraire::where('date_limite', '<=', now()->addDays(30))
                ->where('statut', '!=', 'paye')->count(),
        ];
        
        return view('honoraires.suivi', compact('honoraires', 'stats'));
    }
}