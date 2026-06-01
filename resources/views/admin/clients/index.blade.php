@extends('layouts.app')

@section('title', 'Gestion des clients - Admin')

@section('content')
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
                        <strong>{{ $client->nom_client }}</strong><br>
                        <small>{{ $client->type_client }}</small>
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
                        <i class="fas fa-users" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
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

<style>
    .clients-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .section-icon {
        width: 40px;
        height: 40px;
        background: rgba(30,58,110,0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .section-title h2 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 10px;
        display: inline-block;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .clients-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .clients-table th {
        text-align: left;
        padding: 14px 12px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .clients-table td {
        padding: 14px 12px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .clients-table tr:hover {
        background: #f8fafc;
    }
    
    /* Centrer la colonne Actions */
    .clients-table td:last-child,
    .clients-table th:last-child {
        text-align: center;
    }
    
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-primary {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-info {
        background: #e0f2fe;
        color: #0369a1;
    }
    
    .badge-secondary {
        background: #e2e8f0;
        color: #475569;
    }
    
    .empty-row {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }
    
    .pagination {
        padding: 16px 20px;
        display: flex;
        justify-content: flex-end;
        border-top: 1px solid #e2e8f0;
    }
    
    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px;
        }
        
        .clients-table {
            min-width: 700px;
        }
    }
</style>
@endsection