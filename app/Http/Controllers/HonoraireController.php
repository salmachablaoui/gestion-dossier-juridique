<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Honoraire;
use App\Models\TranchePaiement;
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
        $dossiers = Dossier::orderBy('created_at', 'desc')->get();
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $selectedDossier = $dossierId ? Dossier::find($dossierId) : null;
        
        return view('honoraires.create', compact('dossiers', 'avocats', 'selectedDossier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dossier_id' => 'required|exists:dossiers,id',
            'avocat_id' => 'nullable|exists:avocats,id',
            'montant_total' => 'required|numeric|min:0',
            'type_paiement' => 'required|in:unique,tranches',
            'nombre_tranches' => 'required_if:type_paiement,tranches|integer|min:1',
            'date_limite' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);
        
        $honoraire = Honoraire::create([
            'dossier_id' => $request->dossier_id,
            'avocat_id' => $request->avocat_id,
            'montant_total' => $request->montant_total,
            'montant_paye' => 0,
            'reste_a_payer' => $request->montant_total,
            'nombre_tranches' => $request->type_paiement === 'tranches' ? $request->nombre_tranches : 1,
            'type_paiement' => $request->type_paiement,
            'statut' => 'impaye',
            'date_limite' => $request->date_limite,
            'notes' => $request->notes
        ]);
        
        // Créer les tranches si paiement échelonné
        if ($request->type_paiement === 'tranches') {
            $this->recalculerTranches($honoraire, $request->montant_total, $request->nombre_tranches);
        }
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire créé avec succès');
    }

    public function show($id)
    {
        $honoraire = Honoraire::with(['dossier', 'avocat', 'tranches'])->findOrFail($id);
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
            'nombre_tranches' => 'nullable|integer|min:1',
            'date_limite' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);
        
        $ancienMontant = $honoraire->montant_total;
        $ancienNombreTranches = $honoraire->nombre_tranches;
        
        $honoraire->update([
            'dossier_id' => $request->dossier_id,
            'avocat_id' => $request->avocat_id,
            'montant_total' => $request->montant_total,
            'reste_a_payer' => $request->montant_total - $honoraire->montant_paye,
            'date_limite' => $request->date_limite,
            'notes' => $request->notes
        ]);
        
        // Si le montant total ou le nombre de tranches a changé, recalculer les tranches
        if ($honoraire->type_paiement === 'tranches' && 
            ($ancienMontant != $request->montant_total || $ancienNombreTranches != $request->nombre_tranches)) {
            
            $nbTranches = $request->nombre_tranches ?? $honoraire->nombre_tranches;
            $this->recalculerTranches($honoraire, $request->montant_total, $nbTranches);
        }
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire mis à jour avec succès');
    }

    public function destroy($id)
    {
        $honoraire = Honoraire::findOrFail($id);
        $honoraire->tranches()->delete();
        $honoraire->delete();
        
        return redirect()->route('honoraires.index')->with('success', 'Honoraire supprimé avec succès');
    }
    
    public function getTrancheData($trancheId)
    {
        $tranche = TranchePaiement::findOrFail($trancheId);
        return response()->json(['tranche' => $tranche]);
    }
    
    public function payerTranche(Request $request, $trancheId)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'nullable|string',
            'reference' => 'nullable|string',
            'commentaire' => 'nullable|string'
        ]);
        
        $tranche = TranchePaiement::findOrFail($trancheId);
        $honoraire = $tranche->honoraire;
        
        $nouveauMontantPaye = $tranche->montant_paye + $request->montant;
        
        $tranche->update([
            'montant_paye' => $nouveauMontantPaye,
            'date_paiement' => $request->date_paiement,
            'mode_paiement' => $request->mode_paiement,
            'reference' => $request->reference,
            'commentaire' => $request->commentaire,
            'statut' => $nouveauMontantPaye >= $tranche->montant ? 'paye' : 'partiel'
        ]);
        
        // Recalculer l'honoraire
        $honoraire->recalculer();
        
        return redirect()->back()->with('success', 'Paiement enregistré avec succès');
    }
    
    public function updateTranchePaiement(Request $request, $trancheId)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'nullable|date',
            'mode_paiement' => 'nullable|string',
            'reference' => 'nullable|string',
            'commentaire' => 'nullable|string',
            'statut' => 'required|in:impaye,partiel,paye'
        ]);
        
        $tranche = TranchePaiement::findOrFail($trancheId);
        $honoraire = $tranche->honoraire;
        
        $tranche->update([
            'montant_paye' => $request->montant,
            'date_paiement' => $request->date_paiement,
            'mode_paiement' => $request->mode_paiement,
            'reference' => $request->reference,
            'commentaire' => $request->commentaire,
            'statut' => $request->statut
        ]);
        
        // Recalculer l'honoraire
        $honoraire->recalculer();
        
        return redirect()->back()->with('success', 'Paiement modifié avec succès');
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
    
    private function recalculerTranches($honoraire, $montantTotal, $nombreTranches)
    {
        // Supprimer les anciennes tranches
        $honoraire->tranches()->delete();
        
        // Calculer le montant par tranche
        $montantParTranche = $montantTotal / $nombreTranches;
        $dateEcheance = now();
        
        for ($i = 1; $i <= $nombreTranches; $i++) {
            $dateEcheance = $dateEcheance->addMonths(1);
            TranchePaiement::create([
                'honoraire_id' => $honoraire->id,
                'numero_tranche' => $i,
                'montant' => $montantParTranche,
                'date_echeance' => $dateEcheance,
                'montant_paye' => 0,
                'statut' => 'impaye'
            ]);
        }
        
        $honoraire->update([
            'nombre_tranches' => $nombreTranches,
            'reste_a_payer' => $montantTotal - $honoraire->montant_paye
        ]);
    }
}