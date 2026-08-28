<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class IndexExistingDocuments extends Command
{
    protected $signature = 'rag:index-all {--force : Forcer la réindexation}';
    protected $description = 'Indexe tous les documents existants dans le RAG';

    public function handle()
    {
        $this->info('🔄 Indexation des documents existants...');
        
        $query = Document::where('statut_document', 'valide')
            ->whereNotNull('chemin_fichier')
            ->where('chemin_fichier', '!=', '');
        
        if (!$this->option('force')) {
            $query->whereRaw('(metadata->>"$.indexed") IS NULL OR metadata->>"$.indexed" = "false"');
        }
        
        $documents = $query->get();
        $total = $documents->count();
        
        if ($total === 0) {
            $this->info('✅ Aucun document à indexer.');
            return 0;
        }
        
        $this->info("📄 {$total} documents à indexer");
        $bar = $this->output->createProgressBar($total);
        $bar->start();
        
        $success = 0;
        $errors = 0;
        
        foreach ($documents as $document) {
            try {
                $dossier = $document->dossier;
                $fullPath = Storage::disk('public')->path($document->chemin_fichier);
                
                if (!file_exists($fullPath)) {
                    $errors++;
                    continue;
                }
                
                $payload = [
                    'document_id' => $document->id,
                    'dossier_id' => $dossier->id,
                    'chemin_fichier' => $fullPath,
                    'nom_fichier' => $document->nom_fichier,
                    'type_document' => $document->type_document,
                    'numero_dossier' => $dossier->numero_dossier,
                    'affaire' => $dossier->affaire,
                    'force_reindex' => $this->option('force'),
                ];
                
                $response = Http::timeout(120)
                    ->post(config('services.fastapi.url') . '/api/index-document', $payload);
                
                if ($response->successful()) {
                    $data = $response->json();
                    $metadata = json_decode($document->metadata, true) ?? [];
                    $metadata['indexed'] = true;
                    $metadata['indexed_at'] = now()->toISOString();
                    $metadata['n_chunks'] = $data['n_chunks'] ?? 0;
                    $document->update(['metadata' => json_encode($metadata)]);
                    $success++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
                Log::error('Erreur indexation', ['document_id' => $document->id, 'error' => $e->getMessage()]);
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("✅ Indexation terminée : {$success} succès, {$errors} erreurs");
        
        return 0;
    }
}