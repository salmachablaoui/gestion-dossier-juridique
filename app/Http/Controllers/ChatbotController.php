<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        try {
            $validated = $request->validate([
                'question'   => 'required|string|max:2000|min:2',
                'dossier_id' => 'nullable|integer',
            ]);

            $user = auth()->user();

            $payload = [
                'question'   => trim($validated['question']),
                'user_id'    => $user?->id,
                'dossier_id' => $validated['dossier_id'] ?? null,
            ];

            // ✅ URL correcte : /api/chat (sans /v1/)
            $fastapiUrl = config('services.fastapi.url') . '/api/chat';

            Log::info('Chatbot → FastAPI', ['url' => $fastapiUrl, 'q' => $payload['question']]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->timeout(300)->post($fastapiUrl, $payload);

            Log::info('FastAPI response', ['status' => $response->status()]);

            if (!$response->successful()) {
                Log::warning('FastAPI error', ['status' => $response->status(), 'body' => $response->body()]);
                return response()->json([
                    'success' => false,
                    'error'   => 'Je rencontre une difficulté technique. Veuillez réessayer.',
                ], 503);
            }

            $data = $response->json();

            $answer = $this->cleanAnswer($data['answer'] ?? '');

            $sources = collect($data['sources'] ?? [])
                ->filter(fn($s) => ($s['type'] ?? '') === 'document' && !empty($s['nom_fichier']))
                ->map(fn($s) => [
                    'type'        => 'document',
                    'nom_fichier' => $s['nom_fichier'],
                    'label'       => $this->formatDocumentName($s['nom_fichier']),
                ])
                ->unique('nom_fichier')
                ->values()
                ->toArray();

            return response()->json([
                'success'     => true,
                'answer'      => $answer,
                'mode'        => $data['mode'] ?? 'auto',
                'confidence'  => $data['confidence'] ?? 0,
                'sources'     => $sources,
                'suggestions' => $this->getSuggestions($data['mode'] ?? ''),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'error' => 'Veuillez saisir une question valide.'], 422);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('FastAPI unreachable', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error'   => 'Le service est momentanément indisponible. Veuillez réessayer.',
            ], 503);

        } catch (\Exception $e) {
            Log::error('Chatbot exception', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'error' => 'Une erreur inattendue est survenue.'], 500);
        }
    }

    public function health()
    {
        try {
            // ✅ URL correcte : /api/health
            $fastapiUrl = config('services.fastapi.url') . '/api/health';
            $response   = Http::timeout(5)->get($fastapiUrl);
            $data       = $response->json();

            return response()->json([
                'available' => ($data['status'] ?? '') === 'healthy',
                'services'  => $data['services'] ?? [],
            ]);
        } catch (\Exception $e) {
            Log::warning('Health check failed', ['error' => $e->getMessage()]);
            return response()->json(['available' => false], 503);
        }
    }

    public function suggestions()
    {
        return response()->json([
            'success'     => true,
            'suggestions' => $this->getSuggestions(''),
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────

    private function cleanAnswer(string $answer): string
    {
        if (empty(trim($answer))) {
            return 'Je n\'ai pas pu générer une réponse. Veuillez reformuler votre question.';
        }
        $answer = preg_replace('/^\s*\[LLM\s+\w+\]\s*/i', '', $answer);
        $answer = preg_replace('/^\s*RÉPONSE\s*:\s*/iu', '', $answer);
        $answer = preg_replace('/^\s*Réponse\s*:\s*/iu', '', $answer);
        $answer = preg_replace('/\b(mode SQL|mode VECTOR|mode HYBRID|SearchMode\.\w+)\b/i', '', $answer);
        return trim($answer) ?: 'Je n\'ai pas trouvé d\'information pertinente.';
    }

    private function formatDocumentName(string $filename): string
    {
        $name = preg_replace('/^\d+_\d+_/', '', $filename);
        $name = preg_replace('/\.pdf$/i', '', $name);
        $name = str_replace(['_', '-'], ' ', $name);
        return ucfirst(trim($name));
    }

    private function getSuggestions(string $mode): array
    {
        $byMode = [
            'SQL' => [
                'Tableau de bord complet',
                'Séances à venir',
                'Honoraires impayés',
                'Liste des avocats actifs',
            ],
            'VECTOR' => [
                'Que dit le jugement ?',
                'Documents du dossier DSS-2026-0004',
            ],
            'HYBRID' => [
                'Tous les détails du dossier',
                'Séances liées à ce dossier',
            ],
            'CHITCHAT' => [
                'Combien de dossiers sont en cours ?',
                'Tableau de bord',
            ],
        ];

        return $byMode[$mode] ?? [
            'Combien de dossiers sont en cours ?',
            'Séances à venir',
            'Honoraires impayés',
            'Tableau de bord',
        ];
    }

    // app/Http/Controllers/ChatbotController.php
// Appel automatique après upload d'un document

private function indexDocument(Document $document): void
{
    $dossier = $document->dossier;
    
    $payload = [
        'document_id'    => $document->id,
        'dossier_id'     => $dossier->id,
        'chemin_fichier' => $document->chemin_fichier,
        'nom_fichier'    => $document->nom_fichier,
        'type_document'  => $document->type_document,
        'numero_dossier' => $dossier->numero_dossier,
        'affaire'        => $dossier->affaire,
        'force_reindex'  => false,
    ];

    try {
        $response = Http::timeout(120)
            ->withHeaders(['X-API-Key' => config('chatbot.api_key')])
            ->post(config('chatbot.fastapi_url') . '/index-document', $payload);
            
        if ($response->successful()) {
            logger()->info('Document indexé', [
                'document_id' => $document->id,
                'n_chunks'    => $response->json('n_chunks'),
            ]);
        }
    } catch (\Exception $e) {
        logger()->error('Échec indexation', ['error' => $e->getMessage()]);
        // Ne pas bloquer l'upload si l'indexation échoue
    }
}
}