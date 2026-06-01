<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avocat;
use Illuminate\Http\Request;

class AvocatController extends Controller
{
    public function index()
    {
        $avocats = Avocat::orderBy('nom', 'asc')->paginate(10);
        return view('admin.avocats.index', compact('avocats'));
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

        Avocat::create($validated);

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