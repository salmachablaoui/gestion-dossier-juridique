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
        $dossier = Dossier::with([
            'avocat', 
            'createur', 
            'documents', 
            'honoraires', 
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
        $query = Dossier::with(['avocat', 'createur']);
        
        // Appliquer les mêmes filtres que l'affichage
        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%");
            });
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->get();
        
        // Statistiques pour le rapport
        $stats = [
            'total' => $dossiers->count(),
            'date_generation' => now()->format('d/m/Y H:i'),
            'filtres' => [
                'statut' => $request->statut ?? 'Tous',
                'recherche' => $request->search ?? 'Aucun',
            ]
        ];
        
        $pdf = Pdf::loadView('admin.dossiers.export-pdf', compact('dossiers', 'stats'));
        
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