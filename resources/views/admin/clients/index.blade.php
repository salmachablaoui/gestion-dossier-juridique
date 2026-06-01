@extends('layouts.app')

@section('title', 'Gestion des clients - Admin')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/clients.css')
<div class="stats-cards">
    <x-cards.stats-card :value="$stats['total']" label="Total clients" />
    <x-cards.stats-card :value="$stats['actifs']" label="Actifs" />
    <x-cards.stats-card :value="$stats['inactifs']" label="Inactifs" />
    <x-cards.stats-card :value="$stats['suspendus']" label="Suspendus" />
</div>

<x-filters.search-filter-bar 
    :route="route('admin.clients.index')"
    searchPlaceholder="Rechercher par nom, email, telephone..."
    :filters="[
        ['name' => 'port', 'label' => 'Tous les ports', 'options' => $ports->map(fn($p) => ['value' => $p->id, 'label' => $p->nom])->toArray()],
        ['name' => 'statut', 'label' => 'Tous les statuts', 'options' => [
            ['value' => 'Actif', 'label' => 'Actif'],
            ['value' => 'Inactif', 'label' => 'Inactif'],
            ['value' => 'Suspendu', 'label' => 'Suspendu'],
        ]],
        ['name' => 'categorie', 'label' => 'Toutes categories', 'options' => [
            ['value' => 'Administratif', 'label' => 'Administratif'],
            ['value' => 'Operationnel', 'label' => 'Operationnel'],
            ['value' => 'Ordinaire', 'label' => 'Ordinaire'],
        ]],
    ]"
/>

<div class="clients-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">👥</div>
            <div>
                <h2>Liste des clients</h2>
                <span class="section-badge">{{ $clients->total() }} client(s)</span>
            </div>
        </div>
        
        <x-buttons.add-button :route="route('admin.clients.create')" label="Nouveau client" />
    </div>
    
    <div class="table-responsive">
        <table class="clients-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Nom client</th>
                    <th>Port</th>
                    <th>Categorie</th>
                    <th>Telephone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td data-label="Reference">{{ $client->reference_client }}</div>
                    <td data-label="Nom client">
                        <div class="user-info">
                            <div class="user-avatar">{{ substr($client->nom_client, 0, 1) }}</div>
                            <div>
                                <div class="user-name">{{ $client->nom_client }}</div>
                                <div class="user-email">{{ $client->type_client }}</div>
                            </div>
                        </div>
                    </div>
                    <td data-label="Port">{{ $client->port->nom ?? '-' }}</div>
                    <td data-label="Categorie">
                        <span class="badge {{ $client->categorie_client === 'Administratif' ? 'badge-primary' : ($client->categorie_client === 'Operationnel' ? 'badge-info' : 'badge-secondary') }}">
                            {{ $client->categorie_client }}
                        </span>
                    </div>
                    <td data-label="Telephone">{{ $client->telephone ?? '-' }}</div>
                    <td data-label="Statut">
                        <span class="badge {{ $client->statut === 'Actif' ? 'badge-success' : ($client->statut === 'Inactif' ? 'badge-danger' : 'badge-warning') }}">
                            {{ $client->statut }}
                        </span>
                    </div>
                    <td data-label="Actions">
                        <x-buttons.action-buttons 
                            :viewRoute="route('admin.clients.show', $client->id)"
                            :editRoute="route('admin.clients.edit', $client->id)"
                            :deleteRoute="route('admin.clients.destroy', $client->id)"
                            :showEdit="true"
                            :showDelete="true"
                            :canModify="true"
                        />
                    </div>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        <i class="fas fa-users"></i>
                        Aucun client trouvé
                    </div>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($clients->hasPages())
    <div class="pagination">
        {{ $clients->links() }}
    </div>
    @endif
</div>
@endsection