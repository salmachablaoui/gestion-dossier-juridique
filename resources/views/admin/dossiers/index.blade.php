@extends('layouts.app')

@section('title', 'Administration - Tous les dossiers')
@section('page-title', 'Gestion des dossiers')

@section('content')
<style>
    /* Filtres */
    .filters-bar {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }
    
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    
    .filter-group label {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
    }
    
    .filter-group select, .filter-group input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    
    .btn-filter {
        background: #1e3a6e;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
    }
    
    .btn-reset {
        background: #e2e8f0;
        color: #475569;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
    }
    
    /* Stats */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stat-card h3 {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-card .number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    /* Tableau */
    .dossiers-container {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        overflow-x: auto;
    }
    
    .section-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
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
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 10px;
    }
    
    .dossiers-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }
    
    .dossiers-table th {
        text-align: left;
        padding: 14px 20px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .dossiers-table td {
        padding: 14px 20px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    .statut-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .statut-encours {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .statut-suspendu {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-cloture {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stade-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .stade-premiere {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .stade-appel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .stade-cassation {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stade-indefini {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-view {
        background: #e0f2fe;
        color: #0369a1;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.7rem;
        display: inline-block;
    }
    
    .btn-view:hover {
        background: #bae6fd;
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
    
    .btn-export-pdf {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .btn-export-pdf:hover {
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220,38,38,0.3);
    }
    
    .numero-dossier {
        font-weight: 600;
        color: #1e3a6e;
    }
    
    .affaire-cell {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    @media (max-width: 768px) {
        .filters-form {
            flex-direction: column;
        }
        
        .dossiers-table {
            min-width: 700px;
        }
        
        .affaire-cell {
            max-width: 150px;
        }
    }
</style>

<div class="stats-cards">
    <a href="{{ route('admin.dossiers.index') }}" class="stat-card">
        <h3>Total dossiers</h3>
        <div class="number">{{ $stats['total'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'en_cours']) }}" class="stat-card">
        <h3>En cours</h3>
        <div class="number">{{ $stats['en_cours'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'suspendu']) }}" class="stat-card">
        <h3>Suspendus</h3>
        <div class="number">{{ $stats['suspendus'] }}</div>
    </a>
    <a href="{{ route('admin.dossiers.index', ['statut' => 'cloture']) }}" class="stat-card">
        <h3>Clotures</h3>
        <div class="number">{{ $stats['clotures'] }}</div>
    </a>
</div>

<!-- Filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.dossiers.index') }}" class="filters-form">
        <div class="filter-group">
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="suspendu" {{ request('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                <option value="cloture" {{ request('statut') == 'cloture' ? 'selected' : '' }}>Cloture</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Mot-cle</label>
            <input type="text" name="search" placeholder="N° dossier, affaire..." value="{{ request('search') }}">
        </div>
        <div class="filter-group">
            <label>Date debut</label>
            <input type="date" name="date_debut" value="{{ request('date_debut') }}">
        </div>
        <div class="filter-group">
            <label>Date fin</label>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}">
        </div>
        <div class="filter-group">
            <button type="submit" class="btn-filter">Filtrer</button>
            <a href="{{ route('admin.dossiers.index') }}" class="btn-reset">Reinitialiser</a>
        </div>
    </form>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon"></div>
            <div>
                <h2>Liste des dossiers</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.dossiers.export-pdf', request()->all()) }}" class="btn-export-pdf">
                Exporter PDF
            </a>
        </div>
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Juriste</th>
                <th>Stade actuel</th>
                <th>Statut</th>
                <th>Date creation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                // Recuperer le stade actuel depuis la relation stades (dernier cree)
                $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                $stadeLabel = $stadeActuel ? $stadeActuel->type_label : 'Non defini';
                
                // Classe CSS pour le stade
                $stadeClass = 'stade-indefini';
                if ($stadeActuel) {
                    if ($stadeActuel->type === 'premiere_instance') {
                        $stadeClass = 'stade-premiere';
                    } elseif ($stadeActuel->type === 'appel') {
                        $stadeClass = 'stade-appel';
                    } elseif ($stadeActuel->type === 'cassation') {
                        $stadeClass = 'stade-cassation';
                    }
                }
            @endphp
            <tr>
                <td>
                    <div class="numero-dossier">{{ $dossier->numero_dossier }}</div>
                </td>
                <td>
                    <div class="affaire-cell" title="{{ $dossier->affaire }}">
                        {{ $dossier->affaire }}
                    </div>
                </td>
                <td>{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : '-' }}</td>
                <td>{{ $dossier->createur->name ?? '-' }}</td>
                <td>
                    <span class="stade-badge {{ $stadeClass }}">
                        {{ $stadeLabel }}
                    </span>
                </td>
                <td>
                    <span class="statut-badge statut-{{ $dossier->statut }}">
                        {{ $dossier->statut === 'en_cours' ? 'En cours' : ($dossier->statut === 'suspendu' ? 'Suspendu' : 'Cloture') }}
                    </span>
                </td>
                <td>
                    {{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}
                </td>
                <td>
                    <a href="{{ route('admin.dossiers.show', $dossier->id) }}" class="btn-view">
                        Voir
                    </a>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-row">
                        Aucun dossier trouve
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($dossiers->hasPages())
    <div class="pagination">
        {{ $dossiers->links() }}
    </div>
    @endif
</div>
@endsection