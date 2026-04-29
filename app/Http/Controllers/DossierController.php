<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Avocat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $dossiers = Dossier::with(['avocat', 'createur'])->orderBy('created_at', 'desc')->paginate(10);
        } elseif ($user->role === 'juriste') {
            // Le juriste voit uniquement ses dossiers
            $dossiers = Dossier::where('created_by', $user->id)
                ->with(['avocat', 'createur'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->role === 'responsable_scan') {
            // Le responsable scan voit tous les dossiers pour y ajouter des documents
            $dossiers = Dossier::with(['avocat', 'createur'])->orderBy('created_at', 'desc')->paginate(10);
        } else {
            $dossiers = Dossier::with(['avocat', 'createur'])->orderBy('created_at', 'desc')->paginate(10);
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
        return view('dossiers.create', compact('avocats'));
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
            'enjeu_financier' => 'nullable|numeric|min:0',
            'stade' => 'required|in:premiere_instance,appel,cassation',
            'statut' => 'required|in:en_cours,suspendu,cloture',
            'avocat_id' => 'nullable|exists:avocats,id',
            'date_creation' => 'required|date',
            'notes' => 'nullable|string'
        ]);
        
        $validated['created_by'] = Auth::id();
        
        Dossier::create($validated);
        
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
        
        return view('dossiers.show', compact('dossier'));
    }

    public function edit($id)
    {
        $dossier = Dossier::findOrFail($id);
        
        // Seul le juriste propriétaire ou l'admin peut modifier
        if (Auth::user()->role !== 'admin' && (Auth::user()->role !== 'juriste' || $dossier->created_by !== Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce dossier');
        }
        
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        return view('dossiers.edit', compact('dossier', 'avocats'));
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
            'enjeu_financier' => 'nullable|numeric|min:0',
            'stade' => 'required|in:premiere_instance,appel,cassation',
            'statut' => 'required|in:en_cours,suspendu,cloture',
            'avocat_id' => 'nullable|exists:avocats,id',
            'date_creation' => 'required|date',
            'date_cloture' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);
        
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
        
        $dossier->delete();
        
        return redirect()->route('dossiers.index')
            ->with('success', 'Dossier supprimé avec succès');
    }
}