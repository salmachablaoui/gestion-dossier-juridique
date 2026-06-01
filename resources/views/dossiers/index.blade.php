@extends('layouts.app')

@section('title', 'Gestion des dossiers - ANP Legal System')
@section('page-title', 'Gestion des dossiers')

@section('content')
@vite('resources/css/dossiers.css')

<!-- Ajouter FontAwesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="stats-cards">
    <div class="stat-card"><h3>Total dossiers</h3><div class="number">{{ $stats['total'] }}</div></div>
    <div class="stat-card"><h3>En cours</h3><div class="number">{{ $stats['encours'] }}</div></div>
    <div class="stat-card"><h3>Suspendus</h3><div class="number">{{ $stats['suspendus'] }}</div></div>
    <div class="stat-card"><h3>Clotures</h3><div class="number">{{ $stats['clotures'] }}</div></div>
</div>

<div class="dossiers-container">
    <div class="section-header">
        <div class="section-title">
            <div class="section-icon">📁</div>
            <div>
                <h2>Liste des dossiers juridiques</h2>
                <span class="section-badge">{{ $dossiers->total() }} dossier(s)</span>
            </div>
        </div>
        
        @if(in_array(Auth::user()->role, ['juriste', 'admin']))
        <a href="{{ route('dossiers.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Nouveau dossier
        </a>
        @endif
    </div>
    
    <table class="dossiers-table">
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Affaire</th>
                <th>Avocat</th>
                <th>Enjeu financier</th>
                <th>Stade</th>
                <th>Statut</th>
                <th>Date creation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dossiers as $dossier)
            @php
                $stadeActuel = $dossier->stades->sortByDesc('created_at')->first();
                $stadeType = $stadeActuel ? $stadeActuel->type : null;
                $canModify = (Auth::user()->role === 'admin') || (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id());
            @endphp
            <tr>
                <td data-label="N° Dossier"><div class="numero-dossier">{{ $dossier->numero_dossier }}</div></td>
                <td data-label="Affaire">{{ $dossier->affaire }}</td>
                <td data-label="Avocat">{{ $dossier->avocat ? $dossier->avocat->prenom . ' ' . $dossier->avocat->nom : 'Non affecte' }}</td>
                <td data-label="Enjeu financier">{{ $dossier->enjeu_financier ?: '-' }}</td>
                <td data-label="Stade">
                    <x-badges.status-badge type="stade" :value="$stadeType" />
                </td>
                <td data-label="Statut">
                    <x-badges.status-badge type="statut" :value="$dossier->statut" />
                </td>
                <td data-label="Date creation">{{ $dossier->date_creation instanceof \Carbon\Carbon ? $dossier->date_creation->format('d/m/Y') : \Carbon\Carbon::parse($dossier->date_creation)->format('d/m/Y') }}</td>
                <td data-label="Actions">
                    <x-buttons.action-buttons 
                        :viewRoute="route('dossiers.show', $dossier->id)"
                        :editRoute="route('dossiers.edit', $dossier->id)"
                        :deleteRoute="route('dossiers.destroy', $dossier->id)"
                        :showEdit="$canModify"
                        :showDelete="Auth::user()->role === 'admin' || (Auth::user()->role === 'juriste' && $dossier->created_by === Auth::id())"
                        :canModify="$canModify"
                    />
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-row">
                    <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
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

<style>
    /* Stats cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1e3a6e;
    }
    
    /* Container principal */
    .dossiers-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        overflow-y: hidden;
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
        padding: 0;
        line-height: 1.4;
    }
    
    .section-badge {
        background: #e2e8f0;
        color: #475569;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        margin-left: 10px;
        display: inline-block;
        vertical-align: middle;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30,58,110,0.3);
        color: white;
    }
    
    /* Table */
    .dossiers-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }
    
    .dossiers-table th {
        text-align: center;
        padding: 14px 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    
    .dossiers-table td {
        padding: 14px 8px;
        color: #334155;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    .dossiers-table td:first-child,
    .dossiers-table th:first-child {
        text-align: center;
    }
    
    .dossiers-table td:last-child,
    .dossiers-table th:last-child {
        text-align: center;
    }
    
    .dossiers-table td:nth-child(5),
    .dossiers-table th:nth-child(5),
    .dossiers-table td:nth-child(6),
    .dossiers-table th:nth-child(6) {
        text-align: center;
    }
    
    .dossiers-table tr:hover {
        background: #f8fafc;
    }
    
    .numero-dossier {
        font-weight: 600;
        color: #1e3a6e;
        white-space: nowrap;
        display: inline-block;
    }
    
    .badge,
    .status-badge,
    .stade-badge,
    .badge-stade,
    .badge-statut {
        display: inline-block;
        text-align: center;
        margin: 0 auto;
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .stats-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .stat-card {
            padding: 12px;
        }
        
        .stat-card .number {
            font-size: 1.4rem;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px;
        }
        
        .btn-add {
            width: 100%;
            justify-content: center;
        }
        
        .dossiers-table {
            min-width: 700px;
        }
    }
</style>
@endsection