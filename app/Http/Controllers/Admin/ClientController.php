<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Port;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $query = Client::with(['port', 'createur']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_client', 'like', "%{$search}%")
                  ->orWhere('nom_client', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        // Filtre par port
        if ($request->filled('port')) {
            $query->where('port_id', $request->port);
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par categorie
        if ($request->filled('categorie')) {
            $query->where('categorie_client', $request->categorie);
        }

        $clients = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total' => Client::count(),
            'actifs' => Client::where('statut', 'Actif')->count(),
            'inactifs' => Client::where('statut', 'Inactif')->count(),
            'suspendus' => Client::where('statut', 'Suspendu')->count(),
        ];
        
        $ports = Port::where('is_active', true)->orderBy('nom')->get();

        // Debug - vérifier les données
        \Log::info('Clients count: ' . $clients->total());
        \Log::info('Stats: ' . json_encode($stats));

        return view('admin.clients.index', compact('clients', 'stats', 'ports'));
    }

    public function create()
    {
        $ports = Port::where('is_active', true)->orderBy('nom')->get();
        return view('admin.clients.create', compact('ports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'port_id' => 'required|exists:ports,id',
            'categorie_client' => 'required|in:Administratif,Operationnel,Ordinaire',
            'activite_client' => 'nullable|string|max:255',
            'type_client' => 'required|in:Personne physique,Personne morale',
            'nom_client' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'telephone_secondaire' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
            'nom_responsable' => 'nullable|string|max:255',
            'telephone_responsable' => 'nullable|string|max:20',
            'email_responsable' => 'nullable|email|max:255',
            'statut' => 'required|in:Actif,Inactif,Suspendu',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        $client = Client::create($data);

        // ============================================================
        // NOTIFICATION : Nouveau client ajouté (pour les juristes)
        // ============================================================
        $this->notificationService->notifyClientCreated($client, Auth::user());

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $client->load(['port', 'createur']);
        
        // Récupérer les dossiers où ce client est partie adverse
        $dossiers = \App\Models\Dossier::where('partie_adverse_id', $client->id)
            ->with(['avocat', 'stades'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.clients.show', compact('client', 'dossiers'));
    }

    public function edit(Client $client)
    {
        $ports = Port::where('is_active', true)->orderBy('nom')->get();
        return view('admin.clients.edit', compact('client', 'ports'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'port_id' => 'required|exists:ports,id',
            'categorie_client' => 'required|in:Administratif,Operationnel,Ordinaire',
            'activite_client' => 'nullable|string|max:255',
            'type_client' => 'required|in:Personne physique,Personne morale',
            'nom_client' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'telephone_secondaire' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
            'nom_responsable' => 'nullable|string|max:255',
            'telephone_responsable' => 'nullable|string|max:20',
            'email_responsable' => 'nullable|email|max:255',
            'statut' => 'required|in:Actif,Inactif,Suspendu',
        ]);

        $client->update($request->all());

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }
}