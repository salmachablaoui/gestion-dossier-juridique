<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Document;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ScanController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $dossiers = Dossier::with(['documents', 'avocat', 'createur', 'partieAdverse'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $stats = [
            'total_attente' => Document::where('statut_document', 'brouillon')->count(),
            'total_soumis' => Document::where('statut_document', 'soumis')->count(),
            'total_valides' => Document::where('statut_document', 'valide')->count(),
            'total_documents' => Document::count(),
        ];
        
        return view('scan.index', compact('dossiers', 'stats'));
    }
    
    public function dossierDocuments($dossierId)
    {
        $dossier = Dossier::with(['documents' => function($q) {
            $q->orderBy('created_at', 'desc');
        }, 'avocat', 'createur', 'partieAdverse'])->findOrFail($dossierId);
        
        $typesDocument = [
            'lettre_designation' => 'Lettre de désignation',
            'mise_en_demeure' => 'Mise en demeure',
            'requete' => 'Requête',
            'jugement' => 'Jugement',
            'detention_pv' => 'Détention PV',
            'devis' => 'Devis',
            'facture' => 'Facture',
            'acte_service' => 'Acte de service'
        ];
        
        return view('scan.documents', compact('dossier', 'typesDocument'));
    }
    
    public function addDocument(Request $request, $dossierId)
    {
        $request->validate([
            'type_document' => 'required|string',
            'description' => 'nullable|string',
            'nombre_pages' => 'nullable|integer|min:1'
        ]);
        
        $document = Document::create([
            'dossier_id' => $dossierId,
            'nom_fichier' => '',
            'chemin_fichier' => '',
            'type_document' => $request->type_document,
            'statut' => 'en_attente',
            'statut_document' => 'brouillon',
            'statut_validation' => 'en_attente',
            'description' => $request->description,
            'nombre_pages' => $request->nombre_pages,
            'scanne_par' => Auth::id(),
            'date_scan' => now()
        ]);

        // ============================================================
        // NOTIFICATION : Nouveau document à scanner
        // ============================================================
        $this->notificationService->notifyDocumentToScan($document);
        
        return redirect()->back()->with('success', 'Document ajouté avec succès');
    }
    
    public function scanDocument(Request $request, $documentId)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:pdf,jpeg,png,jpg|max:10240'
        ]);
        
        $document = Document::findOrFail($documentId);
        
        // Supprimer l'ancien fichier s'il existe
        if ($document->chemin_fichier && Storage::disk('public')->exists($document->chemin_fichier)) {
            Storage::disk('public')->delete($document->chemin_fichier);
        }
        
        $file = $request->file('fichier');
        $filename = time() . '_' . $document->id . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('documents/' . $document->dossier_id, $filename, 'public');
        
        $document->update([
            'nom_fichier' => $filename,
            'chemin_fichier' => $path,
            'statut' => 'scanne',
            'statut_document' => 'soumis',
            'statut_validation' => 'en_attente',
            'commentaire_validation' => null,
            'motif_rejet' => null,
            'rejecteur_id' => null,
            'date_rejet' => null,
            'date_validation' => null,
            'valide_par' => null,
            'date_scan' => now()
        ]);

        // ============================================================
        // NOTIFICATION : Document à valider (pour les juristes)
        // ============================================================
        $this->notificationService->notifyDocumentToValidate($document);
        
        return redirect()->back()->with('success', 'Document scanné et soumis à validation');
    }
    
    public function deleteDocument($documentId)
    {
        $document = Document::findOrFail($documentId);
        
        if ($document->chemin_fichier && Storage::disk('public')->exists($document->chemin_fichier)) {
            Storage::disk('public')->delete($document->chemin_fichier);
        }
        
        $document->delete();
        
        return redirect()->back()->with('success', 'Document supprimé avec succès');
    }
    
    public function historique(Request $request)
    {
        $query = Document::with(['dossier', 'scanneur', 'valideur', 'rejecteur', 'dossier.partieAdverse'])
            ->orderBy('created_at', 'desc');
        
        // Filtre par dossier
        if ($request->filled('dossier_id')) {
            $query->where('dossier_id', $request->dossier_id);
        }
        
        // Filtre par type de document
        if ($request->filled('type_document')) {
            $query->where('type_document', $request->type_document);
        }
        
        // Filtre par statut
        if ($request->filled('statut')) {
            if ($request->statut === 'soumis') {
                $query->where('statut_document', 'soumis');
            } elseif ($request->statut === 'valide') {
                $query->where('statut_document', 'valide');
            } elseif ($request->statut === 'rejete') {
                $query->where('statut_validation', 'rejete');
            } elseif ($request->statut === 'scanne') {
                $query->where('statut', 'scanne');
            }
        }
        
        // Filtre par date
        if ($request->filled('date_debut')) {
            $query->whereDate('date_scan', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_scan', '<=', $request->date_fin);
        }
        
        $documents = $query->paginate(15);
        
        // Liste des dossiers pour le filtre
        $dossiersList = Dossier::orderBy('numero_dossier')->get();
        
        $stats = [
            'total' => Document::count(),
            'soumis' => Document::where('statut_document', 'soumis')->count(),
            'valides' => Document::where('statut_document', 'valide')->count(),
            'rejetes' => Document::where('statut_validation', 'rejete')->count(),
        ];
        
        return view('scan.historique', compact('documents', 'stats', 'dossiersList'));
    }
    
    /**
     * Rescanner un document rejeté - Le remet en état "soumis" pour re-validation
     */
    public function rescanner(Request $request, $documentId)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:pdf,jpeg,png,jpg|max:10240'
        ]);
        
        $document = Document::findOrFail($documentId);
        
        // Supprimer l'ancien fichier s'il existe
        if ($document->chemin_fichier && Storage::disk('public')->exists($document->chemin_fichier)) {
            Storage::disk('public')->delete($document->chemin_fichier);
        }
        
        $file = $request->file('fichier');
        $filename = time() . '_' . $document->id . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('documents/' . $document->dossier_id, $filename, 'public');
        
        // Remettre le document en état "soumis" pour que le juriste puisse le re-valider
        $document->update([
            'nom_fichier' => $filename,
            'chemin_fichier' => $path,
            'statut' => 'scanne',
            'statut_document' => 'soumis',
            'statut_validation' => 'en_attente',
            'commentaire_validation' => null,
            'motif_rejet' => null,
            'rejecteur_id' => null,
            'date_rejet' => null,
            'date_validation' => null,
            'valide_par' => null,
            'date_scan' => now()
        ]);

        // ============================================================
        // NOTIFICATION : Document rescanné - à valider à nouveau
        // ============================================================
        $this->notificationService->notifyDocumentToValidate($document);
        
        return redirect()->back()->with('success', 'Document rescanné et soumis à nouvelle validation');
    }
}