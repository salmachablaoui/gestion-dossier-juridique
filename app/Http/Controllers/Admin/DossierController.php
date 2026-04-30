<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dossier;
use App\Models\Avocat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    /**
     * Afficher la liste des dossiers avec filtres
     */
    public function index(Request $request)
    {
        $query = Dossier::with(['avocat', 'createur']);
        
        // Filtrer par statut
        if ($request->has('statut') && $request->statut != '') {
            if ($request->statut === 'cloture') {
                $query->where('statut', 'cloture');
            } elseif ($request->statut === 'en_cours') {
                $query->where('statut', 'en_cours');
            } elseif ($request->statut === 'suspendu') {
                $query->where('statut', 'suspendu');
            }
        }
        
        // Filtrer par mot-clé
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_dossier', 'like', "%{$search}%")
                  ->orWhere('affaire', 'like', "%{$search}%")
                  ->orWhere('objet_litige', 'like', "%{$search}%");
            });
        }
        
        // Filtrer par date
        if ($request->has('date_debut') && $request->date_debut != '') {
            $query->whereDate('date_creation', '>=', $request->date_debut);
        }
        if ($request->has('date_fin') && $request->date_fin != '') {
            $query->whereDate('date_creation', '<=', $request->date_fin);
        }
        
        $dossiers = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistiques
        $stats = [
            'total' => Dossier::count(),
            'en_cours' => Dossier::where('statut', 'en_cours')->count(),
            'suspendus' => Dossier::where('statut', 'suspendu')->count(),
            'clotures' => Dossier::where('statut', 'cloture')->count(),
        ];
        
        // Avocats pour le filtre
        $avocats = Avocat::where('statut', 'actif')->orderBy('nom')->get();
        
        $statutActuel = $request->statut ?? 'tous';
        
        return view('admin.dossiers.index', compact('dossiers', 'stats', 'avocats', 'statutActuel'));
    }
    
    /**
     * Afficher les détails d'un dossier
     */
    public function show($id)
    {
        $dossier = Dossier::with(['avocat', 'createur', 'documents', 'honoraires', 'stades.seances'])->findOrFail($id);
        return view('admin.dossiers.show', compact('dossier'));
    }
    
    /**
     * Exporter les dossiers en CSV
     */
    public function export(Request $request)
    {
        $query = Dossier::with(['avocat', 'createur']);
        
        if ($request->has('statut') && $request->statut != '') {
            if ($request->statut === 'cloture') {
                $query->where('statut', 'cloture');
            } elseif ($request->statut === 'en_cours') {
                $query->where('statut', 'en_cours');
            }
        }
        
        $dossiers = $query->get();
        
        $filename = 'dossiers_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // En-têtes CSV
        fputcsv($handle, [
            'N° Dossier',
            'Affaire',
            'Objet du litige',
            'Enjeu financier',
            'Avocat',
            'Juriste créateur',
            'Stade',
            'Statut',
            'Date création',
            'Date clôture'
        ], ';');
        
        foreach ($dossiers as $dossier) {
            fputcsv($handle, [
                $dossier->numero_dossier,
                $dossier->affaire,
                $dossier->objet_litige,
                number_format($dossier->enjeu_financier, 2) . ' DH',
                $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '-',
                $dossier->createur->name ?? '-',
                $dossier->stade_label,
                $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Clôturé'),
                $dossier->date_creation->format('d/m/Y'),
                $dossier->date_cloture ? \Carbon\Carbon::parse($dossier->date_cloture)->format('d/m/Y') : '-'
            ], ';');
        }
        
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);
        
        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}