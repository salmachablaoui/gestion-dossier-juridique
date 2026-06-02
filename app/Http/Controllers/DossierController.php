<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Client;
use App\Models\Stade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    public function index()
{
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        // Admin voit TOUS les dossiers
        $dossiers = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Admin voit les stats de TOUS les dossiers
        $stats = [
            'total' => Dossier::count(),
            'encours' => Dossier::where('statut', 'en_cours')->count(),
            'suspendus' => Dossier::where('statut', 'suspendu')->count(),
            'clotures' => Dossier::where('statut', 'cloture')->count(),
        ];
        
    } elseif ($user->role === 'juriste') {
        // Juriste voit SES dossiers uniquement
        $dossiers = Dossier::where('created_by', $user->id)
            ->with(['avocat', 'createur', 'stades', 'partieAdverse'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Juriste voit les stats de SES dossiers uniquement
        $stats = [
            'total' => Dossier::where('created_by', $user->id)->count(),
            'encours' => Dossier::where('created_by', $user->id)->where('statut', 'en_cours')->count(),
            'suspendus' => Dossier::where('created_by', $user->id)->where('statut', 'suspendu')->count(),
            'clotures' => Dossier::where('created_by', $user->id)->where('statut', 'cloture')->count(),
        ];
        
    } else {
        // Autres rôles (avocat, etc.)
        $dossiers = Dossier::with(['avocat', 'createur', 'stades', 'partieAdverse'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Stats vides ou limitées selon vos besoins
        $stats = [
            'total' => 0,
            'encours' => 0,
            'suspendus' => 0,
            'clotures' => 0,
        ];
    }
    
    return view('dossiers.index', compact('dossiers', 'stats'));
}

    public function create()
    {
        // Seul le juriste ou l'admin peut créer des dossiers
        if (Auth::user()->role !== 'juriste' && Auth::user()->role !== 'admin') {
            abort(403, 'Seul le juriste peut créer des dossiers');
        }
        
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $clients = Client::with('port')->where('statut', 'Actif')->orderBy('nom_client')->get();
        
        return view('dossiers.create', compact('avocats', 'clients'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'juriste' && Auth::user()->role !== 'admin') {
            abort(403, 'Seul le juriste peut créer des dossiers');
        }
        
        $validated = $request->validate([
            'numero_dossier' => 'required|string|unique:dossiers',
            'affaire' => 'required|string|max:255',
            'objet_litige' => 'required|string',
            'enjeu_financier' => 'nullable|string|max:500',
            'avocat_id' => 'nullable|exists:avocats,id',
            'date_creation' => 'required|date',
            'notes' => 'nullable|string',
            'partie_adverse_type' => 'required|in:client_existant,nouveau,autre',
            'partie_adverse_id' => 'nullable|exists:clients,id',
            'partie_adverse_nom' => 'nullable|string|max:255',
            'partie_adverse_infos' => 'nullable|string',
        ]);
        
        $validated['created_by'] = Auth::id();
        $validated['statut'] = 'en_cours';
        
        // Gestion de la partie adverse
        if ($validated['partie_adverse_type'] === 'client_existant') {
            $validated['partie_adverse_id'] = $request->partie_adverse_id;
            $validated['partie_adverse_nom'] = null;
            $validated['partie_adverse_infos'] = null;
        } elseif ($validated['partie_adverse_type'] === 'nouveau') {
            $validated['partie_adverse_id'] = null;
            $validated['partie_adverse_nom'] = $request->partie_adverse_nom;
            $validated['partie_adverse_infos'] = null;
        } else {
            $validated['partie_adverse_id'] = null;
            $validated['partie_adverse_nom'] = $request->partie_adverse_nom ?: 'Partie adverse externe';
            $validated['partie_adverse_infos'] = $request->partie_adverse_infos;
        }
        
        // Créer le dossier
        $dossier = Dossier::create($validated);
        
        // Créer le premier stade associé au dossier
        Stade::create([
            'dossier_id' => $dossier->id,
            'type' => 'premiere_instance',
            'statut' => 'en_cours',
            'date_debut' => $request->date_creation,
            'observations' => 'Stade initial - Première instance'
        ]);
        
        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier créé avec succès');
    }

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'createur', 'stades.seances', 'documents', 'partieAdverse'])
            ->findOrFail($id);
        
        // Vérifier l'accès
        $user = Auth::user();
        if ($user->role === 'juriste' && $dossier->created_by !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }
        
        // Récupérer le stade actuel
        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();
        
        return view('dossiers.show', compact('dossier', 'stadeActuel'));
    }

    public function edit($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        // Seul le juriste propriétaire ou l'admin peut modifier
        if (Auth::user()->role !== 'admin' && (Auth::user()->role !== 'juriste' || $dossier->created_by !== Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }
        
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $clients = Client::with('port')->where('statut', 'Actif')->orderBy('nom_client')->get();
        
        // Récupérer le stade actuel du dossier
        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();
        
        return view('dossiers.edit', compact('dossier', 'avocats', 'clients', 'stadeActuel'));
    }

    public function update(Request $request, $id)
    {
        $dossier = Dossier::findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && (Auth::user()->role !== 'juriste' || $dossier->created_by !== Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }
        
        $validated = $request->validate([
            'numero_dossier' => 'required|string|unique:dossiers,numero_dossier,' . $id,
            'affaire' => 'required|string|max:255',
            'objet_litige' => 'required|string',
            'enjeu_financier' => 'nullable|string|max:500',
            'avocat_id' => 'nullable|exists:avocats,id',
            'date_creation' => 'required|date',
            'date_cloture' => 'nullable|date',
            'notes' => 'nullable|string',
            'partie_adverse_type' => 'required|in:client_existant,nouveau,autre',
            'partie_adverse_id' => 'nullable|exists:clients,id',
            'partie_adverse_nom' => 'nullable|string|max:255',
            'partie_adverse_infos' => 'nullable|string',
        ]);
        
        // Gestion de la partie adverse
        if ($validated['partie_adverse_type'] === 'client_existant') {
            $validated['partie_adverse_id'] = $request->partie_adverse_id;
            $validated['partie_adverse_nom'] = null;
            $validated['partie_adverse_infos'] = null;
        } elseif ($validated['partie_adverse_type'] === 'nouveau') {
            $validated['partie_adverse_id'] = null;
            $validated['partie_adverse_nom'] = $request->partie_adverse_nom;
            $validated['partie_adverse_infos'] = null;
        } else {
            $validated['partie_adverse_id'] = null;
            $validated['partie_adverse_nom'] = $request->partie_adverse_nom ?: 'Partie adverse externe';
            $validated['partie_adverse_infos'] = $request->partie_adverse_infos;
        }
        
        // NE PAS toucher au stade et au statut ici
        $dossier->update($validated);
        
        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier mis à jour avec succès');
    }

    public function destroy($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        // Permettre à l'admin de supprimer tous les dossiers
        // Permettre au juriste de supprimer UNIQUEMENT ses propres dossiers
        if (Auth::user()->role === 'admin') {
            // Admin peut supprimer n'importe quel dossier
            $dossier->stades()->delete();
            $dossier->delete();
            
            return redirect()->route('dossiers.index')
                ->with('success', 'Dossier supprimé avec succès');
        } 
        elseif (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id()) {
            // Juriste peut supprimer uniquement ses propres dossiers
            $dossier->stades()->delete();
            $dossier->delete();
            
            return redirect()->route('dossiers.index')
                ->with('success', 'Dossier supprimé avec succès');
        }
        
        abort(403, 'Vous n\'avez pas le droit de supprimer ce dossier');
    }

    public function debug()
    {
        $user = Auth::user();
        $dossiers = Dossier::with(['avocat', 'createur', 'stades'])->get();
        
        dd([
            'user_id' => $user->id,
            'user_role' => $user->role,
            'total_dossiers' => $dossiers->count(),
            'dossiers' => $dossiers->map(function($d) {
                return [
                    'id' => $d->id,
                    'numero_dossier' => $d->numero_dossier,
                    'affaire' => $d->affaire,
                    'created_by' => $d->created_by,
                    'can_view' => ($user->role === 'admin' || $d->created_by === $user->id)
                ];
            })
        ]);
    }
}