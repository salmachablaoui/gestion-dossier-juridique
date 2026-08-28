<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Dossier;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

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
        
        // Documents rejetés
        $queryRejetes = $baseQuery(Document::where('statut_document', 'rejete'));
        if ($request->filled('dossier_rejet')) {
            $queryRejetes->where('dossier_id', $request->dossier_rejet);
        }
        if ($request->filled('type_rejet')) {
            $queryRejetes->where('type_document', $request->type_rejet);
        }
        $documentsRejetes = $queryRejetes->with(['dossier', 'rejecteur'])
            ->orderBy('date_rejet', 'desc')
            ->paginate(15);
        
        // Statistiques
        $stats = [
            'en_attente' => Document::where('statut_document', 'soumis')->count(),
            'valides' => Document::where('statut_document', 'valide')->count(),
            'rejetes' => Document::where('statut_document', 'rejete')->count(),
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

        // INDEXATION DANS LE RAG APRÈS VALIDATION
        $this->indexDocumentInRAG($document);

        // ============================================================
        // NOTIFICATION : Document validé
        // ============================================================
        $this->notificationService->notifyDocumentValidated($document, Auth::user());
        
        return redirect()->back()->with('success', 'Document validé et indexé dans le RAG');
    }
    
    public function rejeter(Request $request, $id)
    {
        $request->validate([
            'motif_rejet' => 'required|string|min:5'
        ]);
        
        $document = Document::findOrFail($id);
        
        $document->update([
            'statut_document' => 'rejete',
            'statut_validation' => 'rejete',
            'commentaire_validation' => $request->motif_rejet,
            'motif_rejet' => $request->motif_rejet,
            'valide_par' => Auth::id(),
            'rejecteur_id' => Auth::id(),
            'date_validation' => now(),
            'date_rejet' => now()
        ]);

        // SUPPRESSION DU RAG SI LE DOCUMENT EST REJETÉ
        $this->deleteDocumentFromRAG($id);

        // ============================================================
        // NOTIFICATION : Document rejeté
        // ============================================================
        $this->notificationService->notifyDocumentRejected($document, Auth::user(), $request->motif_rejet);
        
        return redirect()->back()->with('warning', 'Document rejeté et supprimé du RAG');
    }

    /**
     * Indexe un document dans le RAG FastAPI
     */
    private function indexDocumentInRAG(Document $document): void
    {
        try {
            $dossier = $document->dossier;
            
            if (!$dossier) {
                Log::warning('Dossier introuvable pour indexation RAG', [
                    'document_id' => $document->id
                ]);
                return;
            }
            
            $fullPath = Storage::disk('public')->path($document->chemin_fichier);
            
            if (!file_exists($fullPath)) {
                Log::warning('Fichier introuvable pour indexation RAG', [
                    'document_id' => $document->id,
                    'path' => $fullPath
                ]);
                return;
            }
            
            $payload = [
                'document_id'    => (int)$document->id,
                'dossier_id'     => (int)$dossier->id,
                'chemin_fichier' => $fullPath,
                'nom_fichier'    => $document->nom_fichier,
                'type_document'  => $document->type_document,
                'numero_dossier' => $dossier->numero_dossier ?? 'N/A',
                'affaire'        => $dossier->affaire ?? 'N/A',
                'force_reindex'  => false,
            ];

            Log::info('Indexation RAG - Debut (apres validation)', [
                'document_id' => $document->id,
                'type' => $document->type_document,
                'dossier' => $dossier->numero_dossier
            ]);

            $fastapiUrl = config('services.fastapi.url') . '/api/index-document';
            
            $response = Http::timeout(120)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($fastapiUrl, $payload);
            
            if ($response->successful()) {
                $data = $response->json();
                Log::info('Document indexe avec succes dans le RAG', [
                    'document_id' => $document->id,
                    'n_chunks' => $data['n_chunks'] ?? 0,
                ]);
                
                try {
                    $metadata = json_decode($document->metadata, true) ?? [];
                    $metadata['indexed'] = true;
                    $metadata['indexed_at'] = now()->toISOString();
                    $metadata['n_chunks'] = $data['n_chunks'] ?? 0;
                    $document->update(['metadata' => json_encode($metadata)]);
                } catch (\Exception $e) {
                    // La colonne metadata n'existe peut-être pas encore
                }
                
            } else {
                Log::warning('Echec indexation RAG', [
                    'document_id' => $document->id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Erreur indexation RAG', [
                'document_id' => $document->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Supprime un document du RAG (Qdrant)
     */
    private function deleteDocumentFromRAG(int $documentId): void
    {
        try {
            $fastapiUrl = config('services.fastapi.url') . '/api/delete-document/' . $documentId;
            
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->delete($fastapiUrl);
            
            if ($response->successful()) {
                Log::info('Document supprime du RAG', ['document_id' => $documentId]);
            } else {
                Log::warning('Echec suppression RAG', [
                    'document_id' => $documentId,
                    'status' => $response->status()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Erreur suppression RAG', [
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);
        }
    }
}