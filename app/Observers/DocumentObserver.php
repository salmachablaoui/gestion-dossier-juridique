<?php
namespace App\Observers;

use App\Models\Document;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DocumentObserver
{
    /**
     * Déclenché automatiquement quand un nouveau document est créé
     */
    public function created(Document $document): void
    {
        $this->indexInRAG($document, forceReindex: false);
    }

    /**
     * Déclenché si le fichier d'un document existant est modifié
     */
    public function updated(Document $document): void
    {
        if ($document->isDirty('chemin_fichier') || $document->isDirty('nom_fichier')) {
            $this->indexInRAG($document, forceReindex: true);
        }
    }

    /**
     * Déclenché quand un document est supprimé
     * (optionnel : supprimer aussi les chunks dans Qdrant)
     */
    public function deleted(Document $document): void
    {
        try {
            Http::timeout(10)->delete(
                config('services.rag.url') . '/api/delete-document/' . $document->id
            );
        } catch (\Exception $e) {
            Log::warning('RAG delete failed', ['doc_id' => $document->id]);
        }
    }

    // ─────────────────────────────────────────────────────────
    private function indexInRAG(Document $document, bool $forceReindex): void
    {
        try {
            $dossier = $document->dossier; // relation Eloquent

            $response = Http::timeout(120)
                ->post(config('services.rag.url') . '/api/index-document', [
                    'document_id'    => $document->id,
                    'dossier_id'     => $document->dossier_id,
                    'chemin_fichier' => $document->chemin_fichier,
                    'nom_fichier'    => $document->nom_fichier,
                    'type_document'  => $document->type_document ?? 'unknown',
                    'numero_dossier' => $dossier?->numero_dossier ?? '',
                    'affaire'        => $dossier?->affaire ?? '',
                    'force_reindex'  => $forceReindex,
                ]);

            if ($response->successful()) {
                $chunks = $response->json('n_chunks', 0);
                Log::info("✅ RAG indexé", [
                    'doc_id' => $document->id,
                    'chunks' => $chunks,
                ]);
            } else {
                Log::warning("⚠️ RAG indexation échouée", [
                    'doc_id' => $document->id,
                    'status' => $response->status(),
                ]);
            }

        } catch (\Exception $e) {
            // IMPORTANT : ne jamais bloquer l'upload si RAG est down
            Log::error("❌ RAG indisponible", [
                'doc_id' => $document->id,
                'error'  => $e->getMessage(),
            ]);
        }
    }
}