<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DossierController extends Controller
{
    public function index(Request $request)
    {
        $query = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse']);
        
        // Filtre par statut
        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }
        
        // Filtre par recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%")
                  ->orWhere('objet_litige', 'like', "%{$search}%");
            });
        }
        
        // Filtre par date
        if ($request->has('date_debut') && $request->date_debut != '') {
            $query->whereDate('date_creation', '>=', $request->date_debut);
        }
        if ($request->has('date_fin') && $request->date_fin != '') {
            $query->whereDate('date_creation', '<=', $request->date_fin);
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistiques globales
        $stats = [
            'total' => Dossier::count(),
            'en_cours' => Dossier::where('statut', 'en_cours')->count(),
            'suspendus' => Dossier::where('statut', 'suspendu')->count(),
            'clotures' => Dossier::where('statut', 'cloture')->count(),
        ];
        
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        
        return view('admin.dossiers.index', compact('dossiers', 'stats', 'avocats'));
    }
    
    public function show($id)
    {
        // CORRECTION : 'honoraires' -> 'honoraire' (singulier car relation hasOne)
        $dossier = Dossier::with([
            'avocat', 
            'createur', 
            'documents', 
            'honoraire',  // ← CORRIGÉ : singulier
            'stades.seances',
            'partieAdverse'
        ])->findOrFail($id);
        
        return view('admin.dossiers.show', compact('dossier'));
    }
    
   /**
     * Exporter les dossiers en PDF
     */
    public function exportPDF(Request $request)
    {
        $query = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse']);
        
        // Appliquer les memes filtres que l'affichage
        $filtreStatut = null;
        $filtreSearch = null;
        $filtreDateDebut = null;
        $filtreDateFin = null;
        
        if ($request->has('statut') && $request->statut != '') {
            $filtreStatut = $request->statut;
            $query->where('statut', $request->statut);
        }
        
        if ($request->has('search') && $request->search != '') {
            $filtreSearch = $request->search;
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%")
                  ->orWhere('objet_litige', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('date_debut') && $request->date_debut != '') {
            $filtreDateDebut = $request->date_debut;
            $query->whereDate('date_creation', '>=', $request->date_debut);
        }
        
        if ($request->has('date_fin') && $request->date_fin != '') {
            $filtreDateFin = $request->date_fin;
            $query->whereDate('date_creation', '<=', $request->date_fin);
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->get();
        
        // Traduire le statut pour l'affichage
        $statutLabel = 'Tous';
        if ($filtreStatut) {
            switch($filtreStatut) {
                case 'en_cours':
                    $statutLabel = 'En cours';
                    break;
                case 'suspendu':
                    $statutLabel = 'Suspendu';
                    break;
                case 'cloture':
                    $statutLabel = 'Cloture';
                    break;
            }
        }
        
        $pdf = Pdf::loadView('admin.dossiers.export-pdf', [
            'dossiers' => $dossiers,
            'filtreStatut' => $statutLabel,
            'filtreSearch' => $filtreSearch,
            'filtreDateDebut' => $filtreDateDebut,
            'filtreDateFin' => $filtreDateFin
        ]);
        
        // Configuration du PDF
        $pdf->setPaper('A4', 'landscape');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true
        ]);
        
        $filename = 'rapport_dossiers_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}