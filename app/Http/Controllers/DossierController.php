<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Client;
use App\Models\Stade;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Port;

class DossierController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $dossiers = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $stats = [
                'total'     => Dossier::count(),
                'encours'   => Dossier::where('statut', 'en_cours')->count(),
                'suspendus' => Dossier::where('statut', 'suspendu')->count(),
                'clotures'  => Dossier::where('statut', 'cloture')->count(),
            ];

        } elseif ($user->role === 'juriste') {
            $dossiers = Dossier::where('created_by', $user->id)
                ->with(['avocat', 'createur', 'stades', 'partieAdverse'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $stats = [
                'total'     => Dossier::where('created_by', $user->id)->count(),
                'encours'   => Dossier::where('created_by', $user->id)->where('statut', 'en_cours')->count(),
                'suspendus' => Dossier::where('created_by', $user->id)->where('statut', 'suspendu')->count(),
                'clotures'  => Dossier::where('created_by', $user->id)->where('statut', 'cloture')->count(),
            ];

        } else {
            $dossiers = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $stats = [
                'total'     => 0,
                'encours'   => 0,
                'suspendus' => 0,
                'clotures'  => 0,
            ];
        }

        return view('dossiers.index', compact('dossiers', 'stats'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'juriste' && Auth::user()->role !== 'admin') {
            abort(403, 'Seul le juriste peut créer des dossiers');
        }

        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $clients = Client::with('port')->where('statut', 'Actif')->orderBy('nom_client')->get();
        $ports   = Port::orderBy('nom')->get();

        return view('dossiers.create', compact('avocats', 'clients', 'ports'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'juriste' && Auth::user()->role !== 'admin') {
            abort(403, 'Seul le juriste peut créer des dossiers');
        }

        $validated = $request->validate([
            'numero_dossier'       => 'required|string|unique:dossiers',
            'affaire'              => 'required|string|max:255',
            'objet_litige'         => 'required|string',
            'enjeu_financier'      => 'nullable|string|max:500',
            'avocat_id'            => 'nullable|exists:avocats,id',
            'date_creation'        => 'required|date',
            'notes'                => 'nullable|string',
            'partie_adverse_type'  => 'required|in:client_existant,externe',
            'partie_adverse_id'    => 'nullable|exists:clients,id',
            'partie_adverse_nom'   => 'nullable|string|max:255',
            'partie_adverse_infos' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['statut']     = 'en_cours';

        if ($validated['partie_adverse_type'] === 'client_existant') {
            $validated['partie_adverse_id']    = $request->partie_adverse_id;
            $validated['partie_adverse_nom']   = null;
            $validated['partie_adverse_infos'] = null;
        } else {
            $validated['partie_adverse_id']    = null;
            $validated['partie_adverse_nom']   = $request->partie_adverse_nom;
            $validated['partie_adverse_infos'] = $request->partie_adverse_infos;
        }

        $dossier = Dossier::create($validated);

        Stade::create([
            'dossier_id'   => $dossier->id,
            'type'         => 'premiere_instance',
            'statut'       => 'en_cours',
            'date_debut'   => $request->date_creation,
            'observations' => 'Stade initial - Première instance',
        ]);

        // ============================================================
        // NOTIFICATION : Nouveau dossier créé
        // ============================================================
        $this->notificationService->notifyDossierCreated($dossier, Auth::user());

        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier créé avec succès');
    }

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'createur', 'stades.seances', 'documents', 'partieAdverse'])
            ->findOrFail($id);

        $user = Auth::user();
        if ($user->role === 'juriste' && $dossier->created_by !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }

        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();

        return view('dossiers.show', compact('dossier', 'stadeActuel'));
    }

    public function edit($id)
    {
        $dossier = Dossier::findOrFail($id);

        if (Auth::user()->role !== 'admin' &&
            (Auth::user()->role !== 'juriste' || $dossier->created_by !== Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }

        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $clients = Client::with('port')->where('statut', 'Actif')->orderBy('nom_client')->get();
        $ports   = Port::orderBy('nom')->get();

        // Déterminer le type pour l'affichage
        $dossier->partie_adverse_type = $dossier->partie_adverse_id
            ? 'client_existant'
            : 'externe';

        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();

        return view('dossiers.edit', compact('dossier', 'avocats', 'clients', 'stadeActuel', 'ports'));
    }

    public function update(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);

        // Vérification permissions
        if (Auth::user()->role !== 'admin' &&
            (Auth::user()->role !== 'juriste' || $dossier->created_by !== Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }

        $validated = $request->validate([
            'numero_dossier'       => 'required|string|unique:dossiers,numero_dossier,' . $id,
            'affaire'              => 'required|string|max:255',
            'objet_litige'         => 'required|string',
            'enjeu_financier'      => 'nullable|string|max:500',
            'avocat_id'            => 'nullable|exists:avocats,id',
            'date_creation'        => 'required|date',
            'notes'                => 'nullable|string',
            'partie_adverse_type'  => 'required|in:client_existant,externe',
            'partie_adverse_id'    => 'nullable|exists:clients,id',
            'partie_adverse_nom'   => 'nullable|string|max:255',
            'partie_adverse_infos' => 'nullable|string',
        ]);

        if ($validated['partie_adverse_type'] === 'client_existant') {
            $validated['partie_adverse_id']    = $request->partie_adverse_id;
            $validated['partie_adverse_nom']   = null;
            $validated['partie_adverse_infos'] = null;
        } else {
            $validated['partie_adverse_id']    = null;
            $validated['partie_adverse_nom']   = $request->partie_adverse_nom;
            $validated['partie_adverse_infos'] = $request->partie_adverse_infos;
        }

        $dossier->update($validated);

        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier mis à jour avec succès');
    }

    public function destroy($id)
    {
        $dossier = Dossier::findOrFail($id);

        if (Auth::user()->role === 'admin') {
            $dossier->stades()->delete();
            $dossier->delete();

            return redirect()->route('dossiers.index')
                ->with('success', 'Dossier supprimé avec succès');
        }

        if (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id()) {
            $dossier->stades()->delete();
            $dossier->delete();

            return redirect()->route('dossiers.index')
                ->with('success', 'Dossier supprimé avec succès');
        }

        abort(403, 'Vous n\'avez pas le droit de supprimer ce dossier');
    }
}