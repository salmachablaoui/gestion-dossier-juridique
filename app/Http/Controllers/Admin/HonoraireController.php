<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Honoraire;
use App\Models\Avocat;
use Illuminate\Http\Request;

class HonoraireController extends Controller
{
    /**
     * Afficher la liste des honoraires avec filtres
     */
    public function index(Request $request)
    {
        $query = Honoraire::with(['dossier', 'avocat']);
        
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
        
        $honoraires = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total_honoraires' => Honoraire::sum('montant_total'),
            'total_paye' => Honoraire::sum('montant_paye'),
            'total_impaye' => Honoraire::sum('montant_total') - Honoraire::sum('montant_paye'),
            'encours_paiement' => Honoraire::where('statut', 'partiel')->count(),
        ];
        
        // Liste des avocats pour le filtre
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        
        return view('admin.honoraires.index', compact('honoraires', 'stats', 'avocats'));
    }

    /**
     * Afficher les détails d'un honoraire
     */
    public function show($id)
    {
        $honoraire = Honoraire::with(['dossier', 'avocat'])->findOrFail($id);
        return view('admin.honoraires.show', compact('honoraire'));
    }
}