<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentJuristeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'juriste') {
            $documents = Document::whereHas('dossier', function($q) use ($user) {
                $q->where('created_by', $user->id);
            })->where('statut_document', 'soumis')
              ->with(['dossier', 'scanneur'])
              ->orderBy('created_at', 'desc')
              ->paginate(15);
        } else {
            $documents = Document::where('statut_document', 'soumis')
              ->with(['dossier', 'scanneur'])
              ->orderBy('created_at', 'desc')
              ->paginate(15);
        }
        
        $stats = [
            'en_attente' => Document::where('statut_document', 'soumis')->count(),
            'valides' => Document::where('statut_document', 'valide')->count(),
            'rejetes' => Document::where('statut_validation', 'rejete')->count(),
        ];
        
        return view('juriste.documents', compact('documents', 'stats'));
    }
    
    public function valider($id)
    {
        $document = Document::findOrFail($id);
        
        $document->update([
            'statut_document' => 'valide',
            'statut_validation' => 'valide',
            'valide_par' => Auth::id(),
            'date_validation' => now()
        ]);
        
        return redirect()->back()->with('success', 'Document validé');
    }
    
    public function rejeter(Request $request, $id)
    {
        $request->validate([
            'motif_rejet' => 'required|string'
        ]);
        
        $document = Document::findOrFail($id);
        
        $document->update([
            'statut_document' => 'brouillon',
            'statut_validation' => 'rejete',
            'commentaire_validation' => $request->motif_rejet,
            'valide_par' => Auth::id(),
            'date_validation' => now()
        ]);
        
        return redirect()->back()->with('success', 'Document renvoyé au responsable scan');
    }
}