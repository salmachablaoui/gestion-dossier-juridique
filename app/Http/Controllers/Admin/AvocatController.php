<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avocat;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvocatController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $query = Avocat::query();

        // Filtre par recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('specialite', 'like', "%{$search}%")
                  ->orWhere('ville', 'like', "%{$search}%");
            });
        }

        // Filtre par ville
        if ($request->filled('ville')) {
            $query->where('ville', $request->ville);
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par spécialité
        if ($request->filled('specialite')) {
            $query->where('specialite', $request->specialite);
        }

        $avocats = $query->orderBy('nom', 'asc')->paginate(10);

        // Récupérer les valeurs uniques pour les filtres
        $villes = Avocat::distinct()->whereNotNull('ville')->pluck('ville')->toArray();
        $specialites = Avocat::distinct()->whereNotNull('specialite')->pluck('specialite')->toArray();

        return view('admin.avocats.index', compact('avocats', 'villes', 'specialites'));
    }

    public function create()
    {
        return view('admin.avocats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:avocats,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'specialite' => 'nullable|string|max:255',
            'numero_barreau' => 'nullable|string|max:100',
            'ville' => 'nullable|string|max:100',
            'statut' => 'required|in:actif,inactif',
            'honoraire_base' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $avocat = Avocat::create($validated);

        $this->notificationService->notifyAvocatCreated($avocat, Auth::user());

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.avocats.index')
            ->with('success', 'Avocat ajouté avec succès');
    }

    public function show($id)
    {
        $avocat = Avocat::findOrFail($id);
        return view('admin.avocats.show', compact('avocat'));
    }

    public function edit($id)
    {
        $avocat = Avocat::findOrFail($id);
        
        if (request()->ajax()) {
            return response()->json(['avocat' => $avocat]);
        }
        
        return view('admin.avocats.edit', compact('avocat'));
    }

    public function update(Request $request, $id)
    {
        $avocat = Avocat::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:avocats,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'specialite' => 'nullable|string|max:255',
            'numero_barreau' => 'nullable|string|max:100',
            'ville' => 'nullable|string|max:100',
            'statut' => 'required|in:actif,inactif',
            'honoraire_base' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $avocat->update($validated);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.avocats.index')
            ->with('success', 'Avocat mis à jour avec succès');
    }

    public function destroy($id)
    {
        $avocat = Avocat::findOrFail($id);
        $avocat->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.avocats.index')
            ->with('success', 'Avocat supprimé avec succès');
    }
}