<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\Stade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    public function index()
{
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        $dossiers = Dossier::with(['avocat', 'createur', 'stades'])->orderBy('created_at', 'desc')->paginate(10);
    } elseif ($user->role === 'juriste') {
        $dossiers = Dossier::where('created_by', $user->id)
            ->with(['avocat', 'createur', 'stades'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    } else {
        $dossiers = Dossier::with(['avocat', 'createur', 'stades'])->orderBy('created_at', 'desc')->paginate(10);
    }
    
    $stats = [
        'total' => Dossier::count(),
        'encours' => Dossier::where('statut', 'en_cours')->count(),
        'suspendus' => Dossier::where('statut', 'suspendu')->count(),
        'clotures' => Dossier::where('statut', 'cloture')->count(),
    ];
    
    return view('dossiers.index', compact('dossiers', 'stats'));
}

    public function create()
    {
        // Seul le juriste peut créer des dossiers
        if (Auth::user()->role !== 'juriste' && Auth::user()->role !== 'admin') {
            abort(403, 'Seul le juriste peut créer des dossiers');
        }
        
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        $stades = ['premiere_instance', 'appel', 'cassation']; // Types de stades disponibles
        return view('dossiers.create', compact('avocats', 'stades'));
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
        'notes' => 'nullable|string'
        // SUPPRIMÉ: statut, date_cloture, stade_type (plus nécessaire car automatiques)
    ]);
    
    $validated['created_by'] = Auth::id();
    $validated['statut'] = 'en_cours'; // FORCÉ à en_cours
    $validated['stade'] = 'premiere_instance'; // FORCÉ à premiere_instance
    
    // Créer le dossier
    $dossier = Dossier::create($validated);
    
    // Créer le premier stade associé au dossier
    Stade::create([
        'dossier_id' => $dossier->id,
        'type' => 'premiere_instance', // FORCÉ à premiere_instance
        'statut' => 'en_cours',
        'date_debut' => $request->date_creation, // Utiliser la date de création du dossier
        'observations' => 'Stade initial - Première instance'
    ]);
    
    return redirect()->route('dossiers.index')
        ->with('success', 'Dossier créé avec succès');
}

    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'createur', 'stades.seances', 'documents'])->findOrFail($id);
        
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
        $stades = ['premiere_instance', 'appel', 'cassation'];
        
        // Récupérer le stade actuel du dossier
        $stadeActuel = $dossier->stades()->where('statut', 'en_cours')->first();
        
        return view('dossiers.edit', compact('dossier', 'avocats', 'stades', 'stadeActuel'));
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
        'enjeu_financier' => 'nullable|string|max:500', // text au lieu de numeric
        'avocat_id' => 'nullable|exists:avocats,id',
        'date_creation' => 'required|date',
        'date_cloture' => 'nullable|date',
        'notes' => 'nullable|string'
        // SUPPRIMÉ: stade, statut (ils ne sont plus modifiables ici)
    ]);
    
    // NE PAS toucher au stade et au statut ici
    $dossier->update($validated);
    
    return redirect()->route('dossiers.index')
        ->with('success', 'Dossier mis à jour avec succès');
}

    public function destroy($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Seul l\'administrateur peut supprimer des dossiers');
        }
        
        // Supprimer d'abord les stades liés
        $dossier->stades()->delete();
        $dossier->delete();
        
        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier supprimé avec succès');
    }
}