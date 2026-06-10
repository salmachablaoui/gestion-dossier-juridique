<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendrierController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Seance::with(['dossier.partieAdverse', 'stade']);

        // Si juriste → uniquement ses dossiers
        if ($user->role === 'juriste') {
            $query->whereHas('dossier', fn($q) => $q->where('created_by', $user->id));
        }

        $seances = $query->orderBy('date_seance', 'asc')->get();

        // ── Événements FullCalendar ──────────────────────────────
        $events = $seances->map(function ($seance) {
            $color = match($seance->statut) {
                'programmee' => '#f59e0b',
                'realisee'   => '#10b981',
                'reportee'   => '#ef4444',
                default      => '#3b82f6',
            };

            return [
                'id'         => $seance->id,
                'title'      => $seance->description,
                'start'      => optional($seance->date_seance)->format('Y-m-d'),
                'color'      => $color,
                'textColor'  => '#ffffff',
            ];
        })->values()->toArray();

        // ── Statistiques ─────────────────────────────────────────
        $stats = [
            'total'       => $seances->count(),
            'programmees' => $seances->where('statut', 'programmee')->count(),
            'realisees'   => $seances->where('statut', 'realisee')->count(),
            'reportees'   => $seances->where('statut', 'reportee')->count(),
            'a_venir'     => $seances->filter(
                fn($s) => optional($s->date_seance)->gte(now())
            )->count(),
        ];

        return view('calendrier.index', compact('events', 'stats'));
    }

    public function getSeanceDetails($id)
    {
        $seance = Seance::with(['dossier.partieAdverse', 'stade'])->findOrFail($id);

        $dossier = $seance->dossier;

        // Partie adverse : relation ou champ texte libre
        $partieAdverse = null;
        if ($dossier->partieAdverse) {
            $partieAdverse = $dossier->partieAdverse->nom_client;
        } elseif ($dossier->partie_adverse_nom) {
            $partieAdverse = $dossier->partie_adverse_nom;
        }

        return response()->json([
            'success' => true,
            'seance'  => [
                'id'          => $seance->id,
                'date_seance' => optional($seance->date_seance)->format('d/m/Y')
                    . ($seance->heure ? ' à ' . substr($seance->heure, 0, 5) : ''),
                'description' => $seance->description,
                'decision'    => $seance->decision,
                'jugement'    => $seance->jugement,
                'motif_report'=> $seance->motif_report,
                'notes'       => $seance->notes,
                'lieu'        => $seance->lieu,
                'statut'      => $seance->statut,
                'dossier'     => [
                    'id'      => $dossier->id,
                    'numero'  => $dossier->numero_dossier,
                    'affaire' => $dossier->affaire,
                ],
                'stade'         => ['type' => $seance->stade->type ?? null],
                'partie_adverse' => $partieAdverse,
            ],
        ]);
    }
}