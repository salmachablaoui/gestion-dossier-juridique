@extends('layouts.app')

@section('title', 'Détails client - Admin')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite('resources/css/clients.css')

<style>
    /* Styles pour la section des dossiers */
    .dossiers-section {
        margin-top: 24px;
        padding-top: 16px;
        border-top: 2px solid #e2e8f0;
    }
    
    .dossiers-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e3a6e;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .dossiers-title i {
        color: #1e3a6e;
    }
    
    .dossiers-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 8px;
    }
    
    .dossiers-table-wrapper {
        overflow-x: auto;
        margin-top: 12px;
    }
    
    .dossiers-mini-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .dossiers-mini-table th {
        text-align: left;
        padding: 12px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .dossiers-mini-table td {
        padding: 12px 16px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .dossiers-mini-table tr:hover {
        background: #f8fafc;
    }
    
    .dossier-link {
        color: #1e3a6e;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }
    
    .dossier-link:hover {
        color: #2952a3;
        text-decoration: underline;
    }
    
    .badge-mini {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }
    
    .badge-mini-encours {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-mini-suspendu {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-mini-cloture {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-mini-stade {
        background: #e2e8f0;
        color: #475569;
    }
    
    .empty-dossiers {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
        background: #f8fafc;
        border-radius: 12px;
    }
    
    .empty-dossiers i {
        font-size: 2rem;
        margin-bottom: 10px;
        display: block;
    }
    
    .btn-view-dossier {
        background: #e0f2fe;
        color: #0369a1;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }
    
    .btn-view-dossier:hover {
        background: #bae6fd;
        transform: translateY(-1px);
    }
    
    @media (max-width: 768px) {
        .dossiers-mini-table th,
        .dossiers-mini-table td {
            padding: 8px 12px;
        }
        
        .dossiers-mini-table {
            min-width: 500px;
        }
    }
</style>

<div class="details-container">
    <div class="details-card">
        <div class="details-header">
            <h1>{{ $client->reference_client }} - {{ $client->nom_client }}</h1>
            <a href="{{ route('admin.clients.index') }}" class="btn-back">← Retour</a>
        </div>
        
        <div class="info-grid">
            <div class="info-field">
                <label>Reference client</label>
                <p>{{ $client->reference_client }}</p>
            </div>
            <div class="info-field">
                <label>Port</label>
                <p>{{ $client->port->nom ?? '-' }} ({{ $client->port->ville ?? '-' }})</p>
            </div>
            <div class="info-field">
                <label>Categorie</label>
                <p>
                    <span class="badge {{ $client->categorie_client === 'Administratif' ? 'badge-primary' : ($client->categorie_client === 'Operationnel' ? 'badge-info' : 'badge-secondary') }}">
                        {{ $client->categorie_client }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Type client</label>
                <p>{{ $client->type_client }}</p>
            </div>
            <div class="info-field">
                <label>Nom client</label>
                <p>{{ $client->nom_client }}</p>
            </div>
            <div class="info-field">
                <label>Activite client</label>
                <p>{{ $client->activite_client ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone</label>
                <p>{{ $client->telephone ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone secondaire</label>
                <p>{{ $client->telephone_secondaire ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Email</label>
                <p>{{ $client->email ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Ville</label>
                <p>{{ $client->ville ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Pays</label>
                <p>{{ $client->pays ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Adresse</label>
                <p>{{ $client->adresse ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Statut</label>
                <p>
                    <span class="badge {{ $client->statut === 'Actif' ? 'badge-success' : ($client->statut === 'Inactif' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $client->statut }}
                    </span>
                </p>
            </div>
            <div class="info-field">
                <label>Date creation</label>
                <p>{{ $client->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        
        @if($client->nom_responsable || $client->telephone_responsable || $client->email_responsable)
        <div class="section-title">Responsable</div>
        <div class="info-grid">
            <div class="info-field">
                <label>Nom responsable</label>
                <p>{{ $client->nom_responsable ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Telephone responsable</label>
                <p>{{ $client->telephone_responsable ?? '-' }}</p>
            </div>
            <div class="info-field">
                <label>Email responsable</label>
                <p>{{ $client->email_responsable ?? '-' }}</p>
            </div>
        </div>
        @endif
        
        <!-- SECTION DOSSIERS JURIDIQUES LIES AU CLIENT -->
        <div class="dossiers-section">
            <div class="dossiers-title">
                <i class="fas fa-folder-open"></i>
                Dossiers juridiques
                <span class="dossiers-badge">{{ $dossiers->total() ?? 0 }} dossier(s)</span>
            </div>
            
            @if(isset($dossiers) && $dossiers->count() > 0)
                <div class="dossiers-table-wrapper">
                    <table class="dossiers-mini-table">
                        <thead>
                            <tr>
                                <th>N° Dossier</th>
                                <th>Affaire</th>
                                <th>Avocat</th>
                                <th>Stade</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dossiers as $dossier)
                            @php
                                $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                                $stadeType = $stadeActuel ? $stadeActuel->type : null;
                                $stadeLabel = '';
                                if ($stadeType === 'premiere_instance') $stadeLabel = '1ère instance';
                                elseif ($stadeType === 'appel') $stadeLabel = 'Appel';
                                elseif ($stadeType === 'cassation') $stadeLabel = 'Cassation';
                                else $stadeLabel = 'Non défini';
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.dossiers.show', $dossier->id) }}" class="dossier-link">
                                        {{ $dossier->numero_dossier }}
                                    </a>
                                </div>
                                <td>{{ \Illuminate\Support\Str::limit($dossier->affaire, 40) }}</div>
                                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecté' }}</div>
                                <td>
                                    <span class="badge-mini badge-mini-stade">{{ $stadeLabel }}</span>
                                </div>
                                <td>
                                    @if($dossier->statut === 'en_cours')
                                        <span class="badge-mini badge-mini-encours">En cours</span>
                                    @elseif($dossier->statut === 'suspendu')
                                        <span class="badge-mini badge-mini-suspendu">Suspendu</span>
                                    @else
                                        <span class="badge-mini badge-mini-cloture">Clôturé</span>
                                    @endif
                                </div>
                                <td>
                                    <a href="{{ route('admin.dossiers.show', $dossier->id) }}" class="btn-view-dossier">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </div>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($dossiers->hasPages())
                <div style="margin-top: 16px;">
                    {{ $dossiers->links() }}
                </div>
                @endif
            @else
                <div class="empty-dossiers">
                    <i class="fas fa-folder-open"></i>
                    <p>Aucun dossier juridique associé à ce client</p>
                </div>
            @endif
        </div>
        
        <div class="detail-actions">
            <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn-primary">Modifier</a>
            <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection