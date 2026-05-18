<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isJuriste = $user->role === 'juriste';
        
        // Liste des dossiers pour les filtres
        if ($isJuriste) {
            $dossiersList = Dossier::where('created_by', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $dossiersList = Dossier::orderBy('created_at', 'desc')->get();
        }
        
        // Base query
        $baseQuery = function($query) use ($isJuriste, $user) {
            if ($isJuriste) {
                $query->whereHas('dossier', fn($q) => $q->where('created_by', $user->id));
            }
            return $query;
        };
        
        // Documents à valider
        $queryAttente = $baseQuery(Document::where('statut_document', 'soumis'));
        if ($request->filled('dossier_attente')) {
            $queryAttente->where('dossier_id', $request->dossier_attente);
        }
        if ($request->filled('type_attente')) {
            $queryAttente->where('type_document', $request->type_attente);
        }
        $documents = $queryAttente->with(['dossier', 'scanneur'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        // Documents validés
        $queryValides = $baseQuery(Document::where('statut_document', 'valide'));
        if ($request->filled('dossier_valide')) {
            $queryValides->where('dossier_id', $request->dossier_valide);
        }
        if ($request->filled('type_valide')) {
            $queryValides->where('type_document', $request->type_valide);
        }
        $documentsValides = $queryValides->with(['dossier', 'valideur'])
            ->orderBy('date_validation', 'desc')
            ->paginate(15);
        
        // Documents rejetés - AVEC ACCENT
        $queryRejetes = $baseQuery(Document::where('statut_document', 'rejete'));  // ← ACCENT
        if ($request->filled('dossier_rejet')) {
            $queryRejetes->where('dossier_id', $request->dossier_rejet);
        }
        if ($request->filled('type_rejet')) {
            $queryRejetes->where('type_document', $request->type_rejet);
        }
        $documentsRejetes = $queryRejetes->with(['dossier', 'rejecteur'])
            ->orderBy('date_rejet', 'desc')
            ->paginate(15);
        
        // Statistiques - AVEC ACCENT
        $stats = [
            'en_attente' => Document::where('statut_document', 'soumis')->count(),
            'valides' => Document::where('statut_document', 'valide')->count(),
            'rejetes' => Document::where('statut_document', 'rejete')->count(),  // ← ACCENT
        ];
        
        return view('documents.index', compact('documents', 'documentsValides', 'documentsRejetes', 'stats', 'dossiersList'));
    }
    
    public function valider($id)
    {
        $document = Document::findOrFail($id);
        
        $document->update([
            'statut_document' => 'valide',
            'statut_validation' => 'valide',
            'valide_par' => Auth::id(),
            'date_validation' => now(),
            'commentaire_validation' => null,
            'motif_rejet' => null,
            'rejecteur_id' => null,
            'date_rejet' => null
        ]);
        
        return redirect()->back();
    }
    
    public function rejeter(Request $request, $id)
{
    $request->validate([
        'motif_rejet' => 'required|string|min:5'
    ]);
    
    $document = Document::findOrFail($id);
    
    $document->update([
        'statut_document' => 'rejete',  // ← Sans accent (ce que la contrainte accepte)
        'statut_validation' => 'rejete',  // ← Sans accent
        'commentaire_validation' => $request->motif_rejet,
        'motif_rejet' => $request->motif_rejet,
        'valide_par' => Auth::id(),
        'rejecteur_id' => Auth::id(),
        'date_validation' => now(),
        'date_rejet' => now()
    ]);
    
    return redirect()->back();
}
}