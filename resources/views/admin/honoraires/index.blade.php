@extends('layouts.app')

@section('title', 'Consultation des honoraires - ANP Legal System')
@section('page-title', 'Consultation des honoraires')

@section('content')
<style>
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    .stat-card h3 {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .stat-card .number {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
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
        min-width: 180px;
    }
    
    .filter-group label {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-weight: 600;
    }
    
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        background: white;
    }
    
    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #1e3a6e;
        box-shadow: 0 0 0 3px rgba(30,58,110,0.1);
    }
    
    .btn-filter {
        background: #1e3a6e;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-filter:hover {
        background: #2952a3;
        transform: translateY(-2px);
    }
    
    .btn-reset {
        background: #e2e8f0;
        color: #475569;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-reset:hover {
        background: #cbd5e1;
    }
    
    .honoraires-container {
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
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .honoraires-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .honoraires-table th {
        text-align: left;
        padding: 14px 16px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .honoraires-table td {
        padding: 14px 16px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .honoraires-table tr:hover {
        background: #f8fafc;
    }
    
    .dossier-cell {
        font-weight: 600;
        color: #1e293b;
    }
    
    .dossier-ref {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e3a6e;
    }
    
    .dossier-title {
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 2px;
    }
    
    .statut-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .statut-paye {
        background: #d1fae5;
        color: #065f46;
    }
    
    .statut-partiel {
        background: #fef3c7;
        color: #92400e;
    }
    
    .statut-impaye {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .progress-bar {
        width: 100px;
        background: #e2e8f0;
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
    }
    
    .progress-fill {
        background: #1e3a6e;
        border-radius: 10px;
        height: 100%;
        transition: width 0.3s ease;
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
    
    @media (max-width: 768px) {
        .honoraires-table {
            display: block;
            overflow-x: auto;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .filters-form {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
        }
    }
</style>

<div class="stats-cards">
    <div class="stat-card">
        <h3>Total honoraires</h3>
        <div class="number">{{ number_format($stats['total_honoraires'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Total payé</h3>
        <div class="number">{{ number_format($stats['total_paye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Reste à payer</h3>
        <div class="number">{{ number_format($stats['total_impaye'], 2) }} DH</div>
    </div>
    <div class="stat-card">
        <h3>Paiements en cours</h3>
        <div class="number">{{ $stats['encours_paiement'] }}</div>
    </div>
</div>

<!-- Filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.honoraires.index') }}" class="filters-form">
        <div class="filter-group">
            <label>Recherche</label>
            <input type="text" name="search" placeholder="N° dossier, affaire..." value="{{ request('search') }}">
        </div>
        
        <div class="filter-group">
            <label>Avocat</label>
            <select name="avocat_id">
                <option value="">Tous les avocats</option>
                @foreach($avocats as $avocat)
                    <option value="{{ $avocat->id }}" {{ request('avocat_id') == $avocat->id ? 'selected' : '' }}>
                        {{ $avocat->prenom }} {{ $avocat->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="filter-group">
            <label>Statut</label>
            <select name="statut">
                <option value="">Tous</option>
                <option value="paye" {{ request('statut') == 'paye' ? 'selected' : '' }}>Payé</option>
                <option value="partiel" {{ request('statut') == 'partiel' ? 'selected' : '' }}>Partiel</option>
                <option value="impaye" {{ request('statut') == 'impaye' ? 'selected' : '' }}>Impayé</option>
            </select>
        </div>
        
        <div class="filter-group">
            <button type="submit" class="btn-filter">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('admin.honoraires.index') }}" class="btn-reset">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </div>
    </form>
</div>

<div class="honoraires-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div>
                <h2>Liste des honoraires</h2>
                <span class="section-badge">{{ $honoraires->total() }} honoraire(s)</span>
            </div>
        </div>
    </div>
    
    <table class="honoraires-table">
        <thead>
            <tr>
                <th>Dossier</th>
                <th>Avocat</th>
                <th>Montant</th>
                <th>Payé</th>
                <th>Reste</th>
                <th>Avancement</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($honoraires as $honoraire)
            @php
                $pourcentage = $honoraire->pourcentage_paye;
                $reste = $honoraire->reste_a_payer;
            @endphp
            <tr>
                <td>
                    <div class="dossier-ref">{{ $honoraire->dossier->numero_dossier }}</div>
                    <div class="dossier-title">{{ Str::limit($honoraire->dossier->affaire, 35) }}</div>
                </td>
                <td>
                    @if($honoraire->avocat)
                        {{ $honoraire->avocat->prenom }} {{ $honoraire->avocat->nom }}
                    @else
                        <span style="color: #94a3b8;">Non affecté</span>
                    @endif
                </td>
                <td>
                    <span style="font-weight: 600;">{{ number_format($honoraire->montant_total, 2) }} DH</span>
                </td>
                <td>{{ number_format($honoraire->montant_paye, 2) }} DH</td>
                <td>{{ number_format($reste, 2) }} DH</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $pourcentage }}%;"></div>
                        </div>
                        <span style="font-size: 0.7rem; color: #64748b; min-width: 35px;">{{ $pourcentage }}%</span>
                    </div>
                </td>
                <td>
                    <span class="statut-badge statut-{{ $honoraire->statut }}">
                        {{ $honoraire->statut === 'paye' ? 'Payé' : ($honoraire->statut === 'partiel' ? 'Partiel' : 'Impayé') }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.honoraires.show', $honoraire->id) }}" class="btn-view" title="Voir les détails">
                        <i class="fas fa-eye"></i> Détails
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-coins" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                    Aucun honoraire trouvé
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($honoraires->hasPages())
    <div class="pagination">
        {{ $honoraires->links() }}
    </div>
    @endif
</div>
@endsection